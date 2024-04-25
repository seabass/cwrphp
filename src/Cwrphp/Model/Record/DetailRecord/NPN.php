<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;

class NPN extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $SPU;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\DetailRecord\SPU $SPU)
	{
		parent::__construct('NPN');

		$this->TransactionGroup = $TransactionGroup;
		$this->SPU = $SPU;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type =NPN",
			"Value"			=> "NPN",
		]);
		
		$this->_addPrefixDataElement('TransactionSequenceNumber', [
			"Name"			=> "Transaction Sequence #",
			"Start"			=> 4,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If this is the first transaction within a group, the Transaction Sequence # must be equal to 00000000. Otherwise, for transaction headers, the Transaction Sequence # must be equal to the previous transaction header’s Transaction Sequence # incremented by 1. For detail records, the Transaction Sequence # must be equal to the Transaction Sequence # of the previous transaction header.",
			"DynamicValue"	=> function()
			{
				return $this->TransactionGroup->TransactionSequenceNumber;
			},
		]);
		$this->_addPrefixDataElement('RecordSequenceNumber', [
			"Name"			=> "Record Sequence #",
			"Start"			=> 12,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "For transaction headers, always set to 00000000. For detail records, set this field to the Record Sequence # of the previous record written to the file incremented by 1.",
			//"Value"			=> "0",
		]);


		$this->_addContentDataElement('RecordPrefix', [
			"Name"			=> "Record Prefix",
			"Start"			=> 1,
			"Size"			=> 19,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = SPU (Publisher Controlled by Submitter) or OPU (Other Publisher)",
			//"DefaultValue"	=> "",
		]);

		$this->_addContentDataElement('PublisherSequenceNumber', [
			"Name"			=> "Publisher Sequence #",
			"Start"			=> 20,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to the original publishers on this work.",
		]);

		$this->_addContentDataElement('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 22,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher.",
		]);

		$this->_addContentDataElement('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 31,
			"Size"			=> 480,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of this publishing company in non-roman alphabet.",
		]);
		$this->_addContentDataElement('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 511,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setRecordPrefix($value = null)
	{
		$this->_data['Content']['RecordPrefix']->setValue($value);
		return $this;
	}
	public function setPublisherSequenceNumber($value = null)
	{
		$this->_data['Content']['PublisherSequenceNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data['Content']['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->_data['Content']['PublisherName']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data['Content']['LanguageCode']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getRecordPrefix($value = null)
	{
		return $this->_data['Content']['RecordPrefix']->getRawValue();
	}
	public function getPublisherSequenceNumber($value = null)
	{
		return $this->_data['Content']['PublisherSequenceNumber']->getRawValue();
	}
	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data['Content']['InterestedPartyNumber']->getRawValue();
	}
	public function getPublisherName($value = null)
	{
		return $this->_data['Content']['PublisherName']->getRawValue();
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data['Content']['LanguageCode']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}