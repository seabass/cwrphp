<?php

declare(strict_types=1);

namespace CWR\Models\Record;

use CWR\Model;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class GRT extends CWR\Model\BaseRecord
{
	protected $Transmission;

	public function __construct() {
		$this->Transmission = parent;
		var_dump(parent instanceof CWR\Transmission);

		// Create DataElements
		$this->data['GroupID'] = new CWR\DataElement([
			"Name"			=> "Group ID",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The same group id that was present on the preceding GRH record.",
		]);
		$this->data['TransactionCount'] = new CWR\DataElement([
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The number of transactions included within this file.",
		]);
		$this->data['RecordCount'] = new CWR\DataElement([
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The number of physical records included in this file including HDR and TRL records.",
		]);
		$this->data['CurrencyIndicator'] = new CWR\DataElement([
			"Name"			=> "Currency indicator",
			"Start"			=> 25,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "C",
			"Description"	=> "ISO Code of the currency used for the total monetary value. ISO codes can be found in ISO 4217 table (actually ISO 3166 country codes 2A plus the first letter of the currency of the country: for example, USD for Dollar in US).",
		]);
		$this->data['TotalMonetaryValue'] = new CWR\DataElement([
			"Name"			=> "Total monetary value",
			"Start"			=> 25,
			"Size"			=> 10,
			"Format"		=> "N",
			"Required"		=> "O",
			"Description"	=> "Total monetary value represented by the group.",
		]);
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setGroupCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value);
		}
		$this->data['GroupCount']->setValue($value);
	}

	public function setTransactionCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value);
		}
		$this->data['RecordCount']->TransactionCount($value);
	}

	public function setRecordCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value);
		}
		$this->data['RecordCount']->setValue($value);
	}

	public function setCurrencyIndicator($value) {
		if($value) {
			$value = strtoupper(trim((string) $value);
		}
		$this->data['CurrencyIndicator']->setValue($value);
	}

	public function setTotalMonetaryValue($value) {
		if($value) {
			$value = strtoupper(trim((string) $value);
		}
		$this->data['TotalMonetaryValue']->setValue($value);
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	
	public function getGroupCount() {
		return $this->data['GroupCount']->getValue();
	}
	
	public function getTransactionCount() {
		return $this->data['TransactionCount']->getValue();
	}
	
	public function getRecordCount() {
		return $this->data['RecordCount']->getValue();
	}
	
	public function getCurrencyIndicator() {
		return $this->data['CurrencyIndicator']->getValue();
	}
	
	public function getTotalMonetaryValue() {
		return $this->data['TotalMonetaryValue']->getValue();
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
		 * Note: Currency Indicator and Total Monetary Value will be ignored for CWR.
		 */
		$ValidationRules_list['GRT_3'] = new Rules\Key('RecordCount', new Rules\AllOf(
			new Rules\Equals($this->countRecords()),
		));


		/**
		 * 4. Currency Indicator is mandatory if Total Monetary Value is provided (GR).
		 * 
		 * Note: Currency Indicator and Total Monetary Value will be ignored for CWR.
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
		foreach($this->_data['TransmissionGroups'] as $TransmissionGroup) {
			$TransmissionGroup->validate();
		}
		$this->TransmissionTrailer->validate();
		*/

	}

}