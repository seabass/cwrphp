<?php

declare(strict_types=1);

namespace Cwrphp\Converter;

use Cwrphp\TransmissionApp;
use Cwrphp\Data\FormatData;
use Cwrphp\Exception\ConfigurationException;
use Cwrphp\Exception\StructureException;
use Cwrphp\System\FileInterface;

/**
 * Converts a CWR transmission between the implemented versions (2.1 <-> 2.2), in memory.
 *
 *   $result = (new CwrVersionConverter())->convert($transmission, 2.2);
 *   $result->getTransmission()->getFormattedText();
 *   $result->getNotes();   // what could not be carried over
 *
 * The target transmission is rebuilt record by record with the target model (Model\CWR21 or
 * Model\CWR22): every record is created through the same parent methods the parser uses, so
 * the structure (groups, transactions, embedded ACK content) is preserved and the record and
 * transaction sequence numbers and control totals are recomputed by the target model. Field
 * values are copied as they appear on file, by field key, wherever both versions have the
 * field. Version specific differences:
 *
 *  - 2.1 -> 2.2: HDR gains Version/Revision/Software Package (the target's own values); PWR gains
 *    the Publisher Sequence #, derived from the publisher the Publisher IP # points at; the ORN
 *    V-ISAN segments move from 163-187 to 302-327; the REC recording fields stay blank.
 *  - 2.2 -> 2.1: OPT, OWT and XRF records do not exist and are dropped; the REC recording fields,
 *    the ORN EIDR and second check digit and the PWR Publisher Sequence # are dropped; a PWR
 *    without Publisher IP # gets it (and the name) from the publisher its sequence number
 *    references; ORN V-ISAN segments move back to 163-187 when they are numeric.
 *
 * Every dropped record, every dropped non-empty field and every derived value is listed in the
 * result's notes. Converting to the source's own version yields a deep copy.
 *
 * Note: TransmissionApp keeps the configured CWR version in a process-wide setting; after a
 * conversion it is the target version (which affects which lookup table namespace plain table
 * names resolve to). The written text of either model does not depend on it.
 */
final class CwrVersionConverter
{
	/**
	 * Prefix fields: the target structure numbers its records itself.
	 */
	private const SKIP_ALWAYS = ['RecordType', 'TransactionSequenceNumber', 'RecordSequenceNumber'];

	/**
	 * Fields the target control records compute (counts, ids, version markers).
	 */
	private const SKIP_BY_TYPE = [
		'HDR' => ['Version', 'Revision', 'SoftwarePackage', 'SoftwarePackageVersion'],
		'GRH' => ['TransactionType', 'GroupID', 'VersionNumber'],
		'GRT' => ['GroupID', 'TransactionCount', 'RecordCount'],
		'TRL' => ['GroupCount', 'TransactionCount', 'RecordCount'],
	];

	/**
	 * Fields the other version expresses differently and which are therefore not a loss when they
	 * have no counterpart: the PWR Publisher Sequence # (2.2) duplicates the link the Publisher IP #
	 * already makes in 2.1.
	 */
	private const SILENT_DROP = ['PWR' => ['PublisherSequenceNumber'], 'ORN' => ['Filler']];

	/**
	 * Fields that carry the same data under another key: direction => record type => source key => target key.
	 */
	private const RENAMED = [
		'2.1>2.2' => ['ORN' => ['VISANCheckDigit' => 'VISANCheckDigit1']],
		'2.2>2.1' => ['ORN' => ['VISANCheckDigit1' => 'VISANCheckDigit']],
	];

	/**
	 * 2.1 ORN carries the V-ISAN in numeric fields; 2.2 values that are not digits cannot be moved there.
	 */
	private const NUMERIC_ONLY_IN_21 = ['ORN' => ['ISAN', 'VISANEpisode', 'VISANVersion', 'VISANCheckDigit1']];

	private ConversionResult $result;
	private string $direction = '';
	private float $targetVersion = 0;

