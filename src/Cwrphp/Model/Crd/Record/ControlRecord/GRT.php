<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Record\ControlRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\Crd\Structure\Group;
use Cwrphp\Validation\Edit;

/**
 * GRT: Group Trailer (CIS guidelines for EDI 2.1, SR09-0081 3.7; embedded in CRD 3.0 2.2.3).
 */
abstract class GRT extends BaseControlRecord
{
	protected $Group;

	public function __construct(Group $Group)
	{
		parent::__construct('GRT');

		$this->Group = $Group;
		$ns = $Group->getTransmission()::NAMESPACE;

		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "GRT = Group Trailer",
			"Value"			=> "GRT",
			"LookupTable"	=> $ns . "\\RecordType",
		]);
		$this->_addField('GroupID', [
			"Name"			=> "Group ID",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The same group id that was present on the preceding GRH record.",
			"DynamicValue"	=> fn() => $this->Group->getGroupID(),
		]);
		$this->_addField('TransactionCount', [
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of transactions included within this group.",
			"DynamicValue"	=> fn() => $this->Group->countTransactions(),
		]);
		$this->_addField('RecordCount', [
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of physical records included within this group including GRH and GRT records.",
			"DynamicValue"	=> fn() => $this->Group->countRecords(),
		]);
		$this->_addField('CurrencyIndicator', [
			"Name"			=> "Currency indicator",
			"Start"			=> 25,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "ISO Code of the currency used for the total monetary value (ISO 4217).",
			"LookupTable"	=> $ns . "\\Currency",
		]);
		$this->_addField('TotalMonetaryValue', [
			"Name"			=> "Total monetary value",
			"Start"			=> 28,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total monetary value represented by the group.",
		]);

		return $this;
	}

	public function getGroup()
	{
		return $this->Group;
	}

	/**
	 * ==============================================
	 * SETTERS / GETTERS
	 * ==============================================
	 */
	public function setCurrencyIndicator($value)
	{
		$this->field('CurrencyIndicator')->setValue($value);
		return $this;
	}
	public function setTotalMonetaryValue($value)
	{
		$this->field('TotalMonetaryValue')->setValue($value);
		return $this;
	}

	public function getGroupID()
	{
		return $this->field('GroupID')->getRawValue();
	}
	public function getTransactionCount()
	{
		return $this->field('TransactionCount')->getRawValue();
	}
	public function getRecordCount()
	{
		return $this->field('RecordCount')->getRawValue();
	}
	public function getCurrencyIndicator()
	{
		return $this->field('CurrencyIndicator')->getRawValue();
	}
	public function getTotalMonetaryValue()
	{
		return $this->field('TotalMonetaryValue')->getRawValue();
	}

	/**
	 * ==============================================
	 * VALIDATION (CIS guidelines for EDI 2.1, SR09-0081 3.7.3)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::field(1, 'GroupID')->gr()
				->describe('Group ID must be equal to the Group ID presented on the previous GRH record.')
				->mustEqual(fn(GRT $r) => $r->Group->__getRecord('GRH')->getGroupID()),
			Edit::field(2, 'TransactionCount')->gr()
				->describe('Transaction count must be equal to the total number of transactions within this group.')
				->mustEqual(fn(GRT $r) => $r->Group->countTransactions()),
			Edit::field(3, 'RecordCount')->gr()
				->describe('Record count must be equal to the total number of physical records inclusive of the GRH and GRT records.')
				->mustEqual(fn(GRT $r) => $r->Group->countRecords()),
			Edit::field(4, 'CurrencyIndicator')->gr()
				->describe('Currency Indicator is mandatory if Total Monetary Value is provided.')
				->when(fn(GRT $r) => is_int($r->getTotalMonetaryValue()) && $r->getTotalMonetaryValue() > 0)
				->mustBeEntered()->mustMatchLookup(),
		];
	}
}
