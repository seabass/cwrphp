<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Structure;

use Cwrphp\Model;
use Cwrphp\Model\Collection;
use Cwrphp\Model\Entity\SendingEntity;
use Cwrphp\Model\Entity\ReceivingEntity;
use Cwrphp\System\Textadapter;
use Cwrphp\Exception\StructureException;
use Cwrphp\Exception\InvalidArgumentException;

/**
 * A CRD file: HDR, one group per transaction type, TRL. Shared by every CRD version; the
 * version namespaces (CRD22, CRD30) set the constants and the per-revision version strings.
 *
 * CRD is a forward-reference model: the SDN group declares exploitation sources (ESI),
 * interested parties (IPI), audio-visual works (API) and recorded products (RPI) that the
 * MWN transactions refer to by identifier. The find*() methods resolve those references.
 */
abstract class Transmission extends \Cwrphp\Model\Transmission
{
	public const FORMAT = 'CRD';

	/**
	 * Record namespace under Cwrphp\Model, e.g. "CRD22"; set by the version subclass.
	 */
	public const NAMESPACE = '';
	/**
	 * CRD version as a float (2.2, 3.0); set by the version subclass.
	 */
	public const VERSION = 0.0;
	/**
	 * Revisions of this version whose layouts this namespace represents.
	 */
	public const REVISIONS = [0];
	/**
	 * Revision assumed when none is set (the latest).
	 */
	public const DEFAULT_REVISION = 0;
	/**
	 * Fixed record length: every record is padded to the longest record layout of the version.
	 */
	public const RECORD_LENGTH = 0;

	/**
	 * Group order required by the spec: metadata before exploitation, RGT last (ACK files stand alone).
	 */
	public const TRANSACTION_TYPES = ['SDN', 'MWN', 'AHP', 'SIN', 'RGT', 'ACK'];

	public $SendingEntity;
	public $ReceivingEntity;

	/**
	 * Revision of the specification this file follows (affects version strings).
	 */
	protected int $revision;

	/**
	 * Pad records to this length when writing; null = pad to the longest record present.
	 */
	private ?int $recordLength;

	public function __construct(?int $revision = null)
	{
		parent::__construct();

		$this->revision = static::DEFAULT_REVISION;
		if ($revision !== null) {
			$this->setRevision($revision);
		}
		$this->recordLength = static::RECORD_LENGTH;

		$this->SendingEntity = new SendingEntity();
		$this->ReceivingEntity = new ReceivingEntity();

		$ns = '\\Cwrphp\\Model\\' . static::NAMESPACE;
		$hdr = $ns . '\\Record\\ControlRecord\\HDR';
		$trl = $ns . '\\Record\\ControlRecord\\TRL';

		$this->_addRecord('HDR', new $hdr($this));
		$this->_addStructure('Groups', new Collection());
		$this->_addRecord('TRL', new $trl($this));
	}


	/**
	 * ==============================================
	 * VERSION / REVISION
	 * ==============================================
	 */

	public function getVersion(): float
	{
		return static::VERSION;
	}

	public function getRevision(): int
	{
		return $this->revision;
	}

	public function setRevision(int $revision)
	{
		if (!in_array($revision, static::REVISIONS, true)) {
			throw new InvalidArgumentException(sprintf('CRD %.1f has no revision %d in this implementation (known: %s)', static::VERSION, $revision, implode(', ', static::REVISIONS)));
		}
		$this->revision = $revision;
		return $this;
	}

	/**
	 * The EDI version number written in SDN-13 for this version and revision ("0220", "03.05").
	 */
	abstract public function getVersionNumber(): string;

	/**
	 * The CIS EDI standard version written in HDR ("02.10").
	 */
	abstract public function getEdiStandardVersion(): string;

	/**
	 * The GRH version field ("02.20" for CRD 2.2; null = filler, CRD 3.0 Rev2+).
	 */
	abstract public function getGroupVersionNumber(): ?string;


	/**
	 * ==============================================
	 * GROUPS AND TRANSACTIONS
	 * ==============================================
	 */

	/**
	 * Create a group for one transaction type (SDN, MWN, AHP, SIN, RGT, ACK).
	 */
	public function createGroup(string $TransactionType)
	{
		$TransactionType = strtoupper($TransactionType);
		if (!in_array($TransactionType, self::TRANSACTION_TYPES, true)) {
			throw new StructureException("Unknown CRD transaction type [{$TransactionType}]");
		}

		$class = '\\Cwrphp\\Model\\' . static::NAMESPACE . '\\Structure\\Group';
		$Group = new $class($this, $TransactionType);
		$this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'][] = $Group;
		$Group->setGroupID($this->iterateGroupID());

		return $Group;
	}

	/**
	 * @return Group[]
	 */
	public function getGroups(): array
	{
		return $this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups']->getArrayCopy();
	}

	/**
	 * The first group of a transaction type, or null.
	 */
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

	/**
	 * The Society Distribution Notification of the file, or null when it has none yet.
	 */
	public function getSDN()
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

	/**
	 * The IPI record declaring an interested party number, or null.
	 */
	public function findIPI($interestedPartyNumber)
	{
		return $this->findDeclared('IPI', 'InterestedPartyNumber', $interestedPartyNumber);
	}

	/**
	 * The ESI record declaring an exploitation source identifier, or null.
	 */
	public function findESI($exploitationSourceIdentifier)
	{
		return $this->findDeclared('ESI', 'ExploitationSourceIdentifier', $exploitationSourceIdentifier);
	}

	/**
	 * The API record declaring a society AV work identifier, or null.
	 */
	public function findAPI($societyAVWorkIdentifier)
	{
		return $this->findDeclared('API', 'SocietyAVWorkIdentifier', $societyAVWorkIdentifier);
	}

	/**
	 * The RPI record declaring a recorded product identifier, or null.
	 */
	public function findRPI($recordedProductIdentifier)
	{
		return $this->findDeclared('RPI', 'RecordedProductIdentifier', $recordedProductIdentifier);
	}

	/**
	 * The CCR record for a currency code, or null.
	 */
	public function findCCR($currencyCode)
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

	/**
	 * Identifiers compare trimmed and case-insensitively; numeric identifiers ignore leading zeros.
	 */
	public static function normaliseIdentifier($value): string
	{
		$v = strtoupper(trim((string) $value));
		if ($v !== '' && ctype_digit($v)) {
			return ltrim($v, '0') === '' ? '0' : ltrim($v, '0');
		}
		return $v;
	}


	/**
	 * ==============================================
	 * OUTPUT
	 * ==============================================
	 */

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
