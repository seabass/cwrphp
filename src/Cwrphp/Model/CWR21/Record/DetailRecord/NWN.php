<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR21\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\LookupProcessor;

final class NWN extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $SWR;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\DetailRecord\SWR &$SWR
	) {
		parent::__construct('NWN');

		$this->TransactionGroup = $TransactionGroup;
		$this->SWR = $SWR;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher.",
			"DynamicValue"	=> fn() => $this->SWR->getInterestedPartyNumber(),
		]);

		$this->_addField('WriterLastName', [
			"Name"			=> "Writer Last Name",
			"Start"			=> 29,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The last name of this writer. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name. This field is required for record type SWR and optional for record type OWR.",
		]);
		$this->_addField('WriterFirstName', [
			"Name"			=> "Writer First Name",
			"Start"			=> 189,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer.",
		]);

		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 349,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setWriterLastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterLastName']->setValue($value);
		return $this;
	}
	public function setWriterFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterFirstName']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getWriterLastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterLastName']->getRawValue();
	}
	public function getWriterFirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterFirstName']->getRawValue();
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.10 NWN)
	 * ==============================================
	 */

	/**
	 * The SWR/OWR this name belongs to: the record immediately preceding it.
	 */
	private function writer(): ?SWR_or_OWR
	{
		$previous = $this->getPreviousRecord();
		return $previous instanceof SWR_or_OWR ? $previous : null;
	}

	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('This record must immediately follow an SWR that refers to the writer named here.')
				->check(fn(NWN $r) => $r->writer() !== null),

			Edit::field(1, 'InterestedPartyNumber')->rr()
				->describe('Interested Party # must be entered and must match the Interested Party # of the corresponding SWR record.')
				->mustBeEntered()
				->when(fn(NWN $r) => $r->writer() !== null)
				->mustEqual(fn(NWN $r) => $r->writer()->getInterestedPartyNumber()),

			Edit::field(2, 'WriterLastName')->rr()
				->describe('Writer Name must be entered.')
				->mustBeEntered(),

			Edit::field(3, 'LanguageCode')->fr()->default(null)
				->describe('Language code, if entered, must be a valid code from the Language Code Table.')
				->mustMatchLookup(),
		];
	}
}
