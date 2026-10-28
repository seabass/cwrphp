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
use Cwrphp\Trait\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class NOW extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $SOURCE_RECORD;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
			\Cwrphp\Model\CWR21\Record\DetailRecord\EWT|
			\Cwrphp\Model\CWR21\Record\DetailRecord\VER|
			\Cwrphp\Model\CWR21\Record\DetailRecord\COM|
			\Cwrphp\Model\CWR21\Record\DetailRecord\NET|
			\Cwrphp\Model\CWR21\Record\DetailRecord\NCT|
			\Cwrphp\Model\CWR21\Record\DetailRecord\NVT
			&$SOURCE_RECORD
		//mixed $SOURCE_RECORD, // EWT, VER, COM, NET, NCT, NVT
	) {
		parent::__construct('NOW');

		$this->TransactionGroup = $TransactionGroup;
		$this->SOURCE_RECORD = $SOURCE_RECORD;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('WriterLastName', [
			"Name"			=> "Writer Last Name",
			"Start"			=> 20,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The last or single name of this writer.",
		]);
		$this->_addField('WriterFirstName', [
			"Name"			=> "Writer First Name",
			"Start"			=> 180,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer.",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 340,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);
		$this->_addField('WriterPosition', [
			"Name"			=> "Writer Position",
			"Start"			=> 342,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The position of the writer in the corresponding EWT, VER, or COM record",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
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
	public function setWriterPosition($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterPosition']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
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
	public function getWriterPosition($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterPosition']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.28 NOW)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('This record must follow an EWT, VER, COM, NET, NCT, NVT that refers to a work written by the writer named here.')
				->check(function (NOW $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['EWT', 'VER', 'COM', 'NET', 'NCT', 'NVT', 'NOW'], true);
				}),

			Edit::field(1, 'WriterLastName')->rr()
				->describe('Writer Name must be entered.')
				->mustBeEntered(),

			Edit::field(2, 'LanguageCode')->fr()->default(null)
				->describe('Language code, if entered, must be a valid code from the Language Code Table.')
				->mustMatchLookup(),

			Edit::field(3, 'WriterPosition')->fr()->default('1')
				->describe('Writer Position, if entered, must be either "1" or "2".')
				->mustBeIn(['1', '2']),
		];
	}
}
