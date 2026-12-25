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

final class COM extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
	) {
		parent::__construct('COM');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		// Create Records and Structures (in order of export)

		// NCT: Non-Roman Alphabet Title for Components
		$this->_addRecord('NCTRecord', null);

		// NET_Non-Roman_Alphabet_Title_for_Excerpts
		$this->_addRecord('NOWRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('Title', [
			"MixedCaseSinceRevision" => 3,
			"Name"			=> "Title",
			"Start"			=> 20,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The title of the entire work from which this excerpt has been derived.",
		]);
		$this->_addField('ISWCofComponent', [
			"Name"			=> "ISWC of Component",
			"Start"			=> 80,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The International Standard Work Code assigned to the original work from which a portion was taken and included in this composite work.",
		]);
		$this->_addField('SubmitterWorkNumber', [
			"Name"			=> "Submitter Work #",
			"Start"			=> 91,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The number that the submitting party uses to refer to this composite component.",
		]);
		$this->_addField('Duration', [
			"Name"			=> "Duration",
			"Start"			=> 105,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The duration of this composite component.",
		]);

		$this->_addField('Writer1LastName', [
			"Name"			=> "Writer 1 Last Name",
			"Start"			=> 111,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Last name of the first writer of this component. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addField('Writer1FirstName', [
			"Name"			=> "Writer 1 First Name",
			"Start"			=> 156,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the first writer of this component.",
		]);
		$this->_addField('Writer1IPINameNumber', [
			"Name"			=> "Writer 1 IPI Name #",
			"Start"			=> 186,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name number assigned to the first writer of this component.",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);
		$this->_addField('Writer2LastName', [
			"Name"			=> "Writer 2 Last Name",
			"Start"			=> 197,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of the second writer of this component. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addField('Writer2FirstName', [
			"Name"			=> "Writer 2 First Name",
			"Start"			=> 242,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the second writer of this component.",
		]);
		$this->_addField('Writer2IPINameNumber', [
			"Name"			=> "Writer 2 IPI Name #",
			"Start"			=> 272,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name number assigned to the second writer of this component.",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);
		$this->_addField('Writer1IPIBaseNumber', [
			"Name"			=> "Writer 1 IPI Base Number",
			"Start"			=> 283,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addField('Writer2IPIBaseNumber', [
			"Name"			=> "Writer 2 IPI Base Number",
			"Start"			=> 296,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function createNCTRecord()
	{
		$NCT = $this->TransactionGroup->createDetailRecord('NCT', $this);
		//$NCT->setTransactionSequenceNumber($this->countNCTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NCTRecord'] = $NCT;
		return $NCT;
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
	public function setTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Title']->setValue($value);
		return $this;
	}
	public function setISWCofComponent($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ISWCofComponent']->setValue(IswcFormatter::formatIswc($value));
		return $this;
	}
	public function setSubmitterWorkNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterWorkNumber']->setValue($value);
		return $this;
	}
	public function setDuration($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Duration']->setValue($value);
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
	public function setWriter1IPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPINameNumber']->setValue($value);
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
	public function setWriter1IPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setWriter2IPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPIBaseNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getTitle($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Title']->getRawValue();
	}
	public function getISWCofComponent($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ISWCofComponent']->getRawValue();
	}
	public function getSubmitterWorkNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterWorkNumber']->getRawValue();
	}
	public function getDuration($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Duration']->getRawValue();
	}
	public function getWriter1LastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1LastName']->getRawValue();
	}
	public function getWriter1FirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1FirstName']->getRawValue();
	}
	public function getWriter1IPINameNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPINameNumber']->getRawValue();
	}
	public function getWriter2LastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2LastName']->getRawValue();
	}
	public function getWriter2FirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2FirstName']->getRawValue();
	}
	public function getWriter2IPINameNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPINameNumber']->getRawValue();
	}
	public function getWriter1IPIBaseNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPIBaseNumber']->getRawValue();
	}
	public function getWriter2IPIBaseNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Writer2IPIBaseNumber']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.25 COM)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('COM records can only be entered for works where the Composite Type is entered.')
				->when(fn(COM $r) => $r->getTransactionHeader() !== null && $r->getTransactionHeader()->hasField('CompositeType'))
				->check(fn(COM $r) => !$r->getTransactionHeader()->field('CompositeType')->isEmpty()),

			Edit::field(1, 'Title')->rr()
				->describe('Title must be entered.')
				->mustBeEntered(),

			Edit::field(2, 'ISWCofComponent')->fr()->default(null)
				->describe('If entered, the ISWC of Component must be a valid ISWC.')
				->check(fn(COM $r) => $r->field('ISWCofComponent')->isEmpty() || Identifiers::isValidIswc((string) $r->field('ISWCofComponent')->getRawValue())),

			Edit::field(3, 'Duration')->fr()->default(null)
				->describe('If entered, Duration must consist of a valid combination of hours, minutes, and seconds.')
				->mustBeValidTime(),

			Edit::field(4, 'Writer1LastName')->rr()
				->describe('Writer 1 Last Name must be entered.')
				->mustBeEntered(),

			Edit::field(5, 'Writer1IPINameNumber')->fr()->default(null)
				->describe('If entered, Writer 1 IPI Name # must match an entry for the Writer in the IPI database.')
				->when(fn($r) => !$r->field('Writer1IPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(6, 'Writer2IPINameNumber')->fr()->default(null)
				->describe('If entered, Writer 2 IPI Name # must match an entry for the Writer in the IPI database.')
				->when(fn($r) => !$r->field('Writer2IPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(7, 'Writer2LastName')->fr()->default(null)
				->describe('Writer 2 Last Name is required if Writer 2 First Name is entered.')
				->when(fn(COM $r) => !$r->field('Writer2FirstName')->isEmpty())
				->mustBeEntered(),

			Edit::field(8, 'Writer1IPIBaseNumber')->fr()->default(null)
				->describe('If entered, Writer 1 IPI base Number must match an entry in the IPI database.')
				->when(fn($r) => !$r->field('Writer1IPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(9, 'Writer2IPIBaseNumber')->fr()->default(null)
				->describe('If entered, Writer 2 IPI base Number must match an entry in the IPI database.')
				->when(fn($r) => !$r->field('Writer2IPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(10, 'SubmitterWorkNumber')->fr()->default(null)
				->describe('If entered, the Submitter Work Number must uniquely identify the work.')
				->when(fn($r) => !$r->field('SubmitterWorkNumber')->isEmpty())
				->external("the submitter work database"),

			Edit::field(11, 'Title')->rr()->untilRevision(2)
				->describe('Title must contain only valid ASCII characters from within the Titles section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidTitle(trim($r->field('Title')->getFormattedValue()))),

			Edit::field(12, 'Writer1LastName')->fr()
				->describe('If entered, Writer 1 Last Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer1LastName')->getFormattedValue()))),

			Edit::field(13, 'Writer1FirstName')->fr()
				->describe('If entered, Writer 1 First Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer1FirstName')->getFormattedValue()))),

			Edit::field(14, 'Writer2LastName')->fr()
				->describe('If entered, Writer 2 Last Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer2LastName')->getFormattedValue()))),

			Edit::field(15, 'Writer2FirstName')->fr()
				->describe('If entered, Writer 2 First Name must contain only valid ASCII characters from within the Names section of the allowed CIS character set.')
				->check(fn($r) => CharacterSets::isValidName(trim($r->field('Writer2FirstName')->getFormattedValue()))),

		];
	}
}
