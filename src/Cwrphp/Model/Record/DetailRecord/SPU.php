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

// TODO: abstract as SPU or OPU
class SPU extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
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
		parent::__construct('SPU');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Sub Records
		$this->NPNRecord = null;
		$this->SPTRecords = new \Cwrphp\Model\GenericDataStructure\Collection();
		$this->OPTRecords = new \Cwrphp\Model\GenericDataStructure\Collection();
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "SPU = Publisher Controlled by Submitter",
			"Value"			=> "SPU",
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
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addContentDataElement('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 31,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The name of this publishing company. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addContentDataElement('PublisherUnknownIndicator', [
			"Name"			=> "Publisher Unknown Indicatora",
			"Start"			=> 76,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates if the name of this publisher is unknown. Note that this field must be left blank for SPU records. For OPU records, this field must be set to “Y” if the Publisher Name is blank.",
		]);

		$this->_addContentDataElement('PublisherType', [
			"Name"			=> "Publisher Type",
			"Start"			=> 77,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Code defining this publisher’s role in the publishing of the work. These values reside on the Publisher Type Table. This field is required for record type SPU and optional for record type OPU.",
			"LookupTable"	=> "PublisherType",
		]);

		$this->_addContentDataElement('TaxIDNumber', [
			"Name"			=> "Tax ID #",
			"Start"			=> 79,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The number used to identify this publisher for domestic tax reporting.",
		]);

		$this->_addContentDataElement('PublisherIPINameNumber', [
			"Name"			=> "Publisher IPI Name #",
			"Start"			=> 88,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The IPI Name # assigned to this publisher. If the record is of type SPU and followed by an SPT (and hence represents the file submitter), then the IPI Name Number is mandatory.",
			"LookupTable"	=> "PublisherIpi",
		]);

		$this->_addContentDataElement('SubmitterAgreementNumber', [
			"Name"			=> "Submitter Agreement Number",
			"Start"			=> 99,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the agreement number unique to the submitter under which this publisher has acquired the rights to this work.",
		]);

		$this->_addContentDataElement('PRAffiliationSocietyNumber', [
			"Name"			=> "PR Affiliation Society #",
			"Start"			=> 113,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Performing Rights Society with which the publisher is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);

		$this->_addContentDataElement('PROwnershipShare', [
			"Name"			=> "PR Ownership Share",
			"Start"			=> 116,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name/Title of the work.",
		]);

		$this->_addContentDataElement('MRSociety', [
			"Name"			=> "MR Society",
			"Start"			=> 121,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Mechanical Rights Society with which the publisher is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);

		$this->_addContentDataElement('MROwnershipShare', [
			"Name"			=> "MR Ownership Share",
			"Start"			=> 124,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the publisher’s ownership of the mechanical rights to the work. This share does not define the percentage of the total royalty distributed for sales of CDs, Cassettes, etc. containing the work that will be collected by the publisher. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);

		$this->_addContentDataElement('SRSociety', [
			"Name"			=> "SR Society",
			"Start"			=> 129,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Society with which the publisher is affiliated for administration of synchronization rights. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
		]);

		$this->_addContentDataElement('SROwnershipShare', [
			"Name"			=> "SR Ownership Share",
			"Start"			=> 132,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the publisher’s ownership of the synch rights to the work. This share does not define the percentage of the total money distributed that will be collected by the publisher. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);


		//
		$this->_addContentDataElement('SpecialAgreementsIndicator', [
			"Name"			=> "Special Agreements Indicator",
			"Start"			=> 137,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates publisher claiming reversionary rights. Note that this flag only applies to societies that recognize reversionary rights (for example, SOCAN).",
			"LookupTable"	=> "SpecialAgreementIndicator",
		]);

		$this->_addContentDataElement('FirstRecordingRefusalIndicator', [
			"Name"			=> "First Recording Refusal Ind",
			"Start"			=> 138,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether the submitter has refused to give authority for the first recording. Note that this field is mandatory for registrations with the UK societies.",
		]);

		/* need for sequence validation? */
		$this->_addContentDataElement('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 139,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with a blank",
			//"Value"			=> " ",
		]);


		// 2.0
		$this->_addContentDataElement('PublisherIPIBaseNumber', [
			"Name"			=> "Publisher IPI Base Number",
			"Start"			=> 140,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this publisher",
			"LookupTable"	=> "PublisherIPIBaseNumber",
		]);
		$this->_addContentDataElement('InternationalStandardAgreementCode', [
			"Name"			=> "International Standard Agreement Code",
			"Start"			=> 153,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The ISAC that has been assigned to the agreement under which this publisher share is to be administered.",
		]);
		$this->_addContentDataElement('SocietyassignedAgreementNumber', [
			"Name"			=> "Society-assigned Agreement Number",
			"Start"			=> 167,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The agreement number assigned by the society of the sub-publisher.",
		]);

		// 2.1
		$this->_addContentDataElement('AgreementType', [
			"Name"			=> "Agreement Type",
			"Start"			=> 181,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code defining the category of agreement. The values reside in the Agreement Type Table.Code defining the category of agreement. The values reside in the Agreement Type Table.",
			"LookupTable"	=> "AgreementType",
		]);
		$this->_addContentDataElement('USALicenseIndicator', [
			"Name"			=> "USA License Ind",
			"Start"			=> 183,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates that rights flow through SESAC/BMI/ASCAP/AMRA in the US",
			"LookupTable"	=> "USALicenseIndicator",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countSPTRecords()
	{
		return sizeof($this->SPTRecords);
	}
	public function createSPTRecord()
	{

		$SPT = $this->TransactionGroup->createDetailRecord('SPT', $this);
		$SPT->setSequenceNumber($this->countSPTRecords() + 1);

		$this->SPTRecords[] = $SPT;

		return $SPT;
	}

	public function countOPTRecords()
	{
		return sizeof($this->OPTRecords);
	}
	public function createOPTRecord()
	{

		$OPT = $this->TransactionGroup->createDetailRecord('OPT', $this);
		$OPT->setSequenceNumber($this->countOPTRecords() + 1);

		$this->OPTRecords[] = $OPT;

		return $OPT;
	}
	
	public function createNPNRecord()
	{
		$NPN = $this->TransactionGroup->createDetailRecord('NPN', $this);

		$this->NPNRecord = $NPN;

		return $NPN;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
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
	public function setPublisherUnknownIndicator($value = null)
	{
		$this->_data['Content']['PublisherUnknownIndicator']->setValue($value);
		return $this;
	}
	public function setPublisherType($value = null)
	{
		$this->_data['Content']['PublisherType']->setValue($value);
		return $this;
	}
	public function setTaxIDNumber($value = null)
	{
		$this->_data['Content']['TaxIDNumber']->setValue($value);
		return $this;
	}
	public function setPublisherIPINameNumber($value = null)
	{
		$this->_data['Content']['PublisherIPINameNumber']->setValue($value);
		return $this;
	}
	public function setSubmitterAgreementNumber($value = null)
	{
		$this->_data['Content']['SubmitterAgreementNumber']->setValue($value);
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
	public function setSpecialAgreementsIndicator($value = null)
	{
		$this->_data['Content']['SpecialAgreementsIndicator']->setValue($value);
		return $this;
	}
	public function setFirstRecordingRefusalIndicator($value = null)
	{
		$this->_data['Content']['FirstRecordingRefusalIndicator']->setValue($value);
		return $this;
	}
	public function setPublisherIPIBaseNumber($value = null)
	{
		$this->_data['Content']['PublisherIPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setInternationalStandardAgreementCode($value = null)
	{
		$this->_data['Content']['InternationalStandardAgreementCode']->setValue($value);
		return $this;
	}
	public function setSocietyassignedAgreementNumber($value = null)
	{
		$this->_data['Content']['SocietyassignedAgreementNumber']->setValue($value);
		return $this;
	}
	public function setAgreementType($value = null)
	{
		$this->_data['Content']['AgreementType']->setValue($value);
		return $this;
	}
	public function setUSALicenseIndicator($value = null)
	{
		$this->_data['Content']['USALicenseIndicator']->setValue($value);
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPublisherSequenceNumber()
	{
		return $this->_data['Content']['PublisherSequenceNumber']->getRawValue();
	}
	public function getInterestedPartyNumber()
	{
		return $this->_data['Content']['InterestedPartyNumber']->getRawValue();
	}
	public function getPublisherName()
	{
		return $this->_data['Content']['PublisherName']->getRawValue();
	}
	public function getPublisherUnknownIndicator()
	{
		return $this->_data['Content']['PublisherUnknownIndicator']->getRawValue();
	}
	public function getPublisherType()
	{
		return $this->_data['Content']['PublisherType']->getRawValue();
	}
	public function getTaxIDNumber()
	{
		return $this->_data['Content']['TaxIDNumber']->getRawValue();
	}
	public function getPublisherIPINameNumber()
	{
		return $this->_data['Content']['PublisherIPINameNumber']->getRawValue();
	}
	public function getSubmitterAgreementNumber()
	{
		return $this->_data['Content']['SubmitterAgreementNumber']->getRawValue();
	}
	public function getPRAffiliationSocietyNumber()
	{
		return $this->_data['Content']['PRAffiliationSocietyNumber']->getRawValue();
	}
	public function getPROwnershipShare()
	{
		return $this->_data['Content']['PROwnershipShare']->getRawValue();
	}
	public function getMRSociety()
	{
		return $this->_data['Content']['MRSociety']->getRawValue();
	}
	public function getMROwnershipShare()
	{
		return $this->_data['Content']['MROwnershipShare']->getRawValue();
	}
	public function getSRSociety()
	{
		return $this->_data['Content']['SRSociety']->getRawValue();
	}
	public function getSROwnershipShare()
	{
		return $this->_data['Content']['SROwnershipShare']->getRawValue();
	}
	public function getSpecialAgreementsIndicator()
	{
		return $this->_data['Content']['SpecialAgreementsIndicator']->getRawValue();
	}
	public function getFirstRecordingRefusalIndicator()
	{
		return $this->_data['Content']['FirstRecordingRefusalIndicator']->getRawValue();
	}
	public function getPublisherIPIBaseNumber()
	{
		return $this->_data['Content']['PublisherIPIBaseNumber']->getRawValue();
	}
	public function getInternationalStandardAgreementCode()
	{
		return $this->_data['Content']['InternationalStandardAgreementCode']->getRawValue();
	}
	public function getSocietyassignedAgreementNumber()
	{
		return $this->_data['Content']['SocietyassignedAgreementNumber']->getRawValue();
	}
	public function getAgreementType()
	{
		return $this->_data['Content']['AgreementType']->getRawValue();
	}
	public function getUSALicenseIndicator()
	{
		return $this->_data['Content']['USALicenseIndicator']->getRawValue();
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