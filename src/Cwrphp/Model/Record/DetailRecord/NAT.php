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

class NAT extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;

	private $NPNRecord;
	private $SPTRecords;
	private $OPTRecords;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR,
	)
	{
		parent::__construct('NAT');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = NAT (Non-Roman Alphabet Title)",
			"Value"			=> "NAT",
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
			"Description"	=> "Set Record Type = NAT (Non-Roman Alphabet Title)",
		]);

		$this->_addContentDataElement('Title', [
			"Name"			=> "Title",
			"Start"			=> 20,
			"Size"			=> 640,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The work title in non-Roman alphabet",
		]);
		$this->_addContentDataElement('TitleType', [
			"Name"			=> "Title Type",
			"Start"			=> 660,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of title presented on this record (original, alternate etc.). These values reside in the Title Type Table.",
			"LookupTable"	=> "TitleType",
		]);
		$this->_addContentDataElement('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 662,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the title – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setTitle($value  = null)
	{
		$this->_data['Content']['Title']->setValue($value);
		return $this;
	}
	public function setTitleType($value  = null)
	{
		$this->_data['Content']['TitleType']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value  = null)
	{
		$this->_data['Content']['LanguageCode']->setValue($value);
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function geTitle()
	{
		return $this->_data['Content']['Title']->getRawValue();
	}
	public function getTitleType()
	{
		return $this->_data['Content']['TitleType']->getRawValue();
	}
	public function getLanguageCode()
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

		// TODO: Validation suppression

		/**
		 * 1. Alternate Title must be entered. (RR)
		 */

		/**
		 * 2. Title Type must be entered and must match an entry in the Title Type table other than “OT” (Original Title). (FR - default to Alternative Title)
		 */
		
		/**
		 * 3. If Language Code is entered, it must match an entry in the Language Code Table. (RR)
		 */

		/**
		 * 4. The Alternate Title must contain only valid ASCII characters from within the “Titles” section of the allowed CIS character set unless the Title Type is equal to “OL” or “AL”. (RR)
		 */
		
		/**
		 * 5. If the Title Type is equal to “OL” or “AL”, the Alternate Title must contain only valid ASCII characters from within the “CWR National Titles” section of the allowed CIS character set. (RR).
		 */
		
		/**
		 * 6. If the Title Type is equal to “OL” or “AL”, Language Code must be entered. (RR)
		 */


		return $ValidationRules_list;

	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}