	/**
	 * @param \Cwrphp\Model\CWR21\Structure\Transmission|\Cwrphp\Model\CWR22\Structure\Transmission $source
	 */
	public function convert($source, float $targetVersion): ConversionResult
	{
		if (!method_exists($source, 'getCwrVersion')) {
			throw new StructureException('Only CWR transmissions can be converted, got ' . get_class($source));
		}
		if (!TransmissionApp::isCwrVersionImplemented($targetVersion)) {
			throw new ConfigurationException('CWR version ' . $targetVersion . ' is not implemented; available: ' . implode(', ', TransmissionApp::getImplementedCwrVersions()));
		}
		$sourceVersion = $source->getCwrVersion();
		$this->targetVersion = $targetVersion;
		$this->direction = sprintf('%.1f>%.1f', $sourceVersion, $targetVersion);

		$app = new TransmissionApp($targetVersion);
		$target = $app->Transmission;
		$this->result = new ConversionResult($target, $sourceVersion, $targetVersion);

		$target
			->setSenderType($source->getSenderType())
			->setSenderID($source->getSenderID())
			->setSenderName($source->getSenderName())
			->setSenderSocietyCode($source->getSenderSocietyCode())
			->setReceiverType($source->getReceiverType())
			->setReceiverID($source->getReceiverID())
			->setReceiverName($source->getReceiverName())
			->setReceiverSocietyCode($source->getReceiverSocietyCode());

		$this->copyFields($source->__getRecord('HDR'), $target->__getRecord('HDR'), 'HDR');

		foreach ($source->__getStructure('Groups') as $sourceGroup) {
			$group = $target->createGroup($sourceGroup->getTransactionType());
			$where = sprintf('group %d (%s)', $group->getGroupID(), $group->getTransactionType());
			$this->copyFields($sourceGroup->__getRecord('GRH'), $group->__getRecord('GRH'), $where . ' GRH');
			$this->copyFields($sourceGroup->__getRecord('GRT'), $group->__getRecord('GRT'), $where . ' GRT');

			foreach ($sourceGroup->__getStructure('TransactionGroups') as $sourceTransaction) {
				$this->convertTransaction($sourceTransaction, $group->createTransactionGroup(), $where);
			}
		}

		$this->copyFields($source->__getRecord('TRL'), $target->__getRecord('TRL'), 'TRL');

		return $this->result;
	}

	/**
	 * Convert a file on disk; the result also carries the file name with the target extension.
	 */
	public function convertFile(string $path, float $targetVersion): ConversionResult
	{
		$fi = new FileInterface();
		$fi->parseFilename(basename($path));
		$source = $fi->parseString((string) file_get_contents($path));
		$result = $this->convert($source, $targetVersion);
		$result->setSuggestedFilename(self::targetFilename(basename($path), $targetVersion));
		return $result;
	}

	/**
	 * CW150024007_UN.V21.002 -> CW150024007_UN.V22.002
	 */
	public static function targetFilename(string $filename, float $targetVersion): string
	{
		$extension = sprintf('V%d%d', (int) floor($targetVersion), (int) round(($targetVersion - floor($targetVersion)) * 10));
		if (preg_match('/\.v2\d(\.|$)/i', $filename)) {
			return preg_replace_callback('/\.(v)2\d(\.|$)/i', fn($m) => '.' . ($m[1] === 'v' ? strtolower($extension) : $extension) . $m[2], $filename, 1);
		}
		return $filename . '.' . $extension;
	}

	private function convertTransaction($sourceTransaction, $transaction, string $where): void
	{
		$header = $transaction->getTransaction();
		$label = sprintf('%s transaction %d', $where, $header->getTransactionSequenceNumber()->getRawValue());
		$this->copyRecord($sourceTransaction->getTransaction(), $header, $label);

		/** @var object[] $created target records of this transaction in file order (parents for the records that follow) */
		$created = [$header];
		foreach ($sourceTransaction->getDetailRecords() as $sourceRecord) {
			$type = $sourceRecord->getRecordType();
			$method = 'create' . $type . 'Record';
			$record = null;
			for ($i = count($created) - 1; $i >= 0; $i--) {
				if (method_exists($created[$i], $method)) {
					$record = $created[$i]->$method();
					break;
				}
			}
			if ($record === null) {
				$this->result->recordDropped($type, sprintf('%s: %s record #%s dropped, CWR %.1f has no such record', $label, $type, $sourceRecord->getRecordSequenceNumber()->getRawValue(), $this->targetVersion));
				continue;
			}
			$this->copyRecord($sourceRecord, $record, sprintf('%s %s #%s', $label, $type, $record->getRecordSequenceNumber()->getRawValue()));
			$created[] = $record;
		}
	}

