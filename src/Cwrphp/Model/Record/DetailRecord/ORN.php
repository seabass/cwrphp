<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;

class ORN extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR)
	{
		parent::__construct('ORN');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = ORN (Work Origin)",
			"Value"			=> "ORN",
		]);
		
		$this->_addPrefixDataElement('TransactionSequenceNumber', [
			"Name"			=> "Transaction Sequence #",
			"Start"			=> 4,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If this is the first transaction within a group, the Transaction Sequence # must be equal to 00000000. Otherwise, for transaction headers, the Transaction Sequence # must be equal to the previous transaction header’s Transaction Sequence # incremented by 1. For detail records, the Transaction Sequence # must be equal to the Transaction Sequence # of the previous transaction header.",
			"DynamicValue"	=> function()
			{
				return $this->TransactionGroup->TransactionSequenceNumber;
			},
		]);
		$this->_addPrefixDataElement('RecordSequenceNumber', [
			"Name"			=> "Record Sequence #",
			"Start"			=> 12,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "For transaction headers, always set to 00000000. For detail records, set this field to the Record Sequence # of the previous record written to the file incremented by 1.",
			//"Value"			=> "0",
		]);


		$this->_addContentDataElement('RecordPrefix', [
			"Name"			=> "Record Prefix",
			"Start"			=> 1,
			"Size"			=> 19,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = ORN (Work Origin)",
		]);
		$this->_addContentDataElement('IntendedPurpose', [
			"Name"			=> "Intended Purpose",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of production from which this work originated. These values reside in the Intended Purpose Table.",
			"LookupTable"	=> "IntendedPurpose",
		]);
		$this->_addContentDataElement('ProductionTitle', [
			"Name"			=> "Production Title",
			"Start"			=> 23,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name of the production from which this work originated. This field is required when CWR Work Type on the NWR record equals “FM”.",
		]);
		$this->_addContentDataElement('CDIdentifier', [
			"Name"			=> "CD Identifier",
			"Start"			=> 83,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If Intended Purpose is equal to LIB (Library Work), enter the identifier associated with the CD upon which the work appears.",
		]);
		$this->_addContentDataElement('CutNumber', [
			"Name"			=> "Cut Number",
			"Start"			=> 98,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If Intended Purpose is equal to LIB (Library Work), enter the track number on the CD Identifier where the work appears.",
		]);

		// 2.1
		$this->_addContentDataElement('Library', [
			"Name"			=> "Library",
			"Start"			=> 102,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The library from which this work originated.",
		]);

		$this->_addContentDataElement('BLTVR', [
			"Name"			=> "BLTVR",
			"Start"			=> 162,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "An indication of the primary use of the work within the AV production. The definitive source for cue usage is the cue sheet.",
		]);

		$this->_addContentDataElement('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 163,
			"Size"			=> 25,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Reserved for future use",
		]);

		$this->_addContentDataElement('ProductionNumber', [
			"Name"			=> "Production #",
			"Start"			=> 188,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The number generated by the production company to identify the work.",
		]);

		$this->_addContentDataElement('EpisodeTitle', [
			"Name"			=> "Episode Title",
			"Start"			=> 200,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title of the episode from which this work originated.",
		]);

		$this->_addContentDataElement('EpisodeNumber', [
			"Name"			=> "Episode #",
			"Start"			=> 260,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number assigned to the episode by the producer.",
		]);

		$this->_addContentDataElement('YearofProduction', [
			"Name"			=> "Year of Production",
			"Start"			=> 280,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The year in which the production of the film or episode was completed.",
		]);

		$this->_addContentDataElement('AVISocietyCode', [
			"Name"			=> "AVI Society Code",
			"Start"			=> 284,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Society code of the society whose audio visual work detail entry is referenced in the AV Index. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);
		$this->_addContentDataElement('AudioVisualNumber', [
			"Name"			=> "Audio-Visual Number",
			"Start"			=> 287,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique number used internally by the “owning” society to identify the audio-visual work as referenced in the AV Index.",
		]);

		// 2.2

		//V-ISAN: Unique identifier for audio-visual production in which this work is first used
		$this->_addContentDataElement('ISAN', [
			"Name"			=> "ISAN",
			"Start"			=> 302,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Root Segment",
		]);
		$this->_addContentDataElement('VISANEpisode', [
			"Name"			=> "V-ISAN Episode",
			"Start"			=> 314,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Episode or Part number",
		]);
		$this->_addContentDataElement('VISANCheckDigit1', [
			"Name"			=> "V-ISAN Check Digit 1",
			"Start"			=> 318,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Check Character for the root and episode segment.",
		]);
		$this->_addContentDataElement('VISANVersion', [
			"Name"			=> "V-ISAN Version",
			"Start"			=> 319,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Version Segment",
		]);
		$this->_addContentDataElement('VISANCheckDigit2', [
			"Name"			=> "V-ISAN Check Digit 2",
			"Start"			=> 327,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Check Character for the Version Segment",
		]);


		// EIDR
		$this->_addContentDataElement('EIDR', [
			"Name"			=> "EIDR",
			"Start"			=> 328,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Root Number",
		]);
		$this->_addContentDataElement('EIDRCheckDigit', [
			"Name"			=> "EIDR Check Digit",
			"Start"			=> 348,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Check Character",
		]);



		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setRecordPrefix($value = null)
	{
		$this->_data['Content']['RecordPrefix']->setValue($value);
		return $this;
	}
	public function setIntendedPurpose($value = null)
	{
		$this->_data['Content']['IntendedPurpose']->setValue($value);
		return $this;
	}
	public function setProductionTitle($value = null)
	{
		$this->_data['Content']['ProductionTitle']->setValue($value);
		return $this;
	}
	public function setCDIdentifier($value = null)
	{
		$this->_data['Content']['CDIdentifier']->setValue($value);
		return $this;
	}
	public function setCutNumber($value = null)
	{
		$this->_data['Content']['CutNumber']->setValue($value);
		return $this;
	}
	public function setLibrary($value = null)
	{
		$this->_data['Content']['Library']->setValue($value);
		return $this;
	}
	public function setBLTVR($value = null)
	{
		$this->_data['Content']['BLTVR']->setValue($value);
		return $this;
	}
	public function setProductionNumber($value = null)
	{
		$this->_data['Content']['ProductionNumber']->setValue($value);
		return $this;
	}
	public function setEpisodeTitle($value = null)
	{
		$this->_data['Content']['EpisodeTitle']->setValue($value);
		return $this;
	}
	public function setEpisodeNumber($value = null)
	{
		$this->_data['Content']['EpisodeNumber']->setValue($value);
		return $this;
	}
	public function setYearofProduction($value = null)
	{
		$this->_data['Content']['YearofProduction']->setValue($value);
		return $this;
	}
	public function setAVISocietyCode($value = null)
	{
		$this->_data['Content']['AVISocietyCode']->setValue($value);
		return $this;
	}
	public function setAudioVisualNumber($value = null)
	{
		$this->_data['Content']['AudioVisualNumber']->setValue($value);
		return $this;
	}
	public function setISAN($value = null)
	{
		$this->_data['Content']['ISAN']->setValue($value);
		return $this;
	}
	public function setVISANEpisode($value = null)
	{
		$this->_data['Content']['VISANEpisode']->setValue($value);
		return $this;
	}
	public function setVISANCheckDigit1($value = null)
	{
		$this->_data['Content']['VISANCheckDigit1']->setValue($value);
		return $this;
	}
	public function setVISANVersion($value = null)
	{
		$this->_data['Content']['VISANVersion']->setValue($value);
		return $this;
	}
	public function setVISANCheckDigit2($value = null)
	{
		$this->_data['Content']['VISANCheckDigit2']->setValue($value);
		return $this;
	}
	public function setEIDR($value = null)
	{
		$this->_data['Content']['EIDR']->setValue($value);
		return $this;
	}
	public function setEIDRCheckDigit($value = null)
	{
		$this->_data['Content']['EIDRCheckDigit']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getRecordPrefix($value = null)
	{
		return $this->_data['Content']['RecordPrefix']->getRawValue();
	}
	public function getIntendedPurpose($value = null)
	{
		return $this->_data['Content']['IntendedPurpose']->getRawValue();
	}
	public function getProductionTitle($value = null)
	{
		return $this->_data['Content']['ProductionTitle']->getRawValue();
	}
	public function getCDIdentifier($value = null)
	{
		return $this->_data['Content']['CDIdentifier']->getRawValue();
	}
	public function getCutNumber($value = null)
	{
		return $this->_data['Content']['CutNumber']->getRawValue();
	}
	public function getLibrary($value = null)
	{
		return $this->_data['Content']['Library']->getRawValue();
	}
	public function getBLTVR($value = null)
	{
		return $this->_data['Content']['BLTVR']->getRawValue();
	}
	public function getProductionNumber($value = null)
	{
		return $this->_data['Content']['ProductionNumber']->getRawValue();
	}
	public function getEpisodeTitle($value = null)
	{
		return $this->_data['Content']['EpisodeTitle']->getRawValue();
	}
	public function getEpisodeNumber($value = null)
	{
		return $this->_data['Content']['EpisodeNumber']->getRawValue();
	}
	public function getYearofProduction($value = null)
	{
		return $this->_data['Content']['YearofProduction']->getRawValue();
	}
	public function getAVISocietyCode($value = null)
	{
		return $this->_data['Content']['AVISocietyCode']->getRawValue();
	}
	public function getAudioVisualNumber($value = null)
	{
		return $this->_data['Content']['AudioVisualNumber']->getRawValue();
	}
	public function getISAN($value = null)
	{
		return $this->_data['Content']['ISAN']->getRawValue();
	}
	public function getVISANEpisode($value = null)
	{
		return $this->_data['Content']['VISANEpisode']->getRawValue();
	}
	public function getVISANCheckDigit1($value = null)
	{
		return $this->_data['Content']['VISANCheckDigit1']->getRawValue();
	}
	public function getVISANVersion($value = null)
	{
		return $this->_data['Content']['VISANVersion']->getRawValue();
	}
	public function getVISANCheckDigit2($value = null)
	{
		return $this->_data['Content']['VISANCheckDigit2']->getRawValue();
	}
	public function getEIDR($value = null)
	{
		return $this->_data['Content']['EIDR']->getRawValue();
	}
	public function getEIDRCheckDigit($value = null)
	{
		return $this->_data['Content']['EIDRCheckDigit']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}