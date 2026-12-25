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

final class IND extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $INS;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\DetailRecord\INS &$INS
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
	 * VALIDATION (CWR 2.1 Rev8, 5.22 IND)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('If provided, IND records must follow an INS or IND record.')
				->check(function (IND $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['INS', 'IND'], true);
				}),

			Edit::field(1, 'InstrumentCode')->rr()
				->describe('Instrument Code must be entered and must match an entry in the Instrument Table.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(2, 'NumberOfPlayers')->rr()
				->describe('Number of Players must be numeric.')
				->mustBeNumeric(),
		];
	}
}
