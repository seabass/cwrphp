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
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class NVT extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $VER;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\DetailRecord\VER &$VER
	) {
		parent::__construct('NVT');

		$this->TransactionGroup = $TransactionGroup;
		$this->VER = $VER;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('Title', [
			"Name"			=> "Title",
			"Start"			=> 20,
			"Size"			=> 640,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The title in non-Roman alphabet.",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 660,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the title – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setTitle($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Title']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Title']->getRawValue();
	}
	public function getLanguageCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}



	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.27 NVT)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('If Record Type is NVT, this record must contain the title for the work described in the immediately preceding VER.')
				->check(function (NVT $r) {
					$previous = $r->getPreviousRecord();
					return $previous && $previous->getRecordType() === 'VER';
				}),

			Edit::field(1, 'Title')->rr()
				->describe('Title must be entered.')
				->mustBeEntered(),

			Edit::field(2, 'LanguageCode')->rr()
				->describe('If Language Code is entered, it must match an entry in the Language Code Table.')
				->mustMatchLookup(),
		];
	}
}
