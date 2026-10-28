<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\ControlRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Validation\Edit;

/**
 * TRL: Transmission Trailer (CWR 2.1 Rev8, 3.8)
 */
final class TRL extends \Cwrphp\Model\CWR21\Record\ControlRecord\BaseControlRecord
{
	private $Transmission;

	public function __construct(\Cwrphp\Model\CWR21\Structure\Transmission $Transmission)
	{
		parent::__construct('TRL');

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TRL = Transmission Trailer",
			"Value"			=> "TRL",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addField('GroupCount', [
			"Name"			=> "Group Count",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of groups included within this file.",
			"DynamicValue"	=> fn() => $this->Transmission->countGroups(),
		]);
		$this->_addField('TransactionCount', [
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of transactions included within this file.",
			"DynamicValue"	=> fn() => $this->Transmission->countTransactions(),
		]);
		$this->_addField('RecordCount', [
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of physical records included in this file including HDR and TRL records.",
			"DynamicValue"	=> fn() => $this->Transmission->countRecords(),
		]);

		return $this;
	}

	public function getGroupCount()
	{
		return $this->field('GroupCount')->getRawValue();
	}
	public function getTransactionCount()
	{
		return $this->field('TransactionCount')->getRawValue();
	}
	public function getRecordCount()
	{
		return $this->field('RecordCount')->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 3.8 TRL Field Level Validation)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::field(1, 'GroupCount')->er()
				->describe('Group Count must be equal to the number of groups within the entire file.')
				->mustEqual(fn(TRL $r) => $r->Transmission->countGroups()),

			Edit::field(2, 'TransactionCount')->er()
				->describe('Transaction count must be equal to the number of transactions within the entire file.')
				->mustEqual(fn(TRL $r) => $r->Transmission->countTransactions()),

			Edit::field(3, 'RecordCount')->er()
				->describe('Record count must be equal to the number of physical records inclusive of the HDR and TRL records.')
				->mustEqual(fn(TRL $r) => $r->Transmission->countRecords()),
		];
	}
}
