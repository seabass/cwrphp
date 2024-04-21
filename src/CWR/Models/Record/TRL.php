<?php

declare(strict_types=1);

namespace CWR\Models\Record;

use CWR\Model;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class TRL extends CWR\Model\BaseRecord
{
	protected $Transmission;

	public function __construct() {
		$this->Transmission = parent;
		var_dump(parent instanceof CWR\Transmission);

		// Create DataElements
		$this->data['GroupCount'] = new CWR\DataElement([
			"Name"			=> "Group Count",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The number of groups included within this file.",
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
		$this->data['TransactionCount']->setValue($value);
	}

	public function setRecordCount($value) {
		if($value) {
			$value = strtoupper(trim((string) $value);
		}
		$this->data['RecordCount']->setValue($value);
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


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	protected function getValidationRules() {
		$ValidationRules_list = [];
		

		/**
		  * 1. Group Count must be equal to the number of groups within the entire file. (ER)
		  */
		$ValidationRules_list['HDR_1'] = new Rules\Key('RecordType', new Rules\AllOf(
			new Rules\Equals('HDR'),
		));



		/**
		  * 2. Transaction count must be equal to the number of transactions within the entire file. (ER)
		  */


		/**
		  * 3. Record count must be equal to the number of physical records inclusive of the HDR and TRL records. (ER)
		  */


		return $ValidationRules_list;
	}	

}