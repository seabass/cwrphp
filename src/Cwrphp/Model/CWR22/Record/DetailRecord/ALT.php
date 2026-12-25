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
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\LookupProcessor;

final class ALT extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
	) {
		parent::__construct('ALT');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('AlternateTitle', [
			"MixedCaseSinceRevision" => 3,
			"Name"			=> "Alternate Title",
			"Start"			=> 20,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "AKA or pseudonym of the work title.",
		]);
		$this->_addField('TitleType', [
			"Name"			=> "Title Type",
			"Start"			=> 80,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of alternate title presented on this record. These values reside in the Title Type Table.",
			"LookupTable"	=> "TitleType",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 82,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The code representing the language that this alternate title has been translated into. These values reside in the Language Code Table. A language Code Must be entered if the Title Type is equal to “OL” or “AL”",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setAlternateTitle($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AlternateTitle']->setValue($value);
		return $this;
	}
	public function setTitleType($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TitleType']->setValue($value);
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
	public function getAlternateTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AlternateTitle']->getRawValue();
	}
	public function getTitleType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TitleType']->getRawValue();
	}
	public function getLanguageCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}



	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.15 ALT)
	 * ==============================================
	 */
	public function edits(): array
	{
		$national = fn(ALT $r) => in_array($r->getTitleType(), ['OL', 'AL'], true);

		return [
			Edit::field(1, 'AlternateTitle')->rr()
				->describe('Alternate Title must be entered.')
				->mustBeEntered(),

			Edit::field(2, 'TitleType')->fr()->default('AT')
				->describe('Title Type must be entered and must match an entry in the Title Type table other than "OT" (Original Title).')
				->mustBeEntered()->mustMatchLookup()->mustNotBeIn(['OT']),

			Edit::field(3, 'LanguageCode')->rr()
				->describe('If Language Code is entered, it must match an entry in the Language Code Table.')
				->mustMatchLookup(),

			Edit::field(4, 'AlternateTitle')->rr()->untilRevision(2)
				->describe('The Alternate Title must contain only valid ASCII characters from within the "Titles" section of the allowed CIS character set unless the Title Type is equal to "OL" or "AL".')
				->when(fn(ALT $r) => !$national($r))
				->check(fn(ALT $r) => CharacterSets::isValidTitle(trim($r->field('AlternateTitle')->getFormattedValue()))),

			Edit::field(6, 'LanguageCode')->rr()
				->describe('If the Title Type is equal to "OL" or "AL", Language Code must be entered.')
				->when($national)->mustBeEntered(),
		];
	}
}