	private function copyRecord($source, $target, string $label): void
	{
		$type = $source->getRecordType();
		$this->copyFields($source, $target, $label);

		if ($type === 'PWR') {
			$this->derivePublisherLink($source, $target, $label);
		}
	}

	/**
	 * Copy every field both records have, as it appears on file. The copied target field keeps
	 * the copied value (its dynamic value, if any, is switched off); fields only the target has
	 * keep their own defaults or dynamic values.
	 */
	private function copyFields($source, $target, string $label): void
	{
		$type = $source->getRecordType();
		$skip = array_merge(self::SKIP_ALWAYS, self::SKIP_BY_TYPE[$type] ?? []);
		$renamed = self::RENAMED[$this->direction][$type] ?? [];
		$numericOnly = $this->targetVersion < 2.15 ? (self::NUMERIC_ONLY_IN_21[$type] ?? []) : [];

		foreach ($source->getFields() as $key => $element) {
			if (in_array($key, $skip, true)) {
				continue;
			}
			$targetKey = $renamed[$key] ?? $key;
			if (!$target->hasField($targetKey)) {
				if (!$element->isEmpty() && !in_array($key, self::SILENT_DROP[$type] ?? [], true)) {
					$this->result->fieldDropped($type, $key, sprintf("%s: %s '%s' dropped, CWR %.1f has no such field", $label, $element->getName(), trim($element->getFormattedValue()), $this->targetVersion));
				}
				continue;
			}
			$text = $element->getFormattedValue();
			$field = $target->field($targetKey);
			if ($element->getFormat() === FormatData::FORMAT_TYPE_NUMERIC && $field->getFormat() !== FormatData::FORMAT_TYPE_NUMERIC && (int) $element->getRawValue() === 0) {
				continue; // an empty numeric field (zeros) becomes a blank text field, e.g. the 2.1 V-ISAN segments
			}
			if (in_array($key, $numericOnly, true) && trim($text) !== '' && !ctype_digit(trim($text))) {
				$this->result->fieldDropped($type, $key, sprintf("%s: %s '%s' dropped, the CWR 2.1 field is numeric", $label, $element->getName(), trim($text)));
				continue;
			}
			$field->setValue($text);
			$field->disableDynamicValue();
		}
	}

	/**
	 * PWR links a writer to a publisher by Publisher IP # (2.1) and additionally by Publisher
	 * Sequence # (2.2). Derive whichever the target has and the source lacks.
	 */
	private function derivePublisherLink($source, $target, string $label): void
	{
		$publisher = $source->getReferencedPublisher();
		if ($target->hasField('PublisherSequenceNumber') && !$source->hasField('PublisherSequenceNumber')) {
			if ($publisher === null) {
				$this->result->note(sprintf("%s: Publisher Sequence # left blank, no SPU/OPU with Interested Party # '%s' precedes the PWR", $label, trim((string) $source->getPublisherIPNumber())));
				return;
			}
			$target->setPublisherSequenceNumber($publisher->getPublisherSequenceNumber());
			$this->result->derived('PWR', 'PublisherSequenceNumber');
			return;
		}
		if (!$target->hasField('PublisherSequenceNumber') && $source->hasField('PublisherSequenceNumber')) {
			if ($publisher !== null && $target->field('PublisherIPNumber')->isEmpty()) {
				$target->setPublisherIPNumber(trim($publisher->field('InterestedPartyNumber')->getFormattedValue()));
				$target->setPublisherName(trim($publisher->field('PublisherName')->getFormattedValue()));
				$this->result->derived('PWR', 'PublisherIPNumber');
				$this->result->note(sprintf('%s: Publisher IP # and name taken from publisher chain %d', $label, (int) $source->getPublisherSequenceNumber()));
			}
		}
	}
}
