<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Record\ControlRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\Crd\Structure\Transmission;
use Cwrphp\Validation\Edit;
use Cwrphp\LookupProcessor;
use Cwrphp\Formatter\Formatter;

/**
 * HDR: Transmission Header (CIS guidelines for EDI 2.1, SR09-0081 3.5; embedded in CRD 3.0 2.2.1).
 *
 * Shares the first 101 characters with the CWR HDR; CRD then carries the original file
 * name (acknowledgements) and the sender's IPI name number instead of the CWR version fields.
 * The Standard Version Number depends on the CRD version/revision (see Transmission).
 */
abstract class HDR extends BaseControlRecord
{
	protected $Transmission;

	public function __construct(Transmission $Transmission)
	{
		parent::__construct('HDR');

		$this->Transmission = $Transmission;
		$ns = $Transmission::NAMESPACE;

		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "HDR = Transmission Header",
			"Value"			=> "HDR",
			"LookupTable"	=> $ns . "\\RecordType",
		]);
		$this->_addField('SenderType', [
			"Name"			=> "Sender Type",
			"Start"			=> 4,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates if the sender of the file is a society or a publisher. Values: PB = Publisher, WR = Writer, SO = Society, AA = Administrative Agency.",
			"DynamicValue"	=> fn() => $this->Transmission->SendingEntity->getEntityType(),
		]);
		$this->_addField('SenderID', [
			"Name"			=> "Sender ID",
			"Start"			=> 6,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If the sender is a society, or an administrative agency acting on behalf of societies, the sender must enter their Society Code. These values reside in the Society Code Table.",
			"DynamicValue"	=> fn() => $this->Transmission->SendingEntity->getEntityID(),
		]);
		$this->_addField('SenderName', [
			"Name"			=> "Sender Name",
			"Start"			=> 15,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of the sender.",
			"DynamicValue"	=> fn() => $this->Transmission->SendingEntity->getEntityName(),
		]);
		$this->_addField('StandardVersionNumber', [
			"Name"			=> "Standard Version Number",
			"Start"			=> 60,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates which version of the header and trailer records was used to create the data in this file (02.10 for the CIS EDI guidelines 2.1; CRD 3.0 Rev0 and Rev1 printed 02.00).",
			"DynamicValue"	=> fn() => $this->Transmission->getEdiStandardVersion(),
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
			"Name"			=> "Character set",
			"Start"			=> 87,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Describes the character set used in the file when this is not ASCII Code Page 437 (CP437) English and Western European character sets.",
			"LookupTable"	=> $ns . "\\CharacterSet",
		]);
		$this->_addField('OriginalFile', [
			"Name"			=> "Original File",
			"Start"			=> 102,
			"Size"			=> 27,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "For acknowledgement files only, contains the name of the original file of transactions to which this file is responding.",
		]);
		$this->_addField('SenderIPNameNumber', [
			"Name"			=> "Sender IP Name Number",
			"Start"			=> 129,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If the sender is a member of a society or an agency acting on behalf of such, the sender must enter their IPI Name # in this field.",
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

	public function getTransmission()
	{
		return $this->Transmission;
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
	public function setStandardVersionNumber($value)
	{
		$this->field('StandardVersionNumber')->disableDynamicValue();
		$this->field('StandardVersionNumber')->setValue($value);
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
	public function setOriginalFile($value)
	{
		$this->field('OriginalFile')->setValue($value);
		return $this;
	}
	public function setSenderIPNameNumber($value)
	{
		$this->field('SenderIPNameNumber')->setValue($value);
		return $this;
	}

	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSenderType()
	{
		return $this->field('SenderType')->getRawValue();
	}
	public function getSenderID()
	{
		return $this->field('SenderID')->getRawValue();
	}
	public function getSenderName()
	{
		return $this->field('SenderName')->getRawValue();
	}
	public function getStandardVersionNumber()
	{
		return $this->field('StandardVersionNumber')->getRawValue();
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
	public function getOriginalFile()
	{
		return $this->field('OriginalFile')->getRawValue();
	}
	public function getSenderIPNameNumber()
	{
		return $this->field('SenderIPNameNumber')->getRawValue();
	}

	/**
	 * ==============================================
	 * VALIDATION (CIS guidelines for EDI 2.1, SR09-0081 3.5.3)
	 * ==============================================
	 */
	public function edits(): array
	{
		$isType = fn(string ...$types) => fn(HDR $r) => in_array($r->getSenderType(), $types, true);

		return [
			Edit::field(1, 'RecordType')->er()->describe('Record Type must be equal to HDR.')->mustEqual('HDR'),
			Edit::field(2, 'SenderType')->er()
				->describe('Sender Type must be equal to PB (publisher), WR (writer), SO (society), or AA (administrative agency).')
				->mustBeEntered()->mustBeIn(['PB', 'WR', 'SO', 'AA']),
			Edit::field(3, 'SenderIPNameNumber')->er()
				->describe('If Sender Type is equal to PB or WR, Sender IP Name Number must be entered and must match an entry in IPI.')
				->when($isType('PB', 'WR'))->mustBeEntered(),
			Edit::field(3.1, 'SenderIPNameNumber')->er()->describe('Sender IP Name Number must match an entry in IPI.')
				->when(fn(HDR $r) => $isType('PB', 'WR')($r) && !$r->field('SenderIPNameNumber')->isEmpty())->external('IPI database'),
			Edit::field(4, 'SenderID')->er()
				->describe('If Sender Type is equal to SO, Sender ID must be entered and must match an entry in the Society Code Table.')
				->when($isType('SO'))->mustBeEntered()
				->check(fn(HDR $r) => (new LookupProcessor('SocietyCode'))->findValue($r->getSenderID()) !== false),
			Edit::field(5, 'SenderName')->er()
				->describe('If Sender Type is equal to PB or WR Sender Name must match the name on the corresponding entry in the IPI database.')
				->when($isType('PB', 'WR'))->mustBeEntered(),
			Edit::field(6, 'SenderName')->er()
				->describe('If Sender Type is equal to SO (or AA sending on behalf of societies), Sender Name must match the name on the corresponding entry in the Society Code Table.')
				->when(fn(HDR $r) => $isType('SO')($r) && is_array((new LookupProcessor('SocietyCode'))->findValue($r->getSenderID())))
				->check(function (HDR $r) {
					$society = (new LookupProcessor('SocietyCode'))->findValue($r->getSenderID());
					$norm = fn($s) => preg_replace('/[^A-Z0-9]/', '', strtoupper(Formatter::toAscii((string) $s)));
					$a = $norm($r->getSenderName());
					$b = $norm($society['code'] ?? '');
					return $a === '' || $b === '' || $a === $b || str_starts_with($a, $b) || str_starts_with($b, $a);
				}),
			Edit::field(7, 'SenderIPNameNumber')->er()
				->describe('If Sender Type is equal to AA and the agency is sending on behalf of a publisher, the Sender IP Name Number must contain the IPI Name Number of the Publisher.')
				->when(fn(HDR $r) => $isType('AA')($r) && $r->field('SenderID')->isEmpty())->mustBeEntered(),
			Edit::field(8, 'StandardVersionNumber')->er()
				->describe('Standard Version Number must be equal to the constant value of the CIS EDI standard in force for this CRD version/revision (02.10; 02.00 in CRD 3.0 Rev0/Rev1).')
				->mustEqual(fn(HDR $r) => $r->Transmission->getEdiStandardVersion()),
			Edit::field(9, 'CreationDate')->er()->describe('Creation Date must be a valid date.')->mustBeEntered()->mustBeValidDate(),
			Edit::field(10, 'TransmissionDate')->er()->describe('Transmission Date must be a valid date.')->mustBeEntered()->mustBeValidDate(),
			Edit::field(11, 'CharacterSet')->er()
				->describe('Character set must be present if the file contents are presented in a character set other than ASCII CP437. If entered, it must be Traditional [Big5], Simplified [GB] or a value from the Unicode table, UTF-8.')
				->check(fn(HDR $r) => $r->field('CharacterSet')->isEmpty() || $r->field('CharacterSet')->lookupMatches() || in_array(strtoupper((string) $r->getCharacterSet()), ['UTF-8', 'UTF8'], true)),
			Edit::field(12, 'OriginalFile')->er()
				->describe('Original file shall contain a standard file name when this file contains acknowledgement records in response to a file previously submitted.')
				->when(fn(HDR $r) => $r->Transmission->getGroup('ACK') !== null)->mustBeEntered(),
			Edit::field(13, 'SenderID')->er()
				->describe('If the Sender Type is AA and the agency is sending on behalf of societies, Sender ID must be entered and must match an entry in the Society Code Table.')
				->when(fn(HDR $r) => $isType('AA')($r) && !$r->field('SenderID')->isEmpty())
				->check(fn(HDR $r) => (new LookupProcessor('SocietyCode'))->findValue($r->getSenderID()) !== false),
		];
	}
}
