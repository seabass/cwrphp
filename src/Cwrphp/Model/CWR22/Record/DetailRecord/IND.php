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

final class IND extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $INS;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\INS $INS,
	) {
		parent::__construct('IND');

		$this->TransactionGroup = $TransactionGroup;
		$this->INS = $INS;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InstrumentCode', [
			"Name"			=> "Instrument Code",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Describes instrumentation if InstrumentCode instrumentation is used on this work. Note that this field is required if IND records are not entered and if Instrumentation Description is blank. These values reside in the InstrumentCode Instrumentation Table.",
			"LookupTable"	=> "InstrumentCode",
		]);
		$this->_addField('NumberOfPlayers', [
			"Name"			=> "Number of Players",
			"Start"			=> 23,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the number of players for the above instrument",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setInstrumentCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InstrumentCode']->setValue($value);
		return $this;
	}
	public function setNumberOfPlayers($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['NumberOfPlayers']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInstrumentCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InstrumentCode']->getRawValue();
	}
	public function getNumberOfPlayers($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['NumberOfPlayers']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	public function getFieldLevelValidationRules()
	{
		return $this->_data['FieldLevelValidationRules'];
	}

	public function setFieldLevelValidationRules()
	{


		/*
		 * 1. Edit has been removed.
		 */

		/*
		 * 2. Edit has been removed.
		 */

		/*
		 * 3. Edit has been removed.
		 */

		/*
		 * 4. Edit has been removed.
		 */

		/*
		 * 5. Edit has been removed.
		 */

		/*
		 * 6. Edit has been removed.
		 */

		/*
		 * 7. If InstrumentCode Instrumentation Type and/or IND records exist, the Instrumentation Description will be ignored. (FR)
		 */



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
