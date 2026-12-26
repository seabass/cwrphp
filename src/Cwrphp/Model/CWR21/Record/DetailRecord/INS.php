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
use Cwrphp\LookupProcessor;

final class INS extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;
	private $INDRecords;	// Instrumentation_Information[]

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
	) {
		parent::__construct('INS');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		// Create Records and Structures (in order of export)
		$this->_addRecord('INDRecords', new \Cwrphp\Model\CWR21\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('NumberOfVoices', [
			"Name"			=> "Number of Voices",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the number of independent parts included in this work.",
		]);
		$this->_addField('StandardInstrumentationType', [
			"Name"			=> "Standard Instrumentation Type",
			"Start"			=> 23,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Describes instrumentation if standard instrumentation is used on this work. Note that this field is required if IND records are not entered and if Instrumentation Description is blank. These values reside in the Standard Instrumentation Table.",
			"LookupTable"	=> "StandardInstrumentationType",
		]);
		$this->_addField('InstrumentationDescription', [
			"Name"			=> "Instrumentation Description",
			"Start"			=> 26,
			"Size"			=> 50,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Describes instrumentation if non-standard instrumentation is used on this work. Note that this field is required if IND records are not entered and if Standard Instrumentation Type is blank.",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */


	public function countINDRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['INDRecords']);
	}
	public function createINDRecord()
	{
		$IND = $this->TransactionGroup->createDetailRecord('IND', $this);
		$IND->setTransactionSequenceNumber($this->countINDRecords() + 1);

		$this->INDRecords[] = $IND;
		return $IND;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setNumberOfVoices($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['NumberOfVoices']->setValue($value);
		return $this;
	}
	public function setStandardInstrumentationType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['StandardInstrumentationType']->setValue($value);
		return $this;
	}
	public function setInstrumentationDescription($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InstrumentationDescription']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getNumberOfVoices()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['NumberOfVoices']->getRawValue();
	}
	public function getStandardInstrumentationType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['StandardInstrumentationType']->getRawValue();
	}
	public function getInstrumentationDescription()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InstrumentationDescription']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.21 INS)
	 * ==============================================
	 */
	/**
	 * @return IND[]
	 */
	public function getINDRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['INDRecords']->getArrayCopy();
	}

	public function edits(): array
	{
		return [
			Edit::record(6)->tr()
				->describe('If Musical Work Distribution Category is equal to "SER", then at least one of Standard Instrumentation Type, one or more IND records, or Instrumentation Description is required.')
				->when(function (INS $r) {
					$header = $r->getTransactionHeader();
					return $header && method_exists($header, 'getMusicalWorkDistribution') && $header->getMusicalWorkDistribution() === 'SER';
				})
				->check(fn(INS $r) => !$r->field('StandardInstrumentationType')->isEmpty() || count($r->getINDRecords()) > 0 || !$r->field('InstrumentationDescription')->isEmpty()),

			Edit::field(7, 'InstrumentationDescription')->fr()->default(null)
				->describe('If Standard Instrumentation Type and/or IND records exist, the Instrumentation Description will be ignored.')
				->when(fn(INS $r) => !$r->field('StandardInstrumentationType')->isEmpty() || count($r->getINDRecords()) > 0)
				->mustBeBlank(),
		];
	}
}
