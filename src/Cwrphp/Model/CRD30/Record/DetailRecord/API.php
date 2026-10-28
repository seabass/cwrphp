<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\SDN;

/**
 * API: Audio-Visual Program Information Detail Record (CRD 3.0 Rev5, 4.8). Belongs to an SDN transaction.
 */
final class API extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SDN $Header)
	{
		parent::__construct('API', $TransactionGroup, $Header);

		$this->_addField('SocietyAVWorkIdentifier', [
			"Name"			=> "Society AV work identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the audiovisual work by the remitting society.",
		]);
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 35,
			"Size"			=> 16,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Filler (previously ISAN, but insufficient in size).",
		]);
		$this->_addField('AVIndexNumber', [
			"Name"			=> "AV Index Number",
			"Start"			=> 51,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International identifier of the AV work; this is a valid code in the CIS AV index.",
		]);
		$this->_addField('Type', [
			"Name"			=> "Type",
			"Start"			=> 66,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Type of audiovisual work; a value defined in the \"AV Type\" table of ISAVI-0059R4.",
		]);
		$this->_addField('AVWorkCategory', [
			"Name"			=> "AV Work Category",
			"Start"			=> 69,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code indicating the generic type of program category: \"S\" for an audiovisual work that is an episodic part of a series, or \"F\" for a film or any other single work.",
		]);
		$this->_addField('AVWorkTitle', [
			"Name"			=> "AV Work Title",
			"Start"			=> 70,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Original title of the audiovisual work (program) or series as allocated by the creator(s) of the program.",
		]);
		$this->_addField('LocalAVWorkTitle', [
			"Name"			=> "Local AV work title",
			"Start"			=> 130,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Local title of the audiovisual work (program) or series as assigned by the remitting society.",
		]);
		$this->_addField('OriginalEpisodeTitle', [
			"Name"			=> "Original episode title",
			"Start"			=> 190,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name given to this episode (in a series) by the producer.",
		]);
		$this->_addField('LocalEpisodeTitle', [
			"Name"			=> "Local episode title",
			"Start"			=> 250,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name given to this episode (in a series) by the remitting society.",
		]);
		$this->_addField('OriginalEpisodeNumber', [
			"Name"			=> "Original episode number",
			"Start"			=> 310,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Identifier allocated to this episode by the producer.",
		]);
		$this->_addField('LocalEpisodeNumber', [
			"Name"			=> "Local episode number",
			"Start"			=> 330,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Identifier assigned to this episode by the remitting society.",
		]);
		$this->_addField('ProducerName', [
			"Name"			=> "Producer name",
			"Start"			=> 345,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the producer of the audiovisual work (program).",
		]);
		$this->_addField('DirectorName', [
			"Name"			=> "Director name",
			"Start"			=> 390,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the director of the audiovisual work (program).",
		]);
		$this->_addField('ActorName', [
			"Name"			=> "Actor name",
			"Start"			=> 435,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the principal actor(s). If more than one, separate each with a \"/\" slash.",
		]);
		$this->_addField('TotalDuration', [
			"Name"			=> "Total duration",
			"Start"			=> 480,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total duration of the audiovisual work (program), expressed in hours, minutes and seconds. Zero if omitted.",
		]);
		$this->_addField('MusicDuration', [
			"Name"			=> "Music duration",
			"Start"			=> 486,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total duration of music contained in the audiovisual work (program). Zero if omitted.",
		]);
		$this->_addField('ProtectedMusicDuration', [
			"Name"			=> "Protected music duration",
			"Start"			=> 492,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total duration of society-represented music in the audiovisual work (program). Zero if omitted.",
		]);
		$this->_addField('CountryOfOriginTerritoryCode', [
			"Name"			=> "Country of origin territory code",
			"Start"			=> 498,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "TIS code for the country (or country group) in which the audiovisual work (program) was produced.",
			"LookupTable"	=> "CRD30\\Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('CountryOfOriginTerritoryCodeValidFromDate', [
			"Name"			=> "Country of origin territory code valid from date",
			"Start"			=> 502,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Valid from date of country of origin territory code.",
		]);
		$this->_addField('CountryOfOriginTerritoryAbbreviatedName', [
			"Name"			=> "Country of origin territory abbreviated name",
			"Start"			=> 510,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "TIS abbreviated name of the country of origin territory code.",
		]);
		$this->_addField('CountryOfOriginTerritoryAbbreviatedNameValidFromDate', [
			"Name"			=> "Country of origin territory abbreviated name valid from date",
			"Start"			=> 530,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Valid from date of the country of origin territory abbreviated name.",
		]);
		$this->_addField('YearOfProduction', [
			"Name"			=> "Year of production",
			"Start"			=> 538,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The year in which the audiovisual work (program) was produced.",
		]);
		$this->_addField('ISANIdentifier', [
			"Name"			=> "ISAN identifier",
			"Start"			=> 542,
			"Size"			=> 26,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Audiovisual Number.",
		]);

		return $this;
	}

	public function getSDN(): SDN
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSocietyAVWorkIdentifier($value = null)
	{
		$this->field('SocietyAVWorkIdentifier')->setValue($value);
		return $this;
	}
	public function setFiller($value = null)
	{
		$this->field('Filler')->setValue($value);
		return $this;
	}
	public function setAVIndexNumber($value = null)
	{
		$this->field('AVIndexNumber')->setValue($value);
		return $this;
	}
	public function setType($value = null)
	{
		$this->field('Type')->setValue($value);
		return $this;
	}
	public function setAVWorkCategory($value = null)
	{
		$this->field('AVWorkCategory')->setValue($value);
		return $this;
	}
	public function setAVWorkTitle($value = null)
	{
		$this->field('AVWorkTitle')->setValue($value);
		return $this;
	}
	public function setLocalAVWorkTitle($value = null)
	{
		$this->field('LocalAVWorkTitle')->setValue($value);
		return $this;
	}
	public function setOriginalEpisodeTitle($value = null)
	{
		$this->field('OriginalEpisodeTitle')->setValue($value);
		return $this;
	}
	public function setLocalEpisodeTitle($value = null)
	{
		$this->field('LocalEpisodeTitle')->setValue($value);
		return $this;
	}
	public function setOriginalEpisodeNumber($value = null)
	{
		$this->field('OriginalEpisodeNumber')->setValue($value);
		return $this;
	}
	public function setLocalEpisodeNumber($value = null)
	{
		$this->field('LocalEpisodeNumber')->setValue($value);
		return $this;
	}
	public function setProducerName($value = null)
	{
		$this->field('ProducerName')->setValue($value);
		return $this;
	}
	public function setDirectorName($value = null)
	{
		$this->field('DirectorName')->setValue($value);
		return $this;
	}
	public function setActorName($value = null)
	{
		$this->field('ActorName')->setValue($value);
		return $this;
	}
	public function setTotalDuration($value = null)
	{
		$this->field('TotalDuration')->setValue($value);
		return $this;
	}
	public function setMusicDuration($value = null)
	{
		$this->field('MusicDuration')->setValue($value);
		return $this;
	}
	public function setProtectedMusicDuration($value = null)
	{
		$this->field('ProtectedMusicDuration')->setValue($value);
		return $this;
	}
	public function setCountryOfOriginTerritoryCode($value = null)
	{
		$this->field('CountryOfOriginTerritoryCode')->setValue($value);
		return $this;
	}
	public function setCountryOfOriginTerritoryCodeValidFromDate($value = null)
	{
		$this->field('CountryOfOriginTerritoryCodeValidFromDate')->setValue($value);
		return $this;
	}
	public function setCountryOfOriginTerritoryAbbreviatedName($value = null)
	{
		$this->field('CountryOfOriginTerritoryAbbreviatedName')->setValue($value);
		return $this;
	}
	public function setCountryOfOriginTerritoryAbbreviatedNameValidFromDate($value = null)
	{
		$this->field('CountryOfOriginTerritoryAbbreviatedNameValidFromDate')->setValue($value);
		return $this;
	}
	public function setYearOfProduction($value = null)
	{
		$this->field('YearOfProduction')->setValue($value);
		return $this;
	}
	public function setISANIdentifier($value = null)
	{
		$this->field('ISANIdentifier')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSocietyAVWorkIdentifier()
	{
		return $this->field('SocietyAVWorkIdentifier')->getRawValue();
	}
	public function getFiller()
	{
		return $this->field('Filler')->getRawValue();
	}
	public function getAVIndexNumber()
	{
		return $this->field('AVIndexNumber')->getRawValue();
	}
	public function getType()
	{
		return $this->field('Type')->getRawValue();
	}
	public function getAVWorkCategory()
	{
		return $this->field('AVWorkCategory')->getRawValue();
	}
	public function getAVWorkTitle()
	{
		return $this->field('AVWorkTitle')->getRawValue();
	}
	public function getLocalAVWorkTitle()
	{
		return $this->field('LocalAVWorkTitle')->getRawValue();
	}
	public function getOriginalEpisodeTitle()
	{
		return $this->field('OriginalEpisodeTitle')->getRawValue();
	}
	public function getLocalEpisodeTitle()
	{
		return $this->field('LocalEpisodeTitle')->getRawValue();
	}
	public function getOriginalEpisodeNumber()
	{
		return $this->field('OriginalEpisodeNumber')->getRawValue();
	}
	public function getLocalEpisodeNumber()
	{
		return $this->field('LocalEpisodeNumber')->getRawValue();
	}
	public function getProducerName()
	{
		return $this->field('ProducerName')->getRawValue();
	}
	public function getDirectorName()
	{
		return $this->field('DirectorName')->getRawValue();
	}
	public function getActorName()
	{
		return $this->field('ActorName')->getRawValue();
	}
	public function getTotalDuration()
	{
		return $this->field('TotalDuration')->getRawValue();
	}
	public function getMusicDuration()
	{
		return $this->field('MusicDuration')->getRawValue();
	}
	public function getProtectedMusicDuration()
	{
		return $this->field('ProtectedMusicDuration')->getRawValue();
	}
	public function getCountryOfOriginTerritoryCode()
	{
		return $this->field('CountryOfOriginTerritoryCode')->getRawValue();
	}
	public function getCountryOfOriginTerritoryCodeValidFromDate()
	{
		return $this->field('CountryOfOriginTerritoryCodeValidFromDate')->getRawValue();
	}
	public function getCountryOfOriginTerritoryAbbreviatedName()
	{
		return $this->field('CountryOfOriginTerritoryAbbreviatedName')->getRawValue();
	}
	public function getCountryOfOriginTerritoryAbbreviatedNameValidFromDate()
	{
		return $this->field('CountryOfOriginTerritoryAbbreviatedNameValidFromDate')->getRawValue();
	}
	public function getYearOfProduction()
	{
		return $this->field('YearOfProduction')->getRawValue();
	}
	public function getISANIdentifier()
	{
		return $this->field('ISANIdentifier')->getRawValue();
	}
}
