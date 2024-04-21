<?php

declare(strict_types=1);

namespace CWR\Record;

use CWR\Model;

abstract class BaseRecord extends CWR\Model
{

	public function __construct($RecordType_value) {

		// Create data 
		$this->data['RecordType'] = new CWR\DataElement([
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "HDR = Transmission Header",
		]);

		// Populate defaults
		if(!$RecordType_value) {
			// construct error
		}
		$this->__set("RecordType", $RecordType_value);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * 
	 * These access and set Model data
	 * ==============================================
	 */ 

	protected function setRecordType($value) {
		if($value && in_array($value, $this->getSupportedRecordTypes())) {
			$value = strtoupper(trim((string) $value));

			$this->data['RecordType']->setValue($value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */ 


	/**
	 * AGR: Agreement supporting Work Registration
	 * NWR: New Works Registration
	 * REV: Revised Registration
	 * ISW: Notification of ISWC assigned to a work
	 * EXC: Existing work which is in conflict with a work registration
	 * ACK: Acknowledgment of Transaction
	 */

	protected function getSupportedRecordTypes() {
		return [
			"AGR",
			"NWR",
			"REV",
			"ISW",
			"EXC",
			"ACK",
		];
	}
}