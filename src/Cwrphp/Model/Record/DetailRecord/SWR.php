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

// TODO: abstract as SWR or OWR
class SWR extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;
	
	private $NWNRecord;
	private $SWTRecords;
	private $OWTRecords;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR,
	)
	{
		parent::__construct('SWR');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Sub Records
		$this->NWNRecord = null;
		$this->SWTRecords = new \Cwrphp\Model\GenericDataStructure\Collection();
		$this->OWTRecords = new \Cwrphp\Model\GenericDataStructure\Collection();
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = SWR (Writer Controlled by Submitter) or OWR (Other Writer)",
			"Value"			=> "SWR",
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


		$this->_addContentDataElement('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 22,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addContentDataElement('WriterLastName', [
			"Name"			=> "Writer Last Name",
			"Start"			=> 29,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The last name of this writer. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name. This field is required for record type SWR and optional for record type OWR.",
		]);
		$this->_addContentDataElement('WriterFirstName', [
			"Name"			=> "Writer First Name",
			"Start"			=> 74,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer along with all qualifying and middle names.",
		]);

		$this->_addContentDataElement('WriterUnknownIndicator', [
			"Name"			=> "Writer Unknown Indicatora",
			"Start"			=> 104,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates if the name of this writer is unknown. Note that this field must be left blank for SWR records. For OWR records, this field must be set to “Y” if the Writer Last Name is blank.",
		]);


		$this->_addContentDataElement('WriterDesignationCode', [
			"Name"			=> "Writer Designation Code",
			"Start"			=> 105,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Code defining the role the writer played in the composition of the work. These values reside in the Writer Designation Table. This field is required for record type SWR and optional for record type OWR.",
			"LookupTable"	=> "WriterDesignationCode",
		]);

		$this->_addContentDataElement('TaxIDNumber', [
			"Name"			=> "Tax ID #",
			"Start"			=> 107,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The number used to identify this writer for domestic tax reporting.",
		]);

		$this->_addContentDataElement('WriterIPINameNumber', [
			"Name"			=> "Writer IPI Name #",
			"Start"			=> 116,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name/Title of the work.",
			"LookupTable"	=> "The IPI Name # assigned to this writer.",
			"LookupTable"	=> "WriterIpi",
		]);


		$this->_addContentDataElement('PRAffiliationSocietyNumber', [
			"Name"			=> "PR Affiliation Society #",
			"Start"			=> 127,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Performing Rights Society with which the writer is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);

		$this->_addContentDataElement('PROwnershipShare', [
			"Name"			=> "PR Ownership Share",
			"Start"			=> 130,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the writer’s ownership of the performance rights to the work. Within an individual SWR record, this value can range from 0 to 100.0. Note that writers both own and collect the performing right interest.",
		]);

		$this->_addContentDataElement('MRSociety', [
			"Name"			=> "MR Society",
			"Start"			=> 135,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Mechanical Rights Society with which the writer is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);

		$this->_addContentDataElement('MROwnershipShare', [
			"Name"			=> "MR Ownership Share",
			"Start"			=> 138,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the writer’s ownership of the mechanical rights to the work. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);

		$this->_addContentDataElement('SRSociety', [
			"Name"			=> "SR Society",
			"Start"			=> 143,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Mechanical Rights Society with which the writer is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);

		$this->_addContentDataElement('SROwnershipShare', [
			"Name"			=> "SR Ownership Share",
			"Start"			=> 146,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the writer’s ownership of the synchronization rights to the work. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);


		$this->_addContentDataElement('ReversionaryIndicator', [
			"Name"			=> "Reversionary Indicator",
			"Start"			=> 151,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates writer involved in the claim. Note that this flag only applies to societies that recognize reversionary rights (for example, SOCAN).",
		]);

		$this->_addContentDataElement('FirstRecordingRefusalIndicator', [
			"Name"			=> "First Recording Refusal Ind",
			"Start"			=> 152,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether the submitter has refused to give authority for the first recording. Note that this field is mandatory for registrations with the UK societies.",
		]);


		$this->_addContentDataElement('WorkForHireIndicator', [
			"Name"			=> "Work For Hire Indicator",
			"Start"			=> 153,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether or not this work was written for hire.",
		]);

		/* need for sequence validation? */
		$this->_addContentDataElement('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 154,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with a blank",
			"Value"			=> " ",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countSWTRecords()
	{
		return sizeof($this->SWTRecords);
	}
	public function createSWTRecord()
	{

		$SWT = $this->TransactionGroup->createDetailRecord('SWT', $this);
		$SWT->setSequenceNumber($this->countSWTRecords() + 1);

		$this->SWTRecords[] = $SWT;

		return $SWT;
	}

	public function countOWTRecords()
	{
		return sizeof($this->OWTRecords);
	}
	public function createOWTRecord()
	{

		$OWT = $this->TransactionGroup->createDetailRecord('OWT', $this);
		$OWT->setSequenceNumber($this->countOWTRecords() + 1);

		$this->OWTRecords[] = $OWT;

		return $OWT;
	}
	
	public function createNWNRecord()
	{
		$NWN = $this->TransactionGroup->createDetailRecord('NWN', $this);

		$this->NWNRecord = $NWN;

		return $NWN;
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
	public function setWriterLastName($value = null)
	{
		$this->_data['Content']['WriterLastName']->setValue($value);
		return $this;
	}
	public function setWriterFirstName($value = null)
	{
		$this->_data['Content']['WriterFirstName']->setValue($value);
		return $this;
	}
	public function setWriterUnknownIndicator($value = null)
	{
		$this->_data['Content']['WriterUnknownIndicator']->setValue($value);
		return $this;
	}
	public function setWriterDesignationCode($value = null)
	{
		$this->_data['Content']['WriterDesignationCode']->setValue($value);
		return $this;
	}
	public function setTaxIDNumber($value = null)
	{
		$this->_data['Content']['TaxIDNumber']->setValue($value);
		return $this;
	}
	public function setWriterIPINameNumber($value = null)
	{
		$this->_data['Content']['WriterIPINameNumber']->setValue($value);
		return $this;
	}
	public function setPRAffiliationSocietyNumber($value = null)
	{
		$this->_data['Content']['PRAffiliationSocietyNumber']->setValue($value);
		return $this;
	}
	public function setPROwnershipShare($value = null)
	{
		$this->_data['Content']['PROwnershipShare']->setValue($value);
		return $this;
	}
	public function setMRSociety($value = null)
	{
		$this->_data['Content']['MRSociety']->setValue($value);
		return $this;
	}
	public function setMROwnershipShare($value = null)
	{
		$this->_data['Content']['MROwnershipShare']->setValue($value);
		return $this;
	}
	public function setSRSociety($value = null)
	{
		$this->_data['Content']['SRSociety']->setValue($value);
		return $this;
	}
	public function setSROwnershipShare($value = null)
	{
		$this->_data['Content']['SROwnershipShare']->setValue($value);
		return $this;
	}
	public function setReversionaryIndicator($value = null)
	{
		$this->_data['Content']['ReversionaryIndicator']->setValue($value);
		return $this;
	}
	public function setFirstRecordingRefusalIndicator($value = null)
	{
		$this->_data['Content']['FirstRecordingRefusalIndicator']->setValue($value);
		return $this;
	}
	public function setWorkForHireIndicator($value = null)
	{
		$this->_data['Content']['WorkForHireIndicator']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data['Content']['InterestedPartyNumber']->getRawValue();
	}
	public function getWriterLastName($value = null)
	{
		return $this->_data['Content']['WriterLastName']->getRawValue();
	}
	public function getWriterFirstName($value = null)
	{
		return $this->_data['Content']['WriterFirstName']->getRawValue();
	}
	public function getWriterUnknownIndicator($value = null)
	{
		return $this->_data['Content']['WriterUnknownIndicator']->getRawValue();
	}
	public function getWriterDesignationCode($value = null)
	{
		return $this->_data['Content']['WriterDesignationCode']->getRawValue();
	}
	public function getTaxIDNumber($value = null)
	{
		return $this->_data['Content']['TaxIDNumber']->getRawValue();
	}
	public function getWriterIPINameNumber($value = null)
	{
		return $this->_data['Content']['WriterIPINameNumber']->getRawValue();
	}
	public function getPRAffiliationSocietyNumber($value = null)
	{
		return $this->_data['Content']['PRAffiliationSocietyNumber']->getRawValue();
	}
	public function getPROwnershipShare($value = null)
	{
		return $this->_data['Content']['PROwnershipShare']->getRawValue();
	}
	public function getMRSociety($value = null)
	{
		return $this->_data['Content']['MRSociety']->getRawValue();
	}
	public function getMROwnershipShare($value = null)
	{
		return $this->_data['Content']['MROwnershipShare']->getRawValue();
	}
	public function getSRSociety($value = null)
	{
		return $this->_data['Content']['SRSociety']->getRawValue();
	}
	public function getSROwnershipShare($value = null)
	{
		return $this->_data['Content']['SROwnershipShare']->getRawValue();
	}
	public function getReversionaryIndicator($value = null)
	{
		return $this->_data['Content']['ReversionaryIndicator']->getRawValue();
	}
	public function getFirstRecordingRefusalIndicator($value = null)
	{
		return $this->_data['Content']['FirstRecordingRefusalIndicator']->getRawValue();
	}
	public function getWorkForHireIndicator($value = null)
	{
		return $this->_data['Content']['WorkForHireIndicator']->getRawValue();
	}
	


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

		// TODO: Validation suppression


		return $ValidationRules_list;

	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}