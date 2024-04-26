<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class TER extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	public function __construct(\Cwrphp\Model\TransactionGroup $TransactionGroup)
	{
		parent::__construct('TER');

		$this->TransactionGroup = $TransactionGroup;
		

		// Create DataElements
		$this->addPrefixData();


		$this->_addContentDataElement('InclusionExclusionIndicator', [
			"Name"			=> "Inclusion/Exclusion Indicator",
			"Start"			=> 20,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "This is a marker which shows whether the territory specified in this record is part of the territorial scope of the agreement or not. Possible entries are I (= territory included) and E (= territory excluded). TIS Numeric",
			//"DefaultValue"	=> "",
			"LookupTable"	=> "InclusionExclusionIndicator",
		]);

		$this->_addContentDataElement('TISNumericCode', [
			"Name"			=> "TIS Numeric Code",
			"Start"			=> 21,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Numeric identifier of a territory according to the new CISAC Territory Standard.",
			//"DefaultValue"	=> "NWR",
			"LookupTable"	=> "Tis",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setInclusionExclusionIndicator($value = null)
	{
		$this->_data['Content']['InclusionExclusionIndicator']->setValue($value);
		return $this;
	}

	public function setTISNumericCode($value = null)
	{
		$this->_data['Content']['TISNumericCode']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getInclusionExclusionIndicator() {
		return $this->_data['Content']['InclusionExclusionIndicator']->getRawValue();
	}

	public function getTISNumericCode() {
		return $this->_data['Content']['TISNumericCode']->getRawValue();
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