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
use Cwrphp\LookupProcessor;

final class NPN extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $SPU;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SPU &$SPU
	) {
		parent::__construct('NPN');

		$this->TransactionGroup = $TransactionGroup;
		$this->SPU = $SPU;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('PublisherSequenceNumber', [
			"Name"			=> "Publisher Sequence #",
			"Start"			=> 20,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to the original publishers on this work.",
		]);

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 22,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher.",
			"DynamicValue"	=> fn() => $this->SPU->getInterestedPartyNumber(),
		]);

		$this->_addField('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 31,
			"Size"			=> 480,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of this publishing company in non-roman alphabet.",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 511,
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
	public function setPublisherSequenceNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherSequenceNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherName']->setValue($value);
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

	public function getPublisherSequenceNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherSequenceNumber']->getRawValue();
	}
	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getPublisherName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherName']->getRawValue();
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.6 NPN)
	 * ==============================================
	 */

	/**
	 * The SPU/OPU this name belongs to: the record immediately preceding it.
	 */
	private function publisher(): ?SPU_or_OPU
	{
		$previous = $this->getPreviousRecord();
		return $previous instanceof SPU_or_OPU ? $previous : null;
	}

	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('This record must immediately follow an SPU that refers to the publisher named here.')
				->check(fn(NPN $r) => $r->publisher() !== null),

			Edit::field(1, 'PublisherSequenceNumber')->rr()
				->describe('Publisher Sequence # must be entered and must match the Publisher Sequence # of the corresponding SPU record.')
				->mustBeEntered()
				->when(fn(NPN $r) => $r->publisher() !== null)
				->mustEqual(fn(NPN $r) => $r->publisher()->getPublisherSequenceNumber()),

			Edit::field(2, 'InterestedPartyNumber')->rr()
				->describe('Interested Party # must be entered and must match the Interested Party # of the corresponding SPU record.')
				->mustBeEntered()
				->when(fn(NPN $r) => $r->publisher() !== null)
				->mustEqual(fn(NPN $r) => $r->publisher()->getInterestedPartyNumber()),

			Edit::field(3, 'PublisherName')->rr()
				->describe('Publisher Name must be entered.')
				->mustBeEntered(),

			Edit::field(4, 'LanguageCode')->fr()->default(null)
				->describe('Language code, if entered, must be a valid code from the Language Code Table.')
				->mustMatchLookup(),
		];
	}
}
