<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

abstract class SWR_or_OWR extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		$SWR_or_OWR,
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		// SPU_or_OPU must be in ['SWR', 'OWR']
		parent::__construct($SWR_or_OWR);

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create Records and Structures (in order of export)
		$this->_addRecord('NWNRecord', null);
		if ($SWR_or_OWR == 'SWR') {
			$this->_addRecord('SWTRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());
		}
		if ($SWR_or_OWR == 'OWR') {
			$this->_addRecord('OWTRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());
		}
		$this->_addRecord('PWRRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());



		// Create DataElements
		$this->addPrefixData();

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher. This field is required for record type SPU and optional for record type OPU.",
		]);

		$this->_addField('WriterLastName', [
			"Name"			=> "Writer Last Name",
			"Start"			=> 29,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The last name of this writer. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name. This field is required for record type SWR and optional for record type OWR.",
		]);
		$this->_addField('WriterFirstName', [
			"Name"			=> "Writer First Name",
			"Start"			=> 74,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer along with all qualifying and middle names.",
		]);

		$this->_addField('WriterUnknownIndicator', [
			"Name"			=> "Writer Unknown Indicatora",
			"Start"			=> 104,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates if the name of this writer is unknown. Note that this field must be left blank for SWR records. For OWR records, this field must be set to “Y” if the Writer Last Name is blank.",
		]);


		$this->_addField('WriterDesignationCode', [
			"Name"			=> "Writer Designation Code",
			"Start"			=> 105,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Code defining the role the writer played in the composition of the work. These values reside in the Writer Designation Table. This field is required for record type SWR and optional for record type OWR.",
			"LookupTable"	=> "WriterDesignationCode",
		]);

		$this->_addField('TaxIDNumber', [
			"Name"			=> "Tax ID #",
			"Start"			=> 107,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The number used to identify this writer for domestic tax reporting.",
		]);

		$this->_addField('WriterIPINameNumber', [
			"Name"			=> "Writer IPI Name #",
			"Start"			=> 116,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The IPI Name # assigned to this writer.",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
		]);


		$this->_addField('PRAffiliationSocietyNumber', [
			"Name"			=> "PR Affiliation Society #",
			"Start"			=> 127,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Performing Rights Society with which the writer is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
			"LookupNumeric"	=> true,
		]);

		$this->_addField('PROwnershipShare', [
			"Name"			=> "PR Ownership Share",
			"Start"			=> 130,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the writer’s ownership of the performance rights to the work. Within an individual SWR record, this value can range from 0 to 100.0. Note that writers both own and collect the performing right interest.",
		]);

		$this->_addField('MRSociety', [
			"Name"			=> "MR Society",
			"Start"			=> 135,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Mechanical Rights Society with which the writer is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
			"LookupNumeric"	=> true,
			"DefaultValue"	=> 0,
		]);

		$this->_addField('MROwnershipShare', [
			"Name"			=> "MR Ownership Share",
			"Start"			=> 138,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the writer’s ownership of the mechanical rights to the work. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);

		$this->_addField('SRSociety', [
			"Name"			=> "SR Society",
			"Start"			=> 143,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the Mechanical Rights Society with which the writer is affiliated. These values reside on the Society Code Table.",
			"LookupTable"	=> "SocietyCode",
			"LookupNumeric"	=> true,
			"DefaultValue"	=> 0,
		]);

		$this->_addField('SROwnershipShare', [
			"Name"			=> "SR Ownership Share",
			"Start"			=> 146,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the writer’s ownership of the synchronization rights to the work. Within an individual SPU record, this value can range from 0 to 100.0.",
		]);


		$this->_addField('ReversionaryIndicator', [
			"Name"			=> "Reversionary Indicator",
			"Start"			=> 151,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates writer involved in the claim. Note that this flag only applies to societies that recognize reversionary rights (for example, SOCAN).",
		]);

		$this->_addField('FirstRecordingRefusalIndicator', [
			"Name"			=> "First Recording Refusal Ind",
			"Start"			=> 152,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether the submitter has refused to give authority for the first recording. Note that this field is mandatory for registrations with the UK societies.",
		]);


		$this->_addField('WorkForHireIndicator', [
			"Name"			=> "Work For Hire Indicator",
			"Start"			=> 153,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether or not this work was written for hire.",
		]);

		/* need for sequence validation? */
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 154,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with a blank",
			"Value"			=> " ",
		]);

		// 2.0
		$this->_addField('WriterIPIBaseNumber', [
			"Name"			=> "Writer IPI Base Number",
			"Start"			=> 155,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addField('PersonalNumber', [
			"Name"			=> "Personal Number",
			"Start"			=> 168,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The personal number assigned to this writer in the country of residence (e.g. Scandinavian personal number).",
		]);

		// 2.1
		$this->_addField('USALicenseIndicator', [
			"Name"			=> "USA License Ind",
			"Start"			=> 180,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates that rights flow through SESAC/BMI/ASCAP/AMRA in the US.",
			"LookupTable"	=> "USALicenseIndicator",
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
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['SWTRecords']);
	}
	public function createSWTRecord()
	{

		$SWT = $this->TransactionGroup->createDetailRecord('SWT', $this);
		$SWT->setSequenceNumber($this->countSWTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['SWTRecords'][] = $SWT;

		return $SWT;
	}

	public function countOWTRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['OWTRecords']);
	}
	public function createOWTRecord()
	{

		$OWT = $this->TransactionGroup->createDetailRecord('OWT', $this);
		$OWT->setSequenceNumber($this->countOWTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['OWTRecords'][] = $OWT;

		return $OWT;
	}

	public function createNWNRecord()
	{
		$NWN = $this->TransactionGroup->createDetailRecord('NWN', $this);

		$this->_data[Model::MODEL_TYPE_RECORD]['NWNRecord'] = $NWN;

		return $NWN;
	}


	public function countPWRRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['PWRRecords']);
	}
	public function createPWRRecord()
	{

		$PWR = $this->TransactionGroup->createDetailRecord('PWR', $this);

		$this->_data[Model::MODEL_TYPE_RECORD]['PWRRecords'][] = $PWR;

		return $PWR;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setWriterLastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterLastName']->setValue($value);
		return $this;
	}
	public function setWriterFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterFirstName']->setValue($value);
		return $this;
	}
	public function setWriterUnknownIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterUnknownIndicator']->setValue($value);
		return $this;
	}
	public function setWriterDesignationCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterDesignationCode']->setValue($value);
		return $this;
	}
	public function setTaxIDNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TaxIDNumber']->setValue($value);
		return $this;
	}
	public function setWriterIPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterIPINameNumber']->setValue($value);
		return $this;
	}
	public function setPRAffiliationSocietyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PRAffiliationSocietyNumber']->setValue($value);
		return $this;
	}
	public function setPROwnershipShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PROwnershipShare']->setValue($value);
		return $this;
	}
	public function setMRSociety($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MRSociety']->setValue($value);
		return $this;
	}
	public function setMROwnershipShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MROwnershipShare']->setValue($value);
		return $this;
	}
	public function setSRSociety($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SRSociety']->setValue($value);
		return $this;
	}
	public function setSROwnershipShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SROwnershipShare']->setValue($value);
		return $this;
	}
	public function setReversionaryIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ReversionaryIndicator']->setValue($value);
		return $this;
	}
	public function setFirstRecordingRefusalIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['FirstRecordingRefusalIndicator']->setValue($value);
		return $this;
	}
	public function setWorkForHireIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WorkForHireIndicator']->setValue($value);
		return $this;
	}



	public function setWriterIPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WriterIPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setPersonalNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PersonalNumber']->setValue($value);
		return $this;
	}
	public function setUSALicenseIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['USALicenseIndicator']->setValue($value);
		return $this;
	}

	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getWriterLastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterLastName']->getRawValue();
	}
	public function getWriterFirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterFirstName']->getRawValue();
	}
	public function getWriterUnknownIndicator($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterUnknownIndicator']->getRawValue();
	}
	public function getWriterDesignationCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterDesignationCode']->getRawValue();
	}
	public function getTaxIDNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TaxIDNumber']->getRawValue();
	}
	public function getWriterIPINameNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterIPINameNumber']->getRawValue();
	}
	public function getPRAffiliationSocietyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PRAffiliationSocietyNumber']->getRawValue();
	}
	public function getPROwnershipShare($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PROwnershipShare']->getRawValue();
	}
	public function getMRSociety($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MRSociety']->getRawValue();
	}
	public function getMROwnershipShare($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MROwnershipShare']->getRawValue();
	}
	public function getSRSociety($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SRSociety']->getRawValue();
	}
	public function getSROwnershipShare($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SROwnershipShare']->getRawValue();
	}
	public function getReversionaryIndicator($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ReversionaryIndicator']->getRawValue();
	}
	public function getFirstRecordingRefusalIndicator($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['FirstRecordingRefusalIndicator']->getRawValue();
	}
	public function getWorkForHireIndicator($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WorkForHireIndicator']->getRawValue();
	}



	public function getWriterIPIBaseNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WriterIPIBaseNumber']->getRawValue();
	}
	public function getPersonalNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PersonalNumber']->getRawValue();
	}
	public function getUSALicenseIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['USALicenseIndicator']->getRawValue();
	}

	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{


		// TODO: Validation suppression



	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
