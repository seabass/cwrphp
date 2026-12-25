<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\LookupProcessor;

final class EWT extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
	) {
		parent::__construct('EWT');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create Records and Structures (in order of export)
		//// NET_Non-Roman_Alphabet_Title_for_Excerpts
		$this->_addRecord('NETRecord', null);

		// NET_Non-Roman_Alphabet_Title_for_Excerpts
		$this->_addRecord('NOWRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('WorkTitle', [
			"MixedCaseSinceRevision" => 3,
			"Name"			=> "Work Title",
			"Start"			=> 20,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The title of the entire work from which this excerpt has been derived.",
		]);
		$this->_addField('ISWC', [
			"Name"			=> "ISWC",
			"Start"			=> 80,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The International Standard Work Code assigned to the work from which this excerpt has been derived.",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 91,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The code defining the language in which the entire was originally written. These values reside in the Language Code Table.",
			"LookupTable"	=> "Language",
		]);
		$this->_addField('Writer1LastName', [
			"Name"			=> "Writer 1 Last Name",
			"Start"			=> 93,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of the original writer/composer of the work from which this excerpt has been taken. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addField('Writer1FirstName', [
			"Name"			=> "Writer 1 First Name",
			"Start"			=> 138,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "A description of the source from which the work was obtained.",
		]);
		$this->_addField('Source', [
			"Name"			=> "Source",
			"Start"			=> 168,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # assigned to the first writer of the entire work.",
		]);
		$this->_addField('Writer1IPINameNumber', [
			"Name"			=> "Writer 1 IPI Name #",
			"Start"			=> 228,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # assigned to this writer",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);
		$this->_addField('Writer1IPIBaseNumber', [
			"Name"			=> "Writer 1 IPI Base Number",
			"Start"			=> 239,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addField('Writer2LastName', [
			"Name"			=> "Writer 2 Last Name",
			"Start"			=> 252,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of the second writer of this component. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addField('Writer2FirstName', [
			"Name"			=> "Writer 2 First Name",
			"Start"			=> 297,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the second writer of this component.",
		]);
		$this->_addField('Writer2IPINameNumber', [
			"Name"			=> "Writer 2 IPI Name #",
			"Start"			=> 327,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # assigned to the second writer of the entire work.",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);
		$this->_addField('Writer2IPIBaseNumber', [
			"Name"			=> "Writer 2 IPI Base Number",
			"Start"			=> 338,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addField('SubmitterWorkNumber', [
			"Name"			=> "Submitter Work #",
			"Start"			=> 351,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number assigned to the work by the party submitting the file. This number must be unique for the submitter.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function createNETRecord()
	{
		$NET = $this->TransactionGroup->createDetailRecord('NET', $this);
		//$NET->setTransactionSequenceNumber($this->countNETRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NETRecord'] = $NET;
		return $NET;
	}


	public function countNOWRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['NOWRecords']);
	}
	public function createNOWRecord()
	{
		$NOW = $this->TransactionGroup->createDetailRecord('NOW', $this);
		$NOW->setTransactionSequenceNumber($this->countNOWRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NOWRecords'][] = $NOW;
		return $NOW;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setWorkTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WorkTitle']->setValue($value);
		return $this;
	}
	public function setISWC($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ISWC']->setValue(IswcFormatter::formatIswc($value));
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}
	public function setWriter1LastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1LastName']->setValue($value);
		return $this;
	}
	public function setWriter1FirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1FirstName']->setValue($value);
		return $this;
	}
	public function setSource($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Source']->setValue($value);
		return $this;
	}
	public function setWriter1IPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPINameNumber']->setValue($value);
		return $this;
	}
	public function setWriter1IPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setWriter2LastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer2LastName']->setValue($value);
		return $this;
	}
	public function setWriter2FirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer2FirstName']->setValue($value);
		return $this;
	}
	public function setWriter2IPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPINameNumber']->setValue($value);
		return $this;
	}
	public function setWriter2IPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setSubmitterWorkNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterWorkNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getWorkTitle($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WorkTitle']->getRawValue($value);
	}
	public function getISWC($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ISWC']->getRawValue($value);
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue($value);
	}
	public function getWriter1LastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1LastName']->getRawValue($value);
	}
	public function getWriter1FirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1FirstName']->getRawValue($value);
	}
	public function getSource($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Source']->getRawValue($value);
	}
	public function getWriter1IPINameNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPINameNumber']->getRawValue($value);
	}
	public function getWriter1IPIBaseNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPIBaseNumber']->getRawValue($value);
	}
	public function getWriter2LastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2LastName']->getRawValue($value);
	}
	public function getWriter2FirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2FirstName']->getRawValue($value);
	}
	public function getWriter2IPINameNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPINameNumber']->getRawValue($value);
	}
	public function getWriter2IPIBaseNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPIBaseNumber']->getRawValue($value);
	}
	public function getSubmitterWorkNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterWorkNumber']->getRawValue($value);
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.17 EWT)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->tr()
				->describe('Only one EWT record is allowed per transaction.')
				->when(fn(EWT $r) => $r->getTransactionGroup() !== null)
				->check(fn(EWT $r) => count($r->getTransactionGroup()->getDetailRecordsOfType('EWT')) === 1),

			Edit::field(1, 'WorkTitle')->rr()
				->describe('Entire Work Title must be entered.')
				->mustBeEntered(),

			Edit::field(2, 'ISWC')->fr()->default(null)
				->describe('If entered, the ISWC must be a valid ISWC.')
				->check(fn($r) => $r->field('ISWC')->isEmpty() || Identifiers::isValidIswc((string) $r->field('ISWC')->getRawValue())),

			Edit::field(3, 'LanguageCode')->fr()->default(null)
				->describe('If entered, Language Code must match an entry in the Language Code table.')
				->mustMatchLookup(),

			Edit::field(4, 'Writer1IPINameNumber')->fr()->default(null)
				->describe('If entered, Writer 1 IPI Name # must match an entry for the Writer in the IPI database.')
				->when(fn($r) => !$r->field('Writer1IPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(5, 'Writer2IPINameNumber')->fr()->default(null)
				->describe('If entered, Writer 2 IPI Name # must match an entry for the Writer in the IPI database.')
				->when(fn($r) => !$r->field('Writer2IPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(6, 'Writer1IPIBaseNumber')->fr()->default(null)
				->describe('If entered, Writer 1 IPI Base Number must match an entry in the IPI database.')
				->when(fn($r) => !$r->field('Writer1IPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(7, 'Writer2IPIBaseNumber')->fr()->default(null)
				->describe('If entered, Writer 2 IPI Base Number must match an entry in the IPI database.')
				->when(fn($r) => !$r->field('Writer2IPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(8, 'SubmitterWorkNumber')->fr()->default(null)
				->describe('If entered, the Submitter Work Number must uniquely identify the work.')
				->when(fn($r) => !$r->field('SubmitterWorkNumber')->isEmpty())
				->external("the submitter work database"),

			Edit::field(9, 'WorkTitle')->rr()->untilRevision(2)
				->describe('Entire Work Title must contain only valid ASCII characters from within the Titles section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidTitle(trim($r->field('WorkTitle')->getFormattedValue()))),

			Edit::field(10, 'Writer1LastName')->fr()
				->describe('If entered, Writer 1 Last Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer1LastName')->getFormattedValue()))),

			Edit::field(11, 'Writer1FirstName')->fr()
				->describe('If entered, Writer 1 First Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer1FirstName')->getFormattedValue()))),

			Edit::field(12, 'Writer2LastName')->fr()
				->describe('If entered, Writer 2 Last Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer2LastName')->getFormattedValue()))),

			Edit::field(13, 'Writer2FirstName')->fr()
				->describe('If entered, Writer 2 First Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer2FirstName')->getFormattedValue()))),

		];
	}
}
