<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Structure;

use Cwrphp\Model;
use Cwrphp\Model\Collection;
use Cwrphp\Model\CRD22\Record;
use Cwrphp\Model\Entity\SendingEntity;
use Cwrphp\Model\Entity\ReceivingEntity;
use Cwrphp\System\Textadapter;
use Cwrphp\Exception\StructureException;

/**
 * A CRD 2.2 Rev0 file: HDR, one group per transaction type, TRL.
 *
 * CRD is a forward-reference model: the SDN group declares exploitation sources (ESI),
 * interested parties (IPI), audio-visual works (API) and recorded products (RPI) that the
 * MWN transactions refer to by identifier. The find*() methods resolve those references.
 */
final class Transmission extends \Cwrphp\Model\Transmission
{
	/** CRD EDI version number as written in SDN-13 for this specification (2.2 Rev0). */
	public const VERSION_NUMBER = '0220';
	/** Version (2.2) as a float, for file names and version checks. */
	public const VERSION = 2.2;
	public const REVISION = 0;
	/** CIS EDI standard version of the control records (SR09-0081). */
	public const EDI_STANDARD_VERSION = '02.10';
	/**
	 * Fixed record length of a CRD 2.2 file: every record is padded to the longest record
	 * layout of the specification (FEO, 605 characters).
	 */
	public const RECORD_LENGTH = 605;

	/** Group order required by the spec: metadata before exploitation, RGT last (ACK files stand alone). */
	public const TRANSACTION_TYPES = ['SDN', 'MWN', 'AHP', 'SIN', 'RGT', 'ACK'];

	public $SendingEntity;
	public $ReceivingEntity;

	/** Pad records to this length when writing; null = pad to the longest record present. */
	private ?int $recordLength = self::RECORD_LENGTH;

	public function __construct()
	{
		parent::__construct();

		$this->SendingEntity = new SendingEntity();
		$this->ReceivingEntity = new ReceivingEntity();

		$this->_addRecord('HDR', new Record\ControlRecord\HDR($this));
		$this->_addStructure('Groups', new Collection());
		$this->_addRecord('TRL', new Record\ControlRecord\TRL($this));
	}

	/**
	 * Create a group for one transaction type (SDN, MWN, AHP, SIN, RGT, ACK).
	 */
	public function createGroup(string $TransactionType): Group
	{
		$TransactionType = strtoupper($TransactionType);
		if (!in_array($TransactionType, self::TRANSACTION_TYPES, true)) {
			throw new StructureException("Unknown CRD transaction type [{$TransactionType}]");
		}

		$Group = new Group($this, $TransactionType);
		$this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'][] = $Group;
		$Group->setGroupID($this->iterateGroupID());

		return $Group;
	}

	/** @return Group[] */
	public function getGroups(): array
	{
		return $this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups']->getArrayCopy();
	}

	/** The first group of a transaction type, or null. */
	public function getGroup(string $TransactionType): ?Group
	{
		foreach ($this->getGroups() as $group) {
			if ($group->getTransactionType() === strtoupper($TransactionType)) {
				return $group;
			}
		}
		return null;
	}

	/**
	 * Transaction header records of one type across all groups, in file order
	 * (e.g. every MWN in the file).
	 *
	 * @return array
	 */
	public function getTransactions(string $TransactionType): array
	{
		$out = [];
		foreach ($this->getGroups() as $group) {
			if ($group->getTransactionType() === strtoupper($TransactionType)) {
				foreach ($group->getTransactions() as $transaction) {
					$out[] = $transaction;
				}
			}
		}
		return $out;
	}

	/** The Society Distribution Notification of the file, or null when it has none yet. */
	public function getSDN(): ?Record\TransactionHeaderRecord\SDN
	{
		$group = $this->getGroup('SDN');
		if (!$group) {
			return null;
		}
		$tg = $group->getLatestTransactionGroup();
		return $tg ? $tg->getTransaction() : null;
	}

	/**
	 * Detail records of one type from the SDN transaction (CCR, TDI, ESI, IPI, API, RPI).
	 */
	public function getSDNRecords(string $type): array
	{
		$sdn = $this->getSDN();
		return $sdn ? $sdn->getDetailRecordsOfType($type) : [];
	}

	/** The IPI record declaring an interested party number, or null. */
	public function findIPI($interestedPartyNumber): ?Record\DetailRecord\IPI
	{
		return $this->findDeclared('IPI', 'InterestedPartyNumber', $interestedPartyNumber);
	}

	/** The ESI record declaring an exploitation source identifier, or null. */
	public function findESI($exploitationSourceIdentifier): ?Record\DetailRecord\ESI
	{
		return $this->findDeclared('ESI', 'ExploitationSourceIdentifier', $exploitationSourceIdentifier);
	}

	/** The API record declaring a society AV work identifier, or null. */
	public function findAPI($societyAVWorkIdentifier): ?Record\DetailRecord\API
	{
		return $this->findDeclared('API', 'SocietyAVWorkIdentifier', $societyAVWorkIdentifier);
	}

	/** The RPI record declaring a recorded product identifier, or null. */
	public function findRPI($recordedProductIdentifier): ?Record\DetailRecord\RPI
	{
		return $this->findDeclared('RPI', 'RecordedProductIdentifier', $recordedProductIdentifier);
	}

	/** The CCR record for a currency code, or null. */
	public function findCCR($currencyCode): ?Record\DetailRecord\CCR
	{
		return $this->findDeclared('CCR', 'CurrencyCode', $currencyCode);
	}

	private function findDeclared(string $type, string $fieldKey, $value)
	{
		$needle = self::normaliseIdentifier($value);
		if ($needle === '') {
			return null;
		}
		foreach ($this->getSDNRecords($type) as $record) {
			if (self::normaliseIdentifier($record->field($fieldKey)->getRawValue()) === $needle) {
				return $record;
			}
		}
		return null;
	}

	/** Identifiers compare trimmed and case-insensitively; numeric identifiers ignore leading zeros. */
	public static function normaliseIdentifier($value): string
	{
		$v = strtoupper(trim((string) $value));
		if ($v !== '' && ctype_digit($v)) {
			return ltrim($v, '0') === '' ? '0' : ltrim($v, '0');
		}
		return $v;
	}

	/**
	 * Record length used when writing. Null pads to the longest record present in the file.
	 */
	public function setRecordLength(?int $length)
	{
		$this->recordLength = $length;
		return $this;
	}

	public function getRecordLength(): ?int
	{
		return $this->recordLength;
	}

	private function textadapter(): Textadapter
	{
		$adapter = (new Textadapter())->setModel($this);
		$adapter->setRecordLength($this->recordLength ?? $adapter->getLongestLineLength());
		return $adapter;
	}

	public function getFormattedText()
	{
		return $this->textadapter()->getFormattedText();
	}

	public function getFormattedTextColored()
	{
		return $this->textadapter()->getFormattedTextColored();
	}

	public function getFormattedTextHtml()
	{
		return $this->textadapter()->getFormattedTextHtml();
	}
}
