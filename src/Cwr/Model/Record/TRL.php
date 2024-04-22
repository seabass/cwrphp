<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class TRL extends BaseRecord
{
	private $Transmission;

	public function __construct(\Cwr\Model\Transmission $Transmission)
	{
		parent::__construct('TRL');
		$this->type = parent::RECORD_TYPE_HEADER;

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_data['GroupCount'] = new DataElement([
			"Name"			=> "Group Count",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "The number of groups included within this file.",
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

		$this->Exportables = [
			'RecordType',
			'GroupCount',
			'TransactionCount',
			'RecordCount',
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
			$this->_data['GroupCount']->setValue((int) $value);
		}
	}

	public function setTransactionCount($value) {
		if($value) {
			$this->_data['TransactionCount']->setValue((int) $value);
		}
	}

	public function setRecordCount($value) {
		if($value) {
			$this->_data['RecordCount']->setValue((int) $value);
		}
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