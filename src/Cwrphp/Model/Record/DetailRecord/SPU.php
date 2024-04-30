<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use \Cwrphp\Model;
use \Cwrphp\Model\Record;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;
use \Cwrphp\Data\RequiredData;

use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

// TODO: abstract as SPU or OPU
class SPU extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR,
	)
	{
		parent::__construct('SPU');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create Records and Structures (in order of export)
		$this->_addRecord('NPNRecord', null);
		$this->_addRecord('SPTRecords', new \Cwrphp\Model\GenericDataStructure\Collection());
		$this->_addRecord('OPTRecords', new \Cwrphp\Model\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();
		
		$this->_addField('PublisherSequenceNumber', [
			"Name"			=> "Publisher Sequence #",
			"Start"			=> 20,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to the original publishers on this work.",
		]);

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 22,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addField('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 31,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The name of this publishing company. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addField('PublisherUnknownIndicator', [
			"Name"			=> "Publisher Unknown Indicatora",
			"Start"			=> 76,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates if the name of this publisher is unknown. Note that this field must be left blank for SPU records. For OPU records, this field must be set to “Y” if the Publisher Name is blank.",
		]);

		$this->_addField('PublisherType', [
			"Name"			=> "Publisher Type",
			"Start"			=> 77,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Code defining this publisher’s role in the publishing of the work. These values reside on the Publisher Type Table. This field is required for record type SPU and optional for record type OPU.",
			"LookupTable"	=> "PublisherType",
		]);

		$this->_addField('TaxIDNumber', [
			"Name"			=> "Tax ID #",
			"Start"			=> 79,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The number used to identify this publisher for domestic tax reporting.",
		]);

		$this->_addField('PublisherIPINameNumber', [
			"Name"			=> "Publisher IPI Name #",
			"Start"			=> 88,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The IPI Name # assigned to this publisher. If the record is of type SPU and followed by an SPT (and hence represents the file submitter), then the IPI Name Number is mandatory.",
			"LookupTable"	=> "PublisherIpi",
		]);

		$this->_addField('SubmitterAgreementNumber', [
			"Name"			=> "Submitter Agreement Number",
			"Start"			=> 99,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the agreement number unique to the submitter under which this publisher has acquired the rights to this work.",
		]);

		$this->_addField('PRAffiliationSocietyNumber', [
			"Name"			=> "PR Affiliation Society #",
			"Start"			=> 113,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Performing Rights Society with which the publisher is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
			"DefaultValue"	=> 0,
		]);

		$this->_addField('PROwnershipShare', [
			"Name"			=> "PR Ownership Share",
			"Start"			=> 116,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name/Title of the work.",
		]);

		$this->_addField('MRSociety', [
			"Name"			=> "MR Society",
			"Start"			=> 121,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Mechanical Rights Society with which the publisher is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
			"DefaultValue"	=> 0,
		]);

		$this->_addField('MROwnershipShare', [
			"Name"			=> "MR Ownership Share",
			"Start"			=> 124,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the publisher’s ownership of the mechanical rights to the work. This share does not define the percentage of the total royalty distributed for sales of CDs, Cassettes, etc. containing the work that will be collected by the publisher. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);

		$this->_addField('SRSociety', [
			"Name"			=> "SR Society",
			"Start"			=> 129,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Society with which the publisher is affiliated for administration of synchronization rights. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
			"DefaultValue"	=> 0,
		]);

		$this->_addField('SROwnershipShare', [
			"Name"			=> "SR Ownership Share",
			"Start"			=> 132,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the publisher’s ownership of the synch rights to the work. This share does not define the percentage of the total money distributed that will be collected by the publisher. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);


		//
		$this->_addField('SpecialAgreementsIndicator', [
			"Name"			=> "Special Agreements Indicator",
			"Start"			=> 137,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates publisher claiming reversionary rights. Note that this flag only applies to societies that recognize reversionary rights (for example, SOCAN).",
			"LookupTable"	=> "SpecialAgreementIndicator",
		]);

		$this->_addField('FirstRecordingRefusalIndicator', [
			"Name"			=> "First Recording Refusal Ind",
			"Start"			=> 138,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether the submitter has refused to give authority for the first recording. Note that this field is mandatory for registrations with the UK societies.",
		]);

		/* need for sequence validation? */
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 139,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with a blank",
			//"Value"			=> " ",
		]);


		// 2.0
		$this->_addField('PublisherIPIBaseNumber', [
			"Name"			=> "Publisher IPI Base Number",
			"Start"			=> 140,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this publisher",
			"LookupTable"	=> "PublisherIPIBaseNumber",
		]);
		$this->_addField('InternationalStandardAgreementCode', [
			"Name"			=> "International Standard Agreement Code",
			"Start"			=> 153,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The ISAC that has been assigned to the agreement under which this publisher share is to be administered.",
		]);
		$this->_addField('SocietyassignedAgreementNumber', [
			"Name"			=> "Society-assigned Agreement Number",
			"Start"			=> 167,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The agreement number assigned by the society of the sub-publisher.",
		]);

		// 2.1
		$this->_addField('AgreementType', [
			"Name"			=> "Agreement Type",
			"Start"			=> 181,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code defining the category of agreement. The values reside in the Agreement Type Table.Code defining the category of agreement. The values reside in the Agreement Type Table.",
			"LookupTable"	=> "AgreementType",
		]);
		$this->_addField('USALicenseIndicator', [
			"Name"			=> "USA License Ind",
			"Start"			=> 183,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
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
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['SPTRecords']);
	}
	public function createSPTRecord()
	{

		$SPT = $this->TransactionGroup->createDetailRecord('SPT', $this);
		$SPT->setSequenceNumber($this->countSPTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['SPTRecords'][] = $SPT;

		return $SPT;
	}

	public function countOPTRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['OPTRecords']);
	}
	public function createOPTRecord()
	{

		$OPT = $this->TransactionGroup->createDetailRecord('OPT', $this);
		$OPT->setSequenceNumber($this->countOPTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['OPTRecords'][] = $OPT;

		return $OPT;
	}
	
	public function createNPNRecord()
	{
		$NPN = $this->TransactionGroup->createDetailRecord('NPN', $this);

		$this->_data[Model::MODEL_TYPE_RECORD]['NPNRecord'] = $NPN;

		return $NPN;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPublisherSequenceNumber($value = null)
	{
		$this->_data['Fields']['PublisherSequenceNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data['Fields']['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->_data['Fields']['PublisherName']->setValue($value);
		return $this;
	}
	public function setPublisherUnknownIndicator($value = null)
	{
		$this->_data['Fields']['PublisherUnknownIndicator']->setValue($value);
		return $this;
	}
	public function setPublisherType($value = null)
	{
		$this->_data['Fields']['PublisherType']->setValue($value);
		return $this;
	}
	public function setTaxIDNumber($value = null)
	{
		$this->_data['Fields']['TaxIDNumber']->setValue($value);
		return $this;
	}
	public function setPublisherIPINameNumber($value = null)
	{
		$this->_data['Fields']['PublisherIPINameNumber']->setValue($value);
		return $this;
	}
	public function setSubmitterAgreementNumber($value = null)
	{
		$this->_data['Fields']['SubmitterAgreementNumber']->setValue($value);
		return $this;
	}
	public function setPRAffiliationSocietyNumber($value = null)
	{
		$this->_data['Fields']['PRAffiliationSocietyNumber']->setValue($value);
		return $this;
	}
	public function setPROwnershipShare($value = null)
	{
		$this->_data['Fields']['PROwnershipShare']->setValue($value);
		return $this;
	}
	public function setMRSociety($value = null)
	{
		$this->_data['Fields']['MRSociety']->setValue($value);
		return $this;
	}
	public function setMROwnershipShare($value = null)
	{
		$this->_data['Fields']['MROwnershipShare']->setValue($value);
		return $this;
	}
	public function setSRSociety($value = null)
	{
		$this->_data['Fields']['SRSociety']->setValue($value);
		return $this;
	}
	public function setSROwnershipShare($value = null)
	{
		$this->_data['Fields']['SROwnershipShare']->setValue($value);
		return $this;
	}
	public function setSpecialAgreementsIndicator($value = null)
	{
		$this->_data['Fields']['SpecialAgreementsIndicator']->setValue($value);
		return $this;
	}
	public function setFirstRecordingRefusalIndicator($value = null)
	{
		$this->_data['Fields']['FirstRecordingRefusalIndicator']->setValue($value);
		return $this;
	}
	public function setPublisherIPIBaseNumber($value = null)
	{
		$this->_data['Fields']['PublisherIPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setInternationalStandardAgreementCode($value = null)
	{
		$this->_data['Fields']['InternationalStandardAgreementCode']->setValue($value);
		return $this;
	}
	public function setSocietyassignedAgreementNumber($value = null)
	{
		$this->_data['Fields']['SocietyassignedAgreementNumber']->setValue($value);
		return $this;
	}
	public function setAgreementType($value = null)
	{
		$this->_data['Fields']['AgreementType']->setValue($value);
		return $this;
	}
	public function setUSALicenseIndicator($value = null)
	{
		$this->_data['Fields']['USALicenseIndicator']->setValue($value);
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPublisherSequenceNumber()
	{
		return $this->_data['Fields']['PublisherSequenceNumber']->getRawValue();
	}
	public function getInterestedPartyNumber()
	{
		return $this->_data['Fields']['InterestedPartyNumber']->getRawValue();
	}
	public function getPublisherName()
	{
		return $this->_data['Fields']['PublisherName']->getRawValue();
	}
	public function getPublisherUnknownIndicator()
	{
		return $this->_data['Fields']['PublisherUnknownIndicator']->getRawValue();
	}
	public function getPublisherType()
	{
		return $this->_data['Fields']['PublisherType']->getRawValue();
	}
	public function getTaxIDNumber()
	{
		return $this->_data['Fields']['TaxIDNumber']->getRawValue();
	}
	public function getPublisherIPINameNumber()
	{
		return $this->_data['Fields']['PublisherIPINameNumber']->getRawValue();
	}
	public function getSubmitterAgreementNumber()
	{
		return $this->_data['Fields']['SubmitterAgreementNumber']->getRawValue();
	}
	public function getPRAffiliationSocietyNumber()
	{
		return $this->_data['Fields']['PRAffiliationSocietyNumber']->getRawValue();
	}
	public function getPROwnershipShare()
	{
		return $this->_data['Fields']['PROwnershipShare']->getRawValue();
	}
	public function getMRSociety()
	{
		return $this->_data['Fields']['MRSociety']->getRawValue();
	}
	public function getMROwnershipShare()
	{
		return $this->_data['Fields']['MROwnershipShare']->getRawValue();
	}
	public function getSRSociety()
	{
		return $this->_data['Fields']['SRSociety']->getRawValue();
	}
	public function getSROwnershipShare()
	{
		return $this->_data['Fields']['SROwnershipShare']->getRawValue();
	}
	public function getSpecialAgreementsIndicator()
	{
		return $this->_data['Fields']['SpecialAgreementsIndicator']->getRawValue();
	}
	public function getFirstRecordingRefusalIndicator()
	{
		return $this->_data['Fields']['FirstRecordingRefusalIndicator']->getRawValue();
	}
	public function getPublisherIPIBaseNumber()
	{
		return $this->_data['Fields']['PublisherIPIBaseNumber']->getRawValue();
	}
	public function getInternationalStandardAgreementCode()
	{
		return $this->_data['Fields']['InternationalStandardAgreementCode']->getRawValue();
	}
	public function getSocietyassignedAgreementNumber()
	{
		return $this->_data['Fields']['SocietyassignedAgreementNumber']->getRawValue();
	}
	public function getAgreementType()
	{
		return $this->_data['Fields']['AgreementType']->getRawValue();
	}
	public function getUSALicenseIndicator()
	{
		return $this->_data['Fields']['USALicenseIndicator']->getRawValue();
	}
	


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	public function getFieldLevelValidationRules()
	{
		return $this->_data['FieldLevelValidationRules'];
	}
	
	public function setFieldLevelValidationRules()
	{


		// TODO: Validation suppression



	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}