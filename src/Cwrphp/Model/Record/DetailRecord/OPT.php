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

// TODO: abstract as OPT or OPT
class OPT extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $SPU;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\DetailRecord\SPU $SPU)
	{
		parent::__construct('OPT');

		$this->TransactionGroup = $TransactionGroup;
		$this->SPU = $SPU;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = SPT (Publisher Territory of Control) or OPT (publisher non-controlled collection)",
			"Value"			=> "OPT",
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
			"Description"	=> "Set Record Type = SPT (Publisher Territory of Control) or OPT (publisher non-controlled collection)",
			//"DefaultValue"	=> "",
		]);
		$this->_addContentDataElement('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);
		$this->_addContentDataElement('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 29,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addContentDataElement('PRCollectionShare', [
			"Name"			=> "PR Collection Share",
			"Start"			=> 35,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for performance of the work which will be collected by (paid to) the publisher within the above Territory. It can be a range from 0 to 50.00.",
		]);


		$this->_addContentDataElement('MRCollectionShare', [
			"Name"			=> "MR Collection Share",
			"Start"			=> 40,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for sales of CDs, Cassette Tapes, etc. in which the work is included which will be collected by (paid to) the publisher. It can be a range from 0 to 100.00.",
		]);


		$this->_addContentDataElement('SRCollectionShare', [
			"Name"			=> "SR Collection Share",
			"Start"			=> 45,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the total royalty distributed for Synchronization rights to the work which will be collected by (paid to) the publisher. It can be a range from 0 to 100.00.",
		]);
		$this->_addContentDataElement('InclusionExclusionIndicator', [
			"Name"			=> "Inclusion/Exclusion Indicator",
			"Start"			=> 50,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "This is a marker which shows whether the territory specified in this record is part of the territorial scope of the agreement or not. Possible entries are I (= territory included) and E (= territory excluded). TIS Numeric",
			"LookupTable"	=> "InclusionExclusionIndicator",
		]);

		$this->_addContentDataElement('TISNumericCode', [
			"Name"			=> "TIS Numeric Code",
			"Start"			=> 51,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Numeric identifier of a territory according to the new CISAC Territory Standard.",
			//"DefaultValue"	=> "NWR",
			"LookupTable"	=> "Tis",
		]);
		$this->_addContentDataElement('SharesChange', [
			"Name"			=> "Shares change",
			"Start"			=> 55,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If the shares for the writer interest change as a result of sub-publication in this territory or for a similar reason, set this field to “Y”.",
		]);
		$this->_addContentDataElement('SequenceNumber', [
			"Name"			=> "Sequence #",
			"Start"			=> 56,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to each territory following an SPU.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setInterestedPartyNumber($value = null)
	{
		$this->_data['Content']['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPRCollectionShare($value = null)
	{
		$this->_data['Content']['PRCollectionShare']->setValue($value);
		return $this;
	}
	public function setMRCollectionShare($value = null)
	{
		$this->_data['Content']['MRCollectionShare']->setValue($value);
		return $this;
	}
	public function setSRCollectionShare($value = null)
	{
		$this->_data['Content']['SRCollectionShare']->setValue($value);
		return $this;
	}
	public function setInclusionExclusionIndicator($value = null)
	{
		$this->_data['Content']['InclusionExclusionIndicator']->setValue($value);
		return $this;
	}
	public function setTISNumericCode($value = null)
	{
		$this->_data['Content']['TISNumericCode']->setValue($value);
		return $this;
	}
	public function setSharesChange($value = null)
	{
		$this->_data['Content']['SharesChange']->setValue($value);
		return $this;
	}
	public function setSequenceNumber($value = null)
	{
		$this->_data['Content']['SequenceNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getInterestedPartyNumber()
	{
		return $this->_data['Content']['InterestedPartyNumber']->getRawValue();
	}
	public function getPRCollectionShare()
	{
		return $this->_data['Content']['PRCollectionShare']->getRawValue();
	}
	public function getMRCollectionShare()
	{
		return $this->_data['Content']['MRCollectionShare']->getRawValue();
	}
	public function getSRCollectionShare()
	{
		return $this->_data['Content']['SRCollectionShare']->getRawValue();
	}
	public function getInclusionExclusionIndicator()
	{
		return $this->_data['Content']['InclusionExclusionIndicator']->getRawValue();
	}
	public function getTISNumericCode()
	{
		return $this->_data['Content']['TISNumericCode']->getRawValue();
	}
	public function getSharesChange()
	{
		return $this->_data['Content']['SharesChange']->getRawValue();
	}
	public function getSequenceNumber()
	{
		return $this->_data['Content']['SequenceNumber']->getRawValue();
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