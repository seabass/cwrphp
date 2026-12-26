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
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class NPA extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $IPA;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\IPA &$IPA
	) {
		parent::__construct('NPA');

		$this->TransactionGroup = $TransactionGroup;
		$this->IPA = $IPA;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this Writer.",
		]);

		$this->_addField('InterestedPartyName', [
			"Name"			=> "Interested Party Name",
			"Start"			=> 29,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The last of a writer or the publisher name.",
			"DynamicValue"	=> fn() => $this->IPA->getInterestedPartyNumber(),
		]);

		$this->_addField('InterestedPartyWriterFirstName', [
			"Name"			=> "Interested Party Writer First Name",
			"Start"			=> 189,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The first name of a writer.",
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
	public function setInterestedPartyName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyName']->setValue($value);
		return $this;
	}
	public function setInterestedPartyWriterFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyWriterFirstName']->setValue($value);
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

	public function getInterestedPartyNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getInterestedPartyName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyName']->getRawValue();
	}
	public function getInterestedPartyWriterFirstName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyWriterFirstName']->getRawValue();
	}
	public function getLanguageCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.3 NPA)
	 * ==============================================
	 */
	/**
	 * The IPA this name belongs to: the record immediately preceding it.
	 */
	private function interestedParty(): ?IPA
	{
		$previous = $this->getPreviousRecord();
		return $previous instanceof IPA ? $previous : null;
	}

	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('This record must immediately follow an IPA that refers to the interested party named here.')
				->check(fn(NPA $r) => $r->interestedParty() !== null),

			Edit::field(1, 'InterestedPartyNumber')->rr()
				->describe('Interested Party # must be entered and must match the Interested Party # of the corresponding IPA record.')
				->mustBeEntered()
				->when(fn(NPA $r) => $r->interestedParty() !== null)
				->mustEqual(fn(NPA $r) => $r->interestedParty()->field('InterestedPartyNumber')->getRawValue()),

			Edit::field(2, 'InterestedPartyName')->rr()
				->describe('Interested Party Name must be entered.')
				->mustBeEntered(),

			Edit::field(3, 'LanguageCode')->fr()->default(null)
				->describe('Language code, if entered, must be a valid code from the Language Code Table.')
				->mustMatchLookup(),
		];
	}
}
