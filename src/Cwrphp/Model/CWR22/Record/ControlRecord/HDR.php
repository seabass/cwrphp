<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\ControlRecord;

use Cwrphp\Model;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\LookupProcessor;
use Cwrphp\Validation\Edit;

/**
 * HDR: Transmission Header (CWR 2.2 Rev2, 3.5)
 */
final class HDR extends \Cwrphp\Model\CWR22\Record\ControlRecord\BaseControlRecord
{
	private $Transmission;

	public function __construct(\Cwrphp\Model\CWR22\Structure\Transmission $Transmission)
	{
		parent::__construct('HDR');

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "HDR = Transmission Header",
			"Value"			=> "HDR",
			"LookupTable"	=> "CWR22\RecordType",
		]);
		$this->_addField('SenderType', [
			"Name"			=> "Sender Type",
			"Start"			=> 4,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates if the sender of the file is a society or a publisher. Values are PB = Publisher, SO = Society, AA = Administrative Agency, WR = Writer. If CWR Sender ID (IPNN) greater than 9 digits (without the 2 leading 0) then use Sender Type field to provide leading numbers of the CWR Sender ID. From Rev3 on, positions 4-14 are one SenderIdentifier (see getSenderIdentifier()).",
			"DynamicValue"	=> fn() => $this->isRevision3()
				? substr($this->buildSenderIdentifier(), 0, 2)
				: $this->Transmission->SendingEntity->getEntityType(),
		]);
		$this->_addField('SenderID', [
			"Name"			=> "Sender ID",
			"Start"			=> 6,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If Sender Type is equal to PB, AA, or WR, the sender must enter their assigned CWR IPI # in this field. These values reside in the CWR Sender ID and Codes Table. If Sender Type is equal to SO, the sending society must enter their Society Code. These values reside in the Society Code Table. If CWR Sender ID (IPNN) greater than 9 digits then use Sender ID to provide remaining numbers of the CWR Sender ID.",
			"DynamicValue"	=> fn() => $this->isRevision3()
				? (int) substr($this->buildSenderIdentifier(), 2)
				: $this->Transmission->SendingEntity->getEntityID(),
		]);
		$this->_addField('SenderName', [
			"Name"			=> "Sender Name",
			"Start"			=> 15,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of the sender (publisher, society, agency)",
			"DynamicValue"	=> fn() => $this->Transmission->SendingEntity->getEntityName(),
		]);
		$this->_addField('EDIStandardVersionNumber', [
			"Name"			=> "EDI Standard Version Number",
			"Start"			=> 60,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates which version of the header and trailer records was used to create the data in this file. This field must be set to 01.10 for this version of the standard.",
			"DynamicValue"	=> fn() => $this->getConfig('EDI_VERSION'),
		]);
		$this->_addField('CreationDate', [
			"Name"			=> "Creation Date",
			"Start"			=> 65,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date that this file was created.",
			"DynamicValue"	=> fn() => $this->getConfig('CreationDate'),
		]);
		$this->_addField('CreationTime', [
			"Name"			=> "Creation Time",
			"Start"			=> 73,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The time of day that this file was created.",
			"DynamicValue"	=> fn() => self::timeOfDay($this->getConfig('CreationDate')),
		]);
		$this->_addField('TransmissionDate', [
			"Name"			=> "Transmission Date",
			"Start"			=> 79,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date that this file was transmitted to all receiving entities.",
			"DynamicValue"	=> fn() => $this->getConfig('TransmissionDate') ?? $this->getConfig('CreationDate'),
		]);
		$this->_addField('CharacterSet', [
			"Name"			=> "Character Set",
			"Start"			=> 87,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "To be used if this file contains data in a character set other than ASCII.",
			"LookupTable"	=> "CharacterSet",
		]);
		$this->_addField('Version', [
			"Name"			=> "Version",
			"Start"			=> 102,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "CWR version (2.2)",
			"Value"			=> "2.2",
		]);
		$this->_addField('Revision', [
			"Name"			=> "Revision",
			"Start"			=> 105,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "CWR revision number",
			"DynamicValue"	=> fn() => $this->getConfig('CWR_REVISION'),
		]);
		$this->_addField('SoftwarePackage', [
			"Name"			=> "Software Package",
			"Start"			=> 108,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the software package from which the file originated",
			"DynamicValue"	=> fn() => self::APPLICATION_NAME,
		]);
		$this->_addField('SoftwarePackageVersion', [
			"Name"			=> "Software Package Version",
			"Start"			=> 138,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Version of the software package from which the file originated",
			"DynamicValue"	=> fn() => self::APPLICATION_VERSION,
		]);

		return $this;
	}

	private static function timeOfDay($dateTime)
	{
		if ($dateTime instanceof \DateTimeInterface) {
			return ((int) $dateTime->format('G')) * 3600 + ((int) $dateTime->format('i')) * 60 + (int) $dateTime->format('s');
		}
		return null;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setSenderType($value)
	{
		$this->field('SenderType')->setValue($value);
		return $this;
	}
	public function setSenderID($value)
	{
		$this->field('SenderID')->setValue($value);
		return $this;
	}
	public function setSenderName($value)
	{
		$this->field('SenderName')->setValue($value);
		return $this;
	}
	public function setEDIStandardVersionNumber($value)
	{
		$this->field('EDIStandardVersionNumber')->setValue($value);
		return $this;
	}
	public function setCreationDate($value)
	{
		$this->field('CreationDate')->setValue($value);
		return $this;
	}
	public function setCreationTime($value)
	{
		$this->field('CreationTime')->setValue($value);
		return $this;
	}
	public function setTransmissionDate($value)
	{
		$this->field('TransmissionDate')->setValue($value);
		return $this;
	}
	public function setCharacterSet($value)
	{
		$this->field('CharacterSet')->setValue($value);
		return $this;
	}
	public function setVersion($value)
	{
		$this->field('Version')->setValue($value);
		return $this;
	}
	public function setRevision($value)
	{
		$this->field('Revision')->setValue($value);
		return $this;
	}
	public function setSoftwarePackage($value)
	{
		$this->field('SoftwarePackage')->setValue($value);
		return $this;
	}
	public function setSoftwarePackageVersion($value)
	{
		$this->field('SoftwarePackageVersion')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	/**
	 * Sender Type. In a Rev3 file the type is implied by the SenderIdentifier: SO (society),
	 * AA (administrative agency acting for a society), or PB for an 11-digit IPI Name Number
	 * (a publisher, a writer, or an agency acting for one publisher; the file cannot tell them apart).
	 */
	public function getSenderType()
	{
		if (!$this->isRevision3()) {
			return $this->field('SenderType')->getRawValue();
		}
		$identifier = $this->getSenderIdentifier();
		foreach (['SO', 'AA'] as $prefix) {
			if (str_starts_with($identifier, $prefix)) {
				return $prefix;
			}
		}
		return 'PB';
	}
	/**
	 * Sender ID. In a Rev3 file: the society code of an SO/AA identifier, otherwise the IPI Name
	 * Number the identifier holds.
	 */
	public function getSenderID()
	{
		if (!$this->isRevision3()) {
			return $this->field('SenderID')->getRawValue();
		}
		$identifier = $this->getSenderIdentifier();
		if (preg_match('/^(?:SO|AA)\d{6}(\d{3})$/', $identifier, $m)) {
			return (int) $m[1];
		}
		return ctype_digit($identifier) ? (int) $identifier : $identifier;
	}
	/**
	 * Positions 4-14 as one value: the Rev3 SenderIdentifier (11-digit IPI Name Number,
	 * "SO" + 000000 + society code, or "AA" + 000000 + society code). For older revisions this is
	 * Sender Type followed by the zero-filled Sender ID.
	 */
	public function getSenderIdentifier(): string
	{
		$type = (string) $this->field('SenderType')->getRawValue();
		$id = $this->field('SenderID')->getRawValue();
		$id = is_int($id) ? str_pad((string) $id, 9, '0', STR_PAD_LEFT) : (string) $id;
		return str_pad($type, 2, ' ') . $id;
	}
	/**
	 * Set positions 4-14 from a Rev3 SenderIdentifier, e.g. "00817344242", "SO000000058" or
	 * "AA000000058", instead of deriving it from the sending entity.
	 */
	public function setSenderIdentifier(string $identifier)
	{
		$identifier = strtoupper(trim($identifier));
		if (ctype_digit($identifier)) {
			$identifier = str_pad($identifier, 11, '0', STR_PAD_LEFT);
		}
		if (!preg_match('/^(?:\d{11}|(?:SO|AA)\d{9})$/', $identifier)) {
			throw new \Cwrphp\Exception\InvalidArgumentException("Invalid SenderIdentifier [{$identifier}]: expected 11 digits, SO000000nnn or AA000000nnn");
		}
		$this->field('SenderType')->setValue(substr($identifier, 0, 2));
		$this->field('SenderType')->disableDynamicValue();
		$this->field('SenderID')->setValue(substr($identifier, 2));
		$this->field('SenderID')->disableDynamicValue();
		return $this;
	}
	/**
	 * Whether the transmission declares CWR 2.2 Revision 3 or later.
	 */
	public function isRevision3(): bool
	{
		return $this->Transmission->isRevision3();
	}
	/**
	 * The Rev3 SenderIdentifier for the sending entity: societies "SO" + 000000 + society code,
	 * everyone else (publishers, writers, agencies acting for a publisher) the 11-digit IPI Name Number.
	 */
	private function buildSenderIdentifier(): string
	{
		$entity = $this->Transmission->SendingEntity;
		$id = (string) $entity->getEntityID();
		if ($entity->getEntityType() === 'SO') {
			return 'SO000000' . str_pad(substr($id, -3), 3, '0', STR_PAD_LEFT);
		}
		return str_pad(substr($id, -11), 11, '0', STR_PAD_LEFT);
	}
	public function getSenderName()
	{
		return $this->field('SenderName')->getRawValue();
	}
	public function getEDIStandardVersionNumber()
	{
		return $this->field('EDIStandardVersionNumber')->getRawValue();
	}
	public function getCreationDate()
	{
		return $this->field('CreationDate')->getRawValue();
	}
	public function getCreationTime()
	{
		return $this->field('CreationTime')->getRawValue();
	}
	public function getTransmissionDate()
	{
		return $this->field('TransmissionDate')->getRawValue();
	}
	public function getCharacterSet()
	{
		return $this->field('CharacterSet')->getRawValue();
	}
	public function getVersion()
	{
		return $this->field('Version')->getRawValue();
	}
	public function getRevision()
	{
		return $this->field('Revision')->getRawValue();
	}
	public function getSoftwarePackage()
	{
		return $this->field('SoftwarePackage')->getRawValue();
	}
	public function getSoftwarePackageVersion()
	{
		return $this->field('SoftwarePackageVersion')->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 3.5 HDR Field Level Validation)
	 * ==============================================
	 */

	/**
	 * The sender's entry in the CWR Sender ID and Codes table, when the sender is a publisher/agency/writer.
	 */
	public function lookupSender(): ?array
	{
		$id = $this->getSenderID();
		if ($id === null || $id === '') {
			return null;
		}
		$found = (new LookupProcessor('SenderID'))->findValue($id);
		return is_array($found) ? $found : null;
	}

	/**
	 * The sender's entry in the Society Code table, when the sender is a society.
	 */
	public function lookupSenderSociety(): ?array
	{
		$id = $this->getSenderID();
		if ($id === null || $id === '') {
			return null;
		}
		$found = (new LookupProcessor('SocietyCode'))->findValue($id);
		return is_array($found) ? $found : null;
	}

	private static function sameName(?string $a, ?string $b): bool
	{
		$norm = fn(?string $s) => preg_replace('/[^A-Z0-9]/', '', strtoupper(\Cwrphp\Formatter\Formatter::toAscii((string) $s)));
		$a = $norm($a);
		$b = $norm($b);
		if ($a === '' || $b === '') {
			return false;
		}
		// The 45-character field may truncate the registered name
		return $a === $b || str_starts_with($b, $a) || str_starts_with($a, $b);
	}

	public function edits(): array
	{
		$isType = fn(string ...$types) => fn(HDR $r) => in_array($r->getSenderType(), $types, true);

		return [
			Edit::field(1, 'RecordType')->er()
				->describe('Record Type must be equal to HDR.')
				->mustEqual('HDR'),

			// Removed in Rev3: Sender Type and Sender ID are one SenderIdentifier
			Edit::field(2, 'SenderType')->er()->untilRevision(2)
				->describe('Sender Type must be equal to PB (publisher), SO (society), WR (writer), or AA (administrative agency) except where sender needs to use the Sender Type field to supply the leading 2 numbers of their IPNN.')
				->check(fn(HDR $r) => in_array($r->getSenderType(), ['PB', 'SO', 'WR', 'AA'], true) || preg_match('/^\d{2}$/', (string) $r->getSenderType()) === 1),

			Edit::field(3, 'SenderID')->er()
				->describe('If Sender Type is equal to PB, WR, or AA, Sender ID must be entered and must match the assigned entry in the CWR Sender ID and Codes Table (Sender Type plus Sender ID when the Sender Type carries the leading digits of the IPNN).')
				->when(fn(HDR $r) => $isType('PB', 'WR', 'AA')($r) || preg_match('/^\d{2}$/', (string) $r->getSenderType()) === 1)
				->check(function (HDR $r) {
					$id = (string) $r->getSenderID();
					if ($id === '') {
						return false;
					}
					if (preg_match('/^\d{2}$/', (string) $r->getSenderType())) {
						$id = $r->getSenderType() . str_pad($id, 9, '0', STR_PAD_LEFT);
					}
					return (new LookupProcessor('SenderID'))->findValue($id) !== false;
				}),

			Edit::field(4, 'SenderID')->er()
				->describe('If Sender Type is equal to SO, Sender ID must be entered and must match an entry in the Society Code Table.')
				->when($isType('SO'))
				->check(function (HDR $r) {
					// Rev3: formatted as SO000000 + 3-digit Society Code
					if ($r->isRevision3() && !preg_match('/^SO000000\d{3}$/', $r->getSenderIdentifier())) {
						return 'SenderIdentifier ' . trim($r->getSenderIdentifier()) . ' is not SO000000 followed by a 3-digit Society Code';
					}
					return $r->lookupSenderSociety() !== null;
				}),

			Edit::field(5, 'SenderName')->er()
				->describe('If Sender Type is equal to PB, Sender Name must match the name on the corresponding entry in the CWR Sender ID and Codes Table.')
				->when(fn(HDR $r) => $isType('PB')($r) && $r->lookupSender() !== null)
				->check(fn(HDR $r) => self::sameName((string) $r->getSenderName(), $r->lookupSender()['SenderName'] ?? null)),

			Edit::field(6, 'SenderName')->er()
				->describe('If Sender Type is equal to SO, Sender Name must match the name on the corresponding entry in the Society Code Table.')
				->when(fn(HDR $r) => $isType('SO')($r) && $r->lookupSenderSociety() !== null)
				->check(fn(HDR $r) => self::sameName((string) $r->getSenderName(), $r->lookupSenderSociety()['code'] ?? null)),

			Edit::field(7, 'SenderID')->er()
				->describe('If Sender Type is equal to AA, Sender ID must contain the IPI# of the Publisher that the Administrative Agency is acting on behalf of.')
				->when($isType('AA'))
				->check(function (HDR $r) {
					// Rev3: or AA000000 + 3-digit Society Code
					if ($r->isRevision3()) {
						return preg_match('/^AA000000\d{3}$/', $r->getSenderIdentifier()) === 1 && $r->lookupSenderSociety() !== null;
					}
					return $r->lookupSender() !== null;
				}),

			Edit::field(8, 'SenderName')->er()
				->describe('If Sender Type is equal to AA, Sender Name must match the name on the corresponding entry in the Publisher Code Table (Rev3: or Society Code Table).')
				->when(fn(HDR $r) => $isType('AA')($r) && ($r->isRevision3() ? $r->lookupSenderSociety() : $r->lookupSender()) !== null)
				->check(fn(HDR $r) => $r->isRevision3()
					? self::sameName((string) $r->getSenderName(), $r->lookupSenderSociety()['code'] ?? null)
					: self::sameName((string) $r->getSenderName(), $r->lookupSender()['SenderName'] ?? null)),

			Edit::field(9, 'EDIStandardVersionNumber')->er()
				->describe('EDI Standard Version Number must be equal to the constant value "01.10".')
				->mustEqual('01.10'),

			Edit::field(10, 'CreationDate')->er()
				->describe('Creation Date must be a valid date.')
				->mustBeEntered()->mustBeValidDate(),

			Edit::field(11, 'TransmissionDate')->er()
				->describe('Transmission Date must be a valid date.')
				->mustBeEntered()->mustBeValidDate(),

			// Removed in Rev3
			Edit::field(12, 'SenderID')->er()->untilRevision(2)
				->describe('If the Sender Type is PB, the Sender ID must be for an approved CWR participant.')
				->when($isType('PB'))
				->check(function (HDR $r) {
					$sender = $r->lookupSender();
					if ($sender === null) {
						return false;
					}
					return empty($sender['EndDate']) || $sender['EndDate'] >= date('Y-m-d');
				}),

			Edit::field(13, 'SenderID')->er()
				->describe('If the Sender Type is equal to WR, Sender ID must be a valid IPI # for a writer.')
				->when($isType('WR'))
				->external('IPI database'),

			Edit::field(14, 'CharacterSet')->er()
				->describe('If entered, the Character Set must be one of Traditional [Big5] or Simplified [GB] or a value from the Unicode table, UTF-8.')
				->check(function (HDR $r) {
					$e = $r->field('CharacterSet');
					return $e->isEmpty() || $e->lookupMatches() || in_array(strtoupper((string) $e->getRawValue()), ['UTF-8', 'UTF8'], true);
				}),

			Edit::field(15, 'Version')->er()
				->describe('Version if entered must be 2.2.')
				->mustBeIn(['2.2']),

			Edit::field(16, 'Revision')->er()
				->describe('Revision number if entered must be a valid CWR version 2.2 revision number from the version number lookup table.')
				->check(function (HDR $r) {
					$e = $r->field('Revision');
					return $e->isEmpty() || (is_int($e->getRawValue()) && in_array($e->getRawValue(), \Cwrphp\Model\CWR22\Structure\Transmission::REVISIONS, true));
				}),
		];
	}
}
