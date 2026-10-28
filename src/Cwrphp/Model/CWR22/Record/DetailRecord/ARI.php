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
use Cwrphp\Trait\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\LookupProcessor;

final class ARI extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('ARI');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create DataElements
		$this->addPrefixData();


		$this->_addField('SocietyNumber', [
			"Name"			=> "Society #",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number assigned to the Society to which the Note is addressed. These values reside Society Code Table. If the note is addressed to all societies that use the ARI record, use “000”.",
			"LookupTable"	=> "SocietyCode",
			"DefaultValue"	=> 0,
		]);
		$this->_addField('WorkNumber', [
			"Name"			=> "Work #",
			"Start"			=> 23,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The Society work # that relates to this registration. It may have been found on an unidentified list, or a website etc.",
		]);

		$this->_addField('TypeOfRight', [
			"Name"			=> "Type of Right",
			"Start"			=> 37,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates that this information relates to performing rights, mechanical rights, sync. rights or all rights (ALL)",
			"LookupTable"	=> "RightType",
		]);
		$this->_addField('SubjectCode', [
			"Name"			=> "Subject Code",
			"Start"			=> 40,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Subject of the ARI.",
			"LookupTable"	=> "SubjectCode",
		]);

		$this->_addField('Note', [
			"Name"			=> "Note",
			"Start"			=> 42,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Free text field pertaining to the type of right and subject specified above.",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSocietyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SocietyNumber']->setValue($value);
		return $this;
	}
	public function setWorkNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WorkNumber']->setValue($value);
		return $this;
	}
	public function setTypeOfRight($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TypeOfRight']->setValue($value);
		return $this;
	}
	public function setSubjectCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubjectCode']->setValue($value);
		return $this;
	}
	public function setNote($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Note']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSocietyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SocietyNumber']->getRawValue();
		;
	}
	public function getWorkNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WorkNumber']->getRawValue();
		;
	}
	public function getTypeOfRight($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TypeOfRight']->getRawValue();
		;
	}
	public function getSubjectCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubjectCode']->getRawValue();
		;
	}
	public function getNote($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Note']->getRawValue();
		;
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.28 ARI)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('Either Work # or Note must be entered.')
				->check(fn(ARI $r) => !$r->field('WorkNumber')->isEmpty() || !$r->field('Note')->isEmpty()),

			Edit::field(1, 'SocietyNumber')->rr()
				->describe('Society # must be entered and must match an entry in the Society Code table or "000".')
				->mustBeEntered()
				->check(fn(ARI $r) => $r->field('SocietyNumber')->getRawValue() === 0 || $r->field('SocietyNumber')->lookupMatches() === true),

			Edit::field(2, 'TypeOfRight')->rr()
				->describe('Type of right must be entered and must be a valid right or "ALL" for all.')
				->mustBeEntered()
				->check(fn(ARI $r) => $r->field('TypeOfRight')->getRawValue() === 'ALL' || $r->field('TypeOfRight')->lookupMatches() === true),

			Edit::field(3, 'SubjectCode')->rr()
				->describe('Subject Code must be entered if Note is not blank, and must match an entry in the Subject Code table.')
				->when(fn(ARI $r) => !$r->field('Note')->isEmpty())
				->mustBeEntered()->mustMatchLookup(),
		];
	}
}
