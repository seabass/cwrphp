<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class GRT extends BaseRecord
{
	private $Group;

	public function __construct(\Cwr\Model\Group $Group)
	{
		parent::__construct('GRT');
		$this->type = parent::RECORD_TYPE_HEADER;

		$this->Group = $Group;

		// Create DataElements
		$this->_data['GroupID'] = new DataElement([
			"Name"			=> "Group ID",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The same group id that was present on the preceding GRH record.",
		]);
		$this->_data['TransactionCount'] = new DataElement([
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The number of transactions included within this file.",
		]);
		$this->_data['RecordCount'] = new DataElement([
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The number of physical records included in this file including HDR and TRL records.",
		]);
		$this->_data['CurrencyIndicator'] = new DataElement([
			"Name"			=> "Currency indicator",
			"Start"			=> 25,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "C",
			"Description"	=> "ISO Code of the currency used for the total monetary value. ISO codes can be found in ISO 4217 table (actually ISO 3166 country codes 2A plus the first letter of the currency of the country: for example, USD for Dollar in US).",
		]);
		$this->_data['TotalMonetaryValue'] = new DataElement([
			"Name"			=> "Total monetary value",
			"Start"			=> 25,
			"Size"			=> 10,
			"Format"		=> "N",
			"Required"		=> "O",
			"Description"	=> "Total monetary value represented by the group.",
		]);

		$this->Exportables = [
			'RecordType',
			'GroupID',
			'TransactionCount',
			'RecordCount',
			'CurrencyIndicator',
			'TotalMonetaryValue',
		];

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setGroupCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value));
		}
		$this->_data['GroupCount']->setValue($value);
	}

	public function setTransactionCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value));
		}
		$this->_data['RecordCount']->TransactionCount($value);
	}

	public function setRecordCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value));
		}
		$this->_data['RecordCount']->setValue($value);
	}

	public function setCurrencyIndicator($value) {
		if($value) {
			$value = strtoupper(trim((string) $value));
		}
		$this->_data['CurrencyIndicator']->setValue($value);
	}

	public function setTotalMonetaryValue($value) {
		if($value) {
			$value = strtoupper(trim((string) $value));
		}
		$this->_data['TotalMonetaryValue']->setValue($value);
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	
	public function getGroupCount() {
		return $this->_data['GroupCount']->getValue();
	}
	
	public function getTransactionCount() {
		return $this->_data['TransactionCount']->getValue();
	}
	
	public function getRecordCount() {
		return $this->_data['RecordCount']->getValue();
	}
	
	public function getCurrencyIndicator() {
		return $this->_data['CurrencyIndicator']->getValue();
	}
	
	public function getTotalMonetaryValue() {
		return $this->_data['TotalMonetaryValue']->getValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	protected function getValidationRules() {
		$ValidationRules_list = [];
		
		/**
		 * 1. Group ID must be equal to the Group ID presented on the previous GRH record. (GR)
		 */
		// Defer to parent


		/**
		 * 2. Transaction count must be equal to the total number of transactions within this group. (GR)
		 */
		$ValidationRules_list['GRT_2'] = new Rules\Key('TransactionCount', new Rules\AllOf(
			new Rules\Equals($this->countTransactions()),
		));


		/**
		 * 3. Record count must be equal to the total number of physical records inclusive of the GRH and GRT records. (GR)
		 * 
		 * Note: Currency Indicator and Total Monetary Value will be ignored for Cwr.
		 */
		$ValidationRules_list['GRT_3'] = new Rules\Key('RecordCount', new Rules\AllOf(
			new Rules\Equals($this->countRecords()),
		));


		/**
		 * 4. Currency Indicator is mandatory if Total Monetary Value is provided (GR).
		 * 
		 * Note: Currency Indicator and Total Monetary Value will be ignored for Cwr.
		 */
		if($this->_data['TotalMonetaryValue']) {
			$ValidationRules_list['GRT_4'] = new Rules\Key('CurrencyIndicator', new Rules\AllOf(
				new Rules\NotBlank(),
				// TODO: ISO compliance, in list
			));
		} else {
			$ValidationRules_list['GRT_4'] = new Rules\Key('CurrencyIndicator', new Rules\AllOf(
				new Rules\Equals(""),
			));
		}


		return $ValidationRules_list;
	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	public function finalizeTransmission() {

		// calculate Groups, Transactions, and Records
		$this->TransmissionTrailer->setGroupCount($this->countGroups());
		$this->TransmissionTrailer->setTransactionCount($this->countTransactions());
		$this->TransmissionTrailer->setRecordCount($this->countRecords());

		/*
		$this->TransmissionHeader->validate();
		foreach($this->_data['Groups'] as $Group) {
			$Group->validate();
		}
		$this->TransmissionTrailer->validate();
		*/

	}

}