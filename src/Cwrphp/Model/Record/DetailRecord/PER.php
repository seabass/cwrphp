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

class PER extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR)
	{
		parent::__construct('PER');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = PER (Performing Artist)",
			"Value"			=> "PER",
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
			"Description"	=> "Set Record Type = PER (Performing Artist)",
		]);
		$this->_addContentDataElement('PerformingArtistLastName', [
			"Name"			=> "Performing Artist Last Name",
			"Start"			=> 20,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Last name of a person or full name of a group that has performed the work on a recording or in public. Note that if the performer is known by a single name, it should be entered in this field.",
		]);
		$this->_addContentDataElement('PerformingArtistFirstName', [
			"Name"			=> "Performing Artist First Name",
			"Start"			=> 65,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Last name of a person or full name of a group that has performed the work on a recording or in public. Note that if the performer is known by a single name, it should be entered in this field.",
		]);
		$this->_addContentDataElement('PerformingArtistIPI', [
			"Name"			=> "Performing Artist IPI",
			"Start"			=> 95,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # corresponding to this performing artist. Values reside in the IPI database.",
			"LookupTable"	=> "WriterIpi",
		]);

		// V 2.0
		$this->_addContentDataElement('PerformingArtistIPIBaseNumber', [
			"Name"			=> "Performing Artist IPI Base Number",
			"Start"			=> 106,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this performing artist.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPerformingArtistLastName($value = null)
	{
		$this->_data['Content']['PerformingArtistLastName']->setValue($value);
		return $this;
	}
	public function setPerformingArtistFirstName($value = null)
	{
		$this->_data['Content']['PerformingArtistFirstName']->setValue($value);
		return $this;
	}
	public function setPerformingArtistIPI($value = null)
	{
		$this->_data['Content']['PerformingArtistIPI']->setValue($value);
		return $this;
	}
	public function setPerformingArtistIPIBaseNumber($value = null)
	{
		$this->_data['Content']['PerformingArtistIPIBaseNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPerformingArtistLastName()
	{
		return $this->_data['Content']['PerformingArtistLastName']->getRawValue();
	}
	public function getPerformingArtistFirstName()
	{
		return $this->_data['Content']['PerformingArtistFirstName']->getRawValue();
	}
	public function getPerformingArtistIPI()
	{
		return $this->_data['Content']['PerformingArtistIPI']->getRawValue();
	}
	public function getPerformingArtistIPIBaseNumber()
	{
		return $this->_data['Content']['PerformingArtistIPIBaseNumber']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

		/**
		 * 1. Performing Artist Last Name must be entered. (RR)
		 */


		/**
		 * 2. If Performing Artist IPI Name # is entered, it must match an entry on the IPI database. (FR - default to spaces)
		 */


		/**
		 * 3. If Performing Artist IPI Base Number is entered, it must match an entry in the IPI database. (FR - default to spaces)
		 */


		/**
		 * 4. Performing Artist Last Name must contain only valid ASCII characters from within the ‘Names’ section of the allowed CIS character set (RR)
		 */


		/**
		 * 5. If entered, Performing Artist First Name must contain only valid ASCII characters from within the ‘Names’ section of the allowed CIS character set (RR)
		 */



		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}