<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement;
use \Cwr\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class TRL extends BaseRecord
{
	private $Transmission;

	public function __construct(\Cwr\Model\Transmission $Transmission)
	{
		parent::__construct('TRL');
		$this->type = parent::RECORD_TYPE_CONTROL_RECORD;

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_addContentDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "TRL = Transmission Trailer",
			"Value"			=> "TRL",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addContentDataElement('GroupCount', [
			"Name"			=> "Group Count",
			"Start"			=> 4,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of groups included within this file.",
		]);
		$this->_addContentDataElement('TransactionCount', [
			"Name"			=> "Transaction Count",
			"Start"			=> 9,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The number of transactions included within this file.",
		]);
		$this->_addContentDataElement('RecordCount', [
			"Name"			=> "Record Count",
			"Start"			=> 17,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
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
			$this->_data['Content']['GroupCount']->setValue((int) $value);
		}
	}

	public function setTransactionCount($value) {
		if($value) {
			$this->_data['Content']['TransactionCount']->setValue((int) $value);
		}
	}

	public function setRecordCount($value) {
		if($value) {
			$this->_data['Content']['RecordCount']->setValue((int) $value);
		}
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getGroupCount() {
		return $this->_data['Content']['GroupCount']->getValue();
	}
	public function getTransactionCount() {
		return $this->_data['Content']['TransactionCount']->getValue();
	}
	public function getRecordCount() {
		return $this->_data['Content']['RecordCount']->getValue();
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