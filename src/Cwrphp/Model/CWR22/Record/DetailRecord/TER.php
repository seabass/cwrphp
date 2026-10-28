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
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class TER extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	
	private $AGR_OR_TER_flag;
	private $AGR;
	private $TER;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\AGR|\Cwrphp\Model\CWR22\Record\DetailRecord\TER &$AGR_OR_TER,
	) {
		parent::__construct('TER');

		$this->TransactionGroup = $TransactionGroup;

		// AGR/TER switcher
		if($AGR_OR_TER)
		{
			if($AGR_OR_TER instanceof \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\AGR) {
				$this->AGR_OR_TER_flag = 'AGR';
				$this->AGR = $AGR_OR_TER;
			}
			if($AGR_OR_TER instanceof \Cwrphp\Model\CWR22\Record\DetailRecord\TER) {
				$this->AGR_OR_TER_flag = 'TER';
				$this->TER = $AGR_OR_TER;
			}
		}


		$this->_addRecord('IPARecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());
		$this->_addRecord('TERRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();


		$this->_addField('InclusionExclusionIndicator', [
			"Name"			=> "Inclusion/Exclusion Indicator",
			"Start"			=> 20,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "This is a marker which shows whether the territory specified in this record is part of the territorial scope of the agreement or not. Possible entries are I (= territory included) and E (= territory excluded). TIS Numeric",
			"DefaultValue"	=> "I",
			"LookupTable"	=> "InclusionExclusionIndicator",
		]);

		$this->_addField('TISNumericCode', [
			"Name"			=> "TIS Numeric Code",
			"Start"			=> 21,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Numeric identifier of a territory according to the new CISAC Territory Standard.",
			"DefaultValue"	=> "2136", // World
			"LookupTable"	=> "Tis",
			"LookupNumeric"	=> true,
		]);

		return $this;
	}

	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countIPARecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['IPARecords']);
	}
	public function createIPARecord()
	{
		$IPA = $this->TransactionGroup->createDetailRecord('IPA', $this);
		$IPA->setTransactionSequenceNumber($this->countIPARecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['IPARecords'][] = $IPA;
		return $IPA;
	}


	public function countTERRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['TERRecords']);
	}
	public function createTERRecord()
	{
		$TER = $this->TransactionGroup->createDetailRecord('TER', $this);
		$TER->setTransactionSequenceNumber($this->countTERRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['TERRecords'][] = $TER;
		return $TER;
	}

	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setInclusionExclusionIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InclusionExclusionIndicator']->setValue($value);
		return $this;
	}

	public function setTISNumericCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TISNumericCode']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getInclusionExclusionIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InclusionExclusionIndicator']->getRawValue();
	}

	public function getTISNumericCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TISNumericCode']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{
		/*
		 * 1. The Inclusion/Exclusion Indicator must be “I” or “E”. (TR)
		 */
		$LookupProcessor_InclusionExclusionIndicator = new LookupProcessor('InclusionExclusionIndicator');
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "InclusionExclusionIndicator",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Inclusion/Exclusion Indicator must be entered and must be either “E” for excluded or “I” for included. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_InclusionExclusionIndicator->getDataKeys()),
			),
		]);



		/*
		 * 2. The TIS Numeric Code must match an entry in the TIS. (TR)
		 */
		$LookupProcessor_TISNumericCode = new LookupProcessor('TISNumericCode');
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "TISNumericCode",
			"ErrorLevel"	=> "TR",
			"Description"	=> "TIS Numeric Code must be entered and must match an entry in the TIS database. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_TISNumericCode->getDataKeys()),
			),
		]);



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
