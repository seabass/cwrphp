<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Cwrphp\Validation\Edit;

/**
 * NPR: Performance Data in non-roman alphabet (CWR 2.2 Rev2, 5.20)
 *
 * Contains either the non-roman alphabet name of a person or group performing this work,
 * or the language/dialect of the performance.
 */
final class NPR extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('NPR');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		// Create DataElements
		$this->addPrefixData();

		$this->_addField('PerformingArtistName', [
			"Name"			=> "Performing Artist Name",
			"Start"			=> 20,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name of a person or full name of a group that has performed the work on a recording or in public. Note that if the performer is known by a single name, it should be entered in this field.",
		]);
		$this->_addField('PerformingArtistFirstName', [
			"Name"			=> "Performing Artist First Name",
			"Start"			=> 180,
			"Size"			=> 160,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of a person that has performed the work on a recording or in public.",
		]);
		$this->_addField('PerformingArtistIPINameNumber', [
			"Name"			=> "Performing Artist IPI Name #",
			"Start"			=> 340,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # corresponding to this performing artist. Values reside in the IPI database.",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);
		$this->_addField('PerformingArtistIPIBaseNumber', [
			"Name"			=> "Performing Artist IPI Base Number",
			"Start"			=> 351,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this performing artist.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 364,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		// 2.1
		$this->_addField('PerformanceLanguage', [
			"Name"			=> "Performance Language",
			"Start"			=> 366,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The language used in the performance – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);
		$this->_addField('PerformanceDialect', [
			"Name"			=> "Performance Dialect",
			"Start"			=> 368,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The dialect used in the performance – must be a valid code from ISO 639-2(T) e.g. if the performance is in Mandarin, YUE Cantonese, MIN NAN or HAKKA, then use: CHN, YUH, CFR or HAK.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPerformingArtistName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistName']->setValue($value);
		return $this;
	}
	public function setPerformingArtistFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistFirstName']->setValue($value);
		return $this;
	}
	public function setPerformingArtistIPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPINameNumber']->setValue($value);
		return $this;
	}
	public function setPerformingArtistIPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}
	public function setPerformanceLanguage($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformanceLanguage']->setValue($value);
		return $this;
	}
	public function setPerformanceDialect($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformanceDialect']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPerformingArtistName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistName']->getRawValue();
	}
	public function getPerformingArtistFirstName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistFirstName']->getRawValue();
	}
	public function getPerformingArtistIPINameNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPINameNumber']->getRawValue();
	}
	public function getPerformingArtistIPIBaseNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPIBaseNumber']->getRawValue();
	}
	public function getLanguageCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}
	public function getPerformanceLanguage()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformanceLanguage']->getRawValue();
	}
	public function getPerformanceDialect()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformanceDialect']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.20 NPR)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::field(2, 'PerformingArtistIPINameNumber')->fr()->default(null)
				->describe('If Performing Artist IPI Name # is entered, it must match an entry on the IPI database.')
				->when(fn(NPR $r) => !$r->field('PerformingArtistIPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(3, 'PerformingArtistIPIBaseNumber')->fr()->default(null)
				->describe('If Performing Artist IPI Base Number is entered, it must match an entry in the IPI database.')
				->when(fn(NPR $r) => !$r->field('PerformingArtistIPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(4, 'LanguageCode')->fr()->default(null)
				->describe('Language code, if entered, must be a valid code from the Language Code Table.')
				->mustMatchLookup(),

			Edit::record(5)->rr()
				->describe('One of Performing Artist Name, Performance Language, or Performance Dialect must be entered.')
				->check(fn(NPR $r) => !$r->field('PerformingArtistName')->isEmpty() || !$r->field('PerformanceLanguage')->isEmpty() || !$r->field('PerformanceDialect')->isEmpty()),

			Edit::field(6, 'PerformanceLanguage')->fr()->default(null)
				->describe('Performance Language, if entered, must be a valid code from the Language Code Table.')
				->mustMatchLookup(),
		];
	}
}
