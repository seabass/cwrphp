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

abstract class SPU_or_OPU extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		string $SPU_or_OPU,
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct($SPU_or_OPU);

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create Records and Structures (in order of export)
		$this->_addRecord('NPNRecord', null);
		$this->_addRecord('SPTRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());
		$this->_addRecord('OPTRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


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
			"LookupNumeric"	=> true,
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
			"LookupNumeric"	=> true,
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
			"LookupNumeric"	=> true,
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
			"LookupNumeric"	=> true,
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
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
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
			"Size"			=> 2,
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
		$NPN->setPublisherSequenceNumber($this->getPublisherSequenceNumber());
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
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherSequenceNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherName']->setValue($value);
		return $this;
	}
	public function setPublisherUnknownIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherUnknownIndicator']->setValue($value);
		return $this;
	}
	public function setPublisherType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherType']->setValue($value);
		return $this;
	}
	public function setTaxIDNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TaxIDNumber']->setValue($value);
		return $this;
	}
	public function setPublisherIPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherIPINameNumber']->setValue($value);
		return $this;
	}
	public function setSubmitterAgreementNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterAgreementNumber']->setValue($value);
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
	public function setSpecialAgreementsIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SpecialAgreementsIndicator']->setValue($value);
		return $this;
	}
	public function setFirstRecordingRefusalIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['FirstRecordingRefusalIndicator']->setValue($value);
		return $this;
	}
	public function setPublisherIPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherIPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setInternationalStandardAgreementCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InternationalStandardAgreementCode']->setValue($value);
		return $this;
	}
	public function setSocietyassignedAgreementNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SocietyassignedAgreementNumber']->setValue($value);
		return $this;
	}
	public function setAgreementType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AgreementType']->setValue($value);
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
	public function getPublisherSequenceNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherSequenceNumber']->getRawValue();
	}
	public function getInterestedPartyNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getPublisherName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherName']->getRawValue();
	}
	public function getPublisherUnknownIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherUnknownIndicator']->getRawValue();
	}
	public function getPublisherType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherType']->getRawValue();
	}
	public function getTaxIDNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TaxIDNumber']->getRawValue();
	}
	public function getPublisherIPINameNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherIPINameNumber']->getRawValue();
	}
	public function getSubmitterAgreementNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterAgreementNumber']->getRawValue();
	}
	public function getPRAffiliationSocietyNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PRAffiliationSocietyNumber']->getRawValue();
	}
	public function getPROwnershipShare()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PROwnershipShare']->getRawValue();
	}
	public function getMRSociety()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MRSociety']->getRawValue();
	}
	public function getMROwnershipShare()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MROwnershipShare']->getRawValue();
	}
	public function getSRSociety()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SRSociety']->getRawValue();
	}
	public function getSROwnershipShare()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SROwnershipShare']->getRawValue();
	}
	public function getSpecialAgreementsIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SpecialAgreementsIndicator']->getRawValue();
	}
	public function getFirstRecordingRefusalIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['FirstRecordingRefusalIndicator']->getRawValue();
	}
	public function getPublisherIPIBaseNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PublisherIPIBaseNumber']->getRawValue();
	}
	public function getInternationalStandardAgreementCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InternationalStandardAgreementCode']->getRawValue();
	}
	public function getSocietyassignedAgreementNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SocietyassignedAgreementNumber']->getRawValue();
	}
	public function getAgreementType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AgreementType']->getRawValue();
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
		/*
		 * 1. Publisher Sequence # must be entered. The first publisher chain on a work must have Publisher Sequence # set to 1. Each subsequent publisher chain must be set to the Publisher Sequence # of the prior publisher chain incremented by 1. (TR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "PublisherSequenceNumber",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Publisher Sequence # must be entered. The first publisher chain on a work must have Publisher Sequence # set to 1. Each subsequent publisher chain must be set to the Publisher Sequence # of the prior publisher chain incremented by 1. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);



		/*
		 * 2. If Record Type is equal to SPU, Interested Party # must be entered. (TR)
		 */
		if($this->getRecordType() == 'SPU')
		{
			$this->addFieldLevelValidationRule(2, [
				"FieldName"		=> "InterestedPartyNumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "2. If Record Type is equal to SPU, Interested Party # must be entered. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		}



		/*
		 * 3. Submitters must ensure that the Interested Party # is unique within their system for both current and past controlled parties. (TR)
		 */



		/*
		 * 4. If Record Type is equal to SPU or Publisher Unknown Indicator is not equal to “Y”, Publisher Name must be entered. (TR)
		 */
		if($this->getRecordType() == 'SPU' || $this->getPublisherUnknownIndicator === 'Y')
		{
			$this->addFieldLevelValidationRule(4, [
				"FieldName"		=> "PublisherName",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If Record Type is equal to SPU or Publisher Unknown Indicator is not equal to “Y”, Publisher Name must be entered. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		}



		/*
		 * 3. Submitters must ensure that the Interested Party # is unique within their system for both current and past controlled parties. (TR)



		/*
		 * 5. If Record Type is equal to SPU, Publisher Type must be entered. (TR)
		 */
		if($this->getRecordType() == 'SPU')
		{
			$this->addFieldLevelValidationRule(5, [
				"FieldName"		=> "PublisherType",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If Record Type is equal to SPU, Publisher Type must be entered. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		}



		/*
		 * 6. If Publisher Type is entered in an SPU record, it must match an entry in the Publisher Type table. (TR)
		 */



		/*
		 * 7. If Record Type is equal to SPU, Publisher Unknown Indicator must be blank. (TR)
		 */
		if($this->getRecordType() == 'SPU')
		{
			$this->addFieldLevelValidationRule(6, [
				"FieldName"		=> "PublisherType",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If Record Type is equal to SPU, Publisher Unknown Indicator must be blank. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Not(new Rules\NotBlank()),
				),
			]);
		}



		/*
		 * 8. If Record Type is equal to OPU and Publisher Unknown Indicator is entered, it must be equal to “Y” or “N” (FR - default to “N”)
		 */
		if($this->getRecordType() == 'OPU')
		{
			$this->addFieldLevelValidationRule(4, [
				"FieldName"		=> "PublisherUnknownIndicator",
				"ErrorLevel"	=> "FR",
				"Description"	=> "If Record Type is equal to OPU and Publisher Unknown Indicator is entered, it must be equal to “Y” or “N” (FR - default to “N”)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\In(['Y','N']),
					new Rules\Optional(),
				),
			]);
		}



		/*
		 * 9. If Record Type is equal to OPU and Publisher Unknown Indicator is equal to “Y”, Publisher Name must be blank. (FR - default Publisher Unknown Indicator to “N”)
		 */



		/*
		 * 10. If Publisher IPI Name # is entered, it must match a publisher entry in the IPI database. (FR – default to blank)
		 */
		if($this->getPublisherIPINameNumber())
		{
			$LookupProcessor_CharacterSet = new LookupProcessor('PublisherIpi');
			$this->addFieldLevelValidationRule(10, [
				"FieldName"		=> "PublisherIPINameNumber",
				"ErrorLevel"	=> "FR",
				"Description"	=> "If Publisher IPI Name # is entered, it must match a publisher entry in the IPI database. (FR – default to blank)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\In($LookupProcessor_CharacterSet->getDataKeys()),
				),
			]);
		}



		/*
		 * 11. If Submitter Agreement Number is entered, it must match the identifier for an agreement on file with the society of the acquiring party or it must match an identifier in the AGR transaction. (FR - default to spaces)
		 */



		/*
		 * 12. If entered, PR Affiliation Society # must match an entry in the Society Code table. (FR – default to spaces)
		 */



		/*
		 * 13. PR Ownership Share must be numeric. The value must also be between 00000 (0%) and 05000 (50.00%). Note that the decimal point on this field is implied and should not be present within the field. (TR)
		 */
		$this->addFieldLevelValidationRule(13, [
			"FieldName"		=> "PRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "PR Ownership Share must be numeric. The value must also be between 00000 (0%) and 05000 (50.00%). Note that the decimal point on this field is implied and should not be present within the field. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,5000),
			),
		]);



		/*
		 * 14. Edit has been removed.
		 */



		/*
		 * 15. If entered, MR Affiliation Society # must match an entry in the Society Code table (FR – default to spaces)
		 */



		/*
		 * 16. MR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%). Note that the decimal point on this field is implied and should not be present within the field. (TR)
		 */
		$this->addFieldLevelValidationRule(16, [
			"FieldName"		=> "MRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "MR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%). Note that the decimal point on this field is implied and should not be present within the field. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);



		/*
		 * 17. If entered, SR Affiliation Society # must match an entry in the Society Code table. (FR – default to spaces)
		 */



		/*
		 * 18. SR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%). Note that the decimal point on this field is implied and should not be present within the field. (TR)
		 */
		$this->addFieldLevelValidationRule(18, [
			"FieldName"		=> "SRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "SR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%). Note that the decimal point on this field is implied and should not be present within the field. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);



		/*
		 * 19. All ownership shares must be equal to 0 if Publisher Type is not equal to “E” or “AQ” (i.e. only Original Publishers can have ownership shares greater than zero). (TR)
		 */
		if(!in_array($this->getPublisherType(), ['E', 'AQ']))
		{
			$this->addFieldLevelValidationRule(19.1, [
				"FieldName"		=> "PRCollectionShare",
				"ErrorLevel"	=> "TR",
				"Description"	=> "All ownership shares must be equal to 0 if Publisher Type is not equal to “E” or “AQ” (i.e. only Original Publishers can have ownership shares greater than zero). (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Intval(),
					new Rules\Equals(0),
				),
			]);
			$this->addFieldLevelValidationRule(19.2, [
				"FieldName"		=> "MRCollectionShare",
				"ErrorLevel"	=> "TR",
				"Description"	=> "All ownership shares must be equal to 0 if Publisher Type is not equal to “E” or “AQ” (i.e. only Original Publishers can have ownership shares greater than zero). (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Intval(),
					new Rules\Equals(0),
				),
			]);
			$this->addFieldLevelValidationRule(19.2, [
				"FieldName"		=> "SRCollectionShare",
				"ErrorLevel"	=> "TR",
				"Description"	=> "All ownership shares must be equal to 0 if Publisher Type is not equal to “E” or “AQ” (i.e. only Original Publishers can have ownership shares greater than zero). (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Intval(),
					new Rules\Equals(0),
				),
			]);
		}


		/*
		 * 20. If entered, Special Agreement Indicator must match an entry in the Special Agreement Indicator table. (FR - default to spaces)
		 */



		/*
		 * 21. If entered, First Recording Refusal Ind must be equal to Y or N. (FR - default to spaces)
		 */
		$this->addFieldLevelValidationRule(21, [
			"FieldName"		=> "FirstRecordingRefusalIndicator",
			"ErrorLevel"	=> "FR",
			"Description"	=> "If entered, First Recording Refusal Ind must be equal to Y or N. (FR - default to spaces)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In(['Y','N']),
			),
		]);



		/*
		 * 22. Edit has been removed.
		 */



		/*
		 * 23. If entered, Tax ID must be numeric. (FR - default to zeros)
		 */
		$this->addFieldLevelValidationRule(23, [
			"FieldName"		=> "TaxIDNumber",
			"ErrorLevel"	=> "FR",
			"Description"	=> "If entered, Tax ID must be numeric. (FR - default to zeros)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
			),
		]);



		/*
		 * 24. If Publisher IPI Base Number is entered, it must match an entry in the IPI database. (FR)
		 */



		/*
		 * 25. If International Standard Agreement Code is entered, it must match an entry in the international agreements database. (FR - default to spaces).
		 */



		/*
		 * 26. If Society-Assigned Agreement Number is entered, it must match the identifier for an agreement on file with the society of the acquiring publisher. (FR - default to spaces)
		 */



		/*
		 * 27. If Record Type is “OPU”, Special Agreements Indicator can only be “L” or blank. (FR - default to space)
		 */
		if($this->getRecordType() == 'OPU') {
			$this->addFieldLevelValidationRule(21, [
				"FieldName"		=> "SpecialAgreementIndicator",
				"ErrorLevel"	=> "FR",
				"Description"	=> "If Record Type is “OPU”, Special Agreements Indicator can only be “L” or blank. (FR - default to space)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\Equals('L'),
				),
			]);
		}



		/*
		 * 28. If Record type is “OPU”, and Publisher type is invalid or missing, default to “E”. (FR - default to “E”)
		 */
		if($this->getRecordType() == 'OPU') {
			$this->addFieldLevelValidationRule(21, [
				"FieldName"		=> "PublisherType",
				"ErrorLevel"	=> "FR",
				"Description"	=> "If Record type is “OPU”, and Publisher type is invalid or missing, default to “E”. (FR - default to “E”)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\Equals('E'),
				),
			]);
		}



		/*
		 * 29. If the Publisher Name matches the name of a society in the Society Code table, and the Publisher IPI Name # is missing or invalid, then the registration is invalid. (TR)
		 */



		/*
		 * 30. If Agreement Type is entered, it must match an entry in the Agreement Type table. (FR)
		 */
		$LookupProcessor_AgreementType = new LookupProcessor('AgreementType');
		$this->addFieldLevelValidationRule(30, [
			"FieldName"		=> "AgreementType",
			"ErrorLevel"	=> "FR",
			"Description"	=> "If Agreement Type is entered, it must match an entry in the Agreement Type table. (FR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_AgreementType->getDataKeys()),
			),
		]);



		/*
		 * 31. If USA License Ind is entered, it must match a value in the USA License Indicator table. (FR)
		 */
		$LookupProcessor_USALicenseIndicator = new LookupProcessor('USALicenseIndicator');
		$this->addFieldLevelValidationRule(31, [
			"FieldName"		=> "USALicenseIndicator",
			"ErrorLevel"	=> "FR",
			"Description"	=> "If USA License Ind is entered, it must match a value in the USA License Indicator table. (FR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_AgreementType->getDataKeys()),
			),
		]);



		/*
		 * 32. If the role code is ‘AQ’, this SPU record must follow an SPU record with a role code of ‘E’. (TR)
		 */
		if($this->getPublisherType() == 'AQ')
		{
			$this->addFieldLevelValidationRule(21, [
				"FieldName"		=> "PublisherType",
				"ErrorLevel"	=> "FR",
				"Description"	=> "If Record type is “OPU”, and Publisher type is invalid or missing, default to “E”. (FR - default to “E”)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\Equals('E'),
				),
			]);
		}



		/*
		 * 33. For registrations to GEMA only - If Agreement Type is equal to “PS”, the Submitter Agreement Number must be entered and must match an entry in a corresponding AGR-record. (TR - GEMA only)
		 */
		// TODO: Bumping to receiver-specific validation rules



		/*
		 * 34. For registrations to GEMA only – If Record Type is equal to “SPU” and Publisher Type is equal to “SE”, an Agreement Type must be entered. (TR – GEMA only).
		 */
		// TODO: Bumping to receiver-specific validation rules



		/*
		 * 35. Edit has been removed.
		 */



		/*
		 * 36. Edit has been replaced
		 */



		/*
		 * 37. If entered, Publisher Name must contain only valid ASCII characters from within the “Names” section of the allowed CIS character set (TR)
		 */



		/*
		 * 38. For registrations to SACEM only – If Record Type is equal to “SPU” and Publisher Type is equal to “SE”, an Agreement Type must be entered. All SPU records for final Sub-Publishers in the FR must supply pre-notified Society-assigned Agreement Number. (TR – SACEM only).
		 */
		// TODO: Bumping to receiver-specific validation rules



		/*
		 * 39. Edit Replaced (see 46)
		 */



		/*
		 * 40. If Record Type is equal to SPU and is the collecting publisher the Publisher IPI Name Number must be entered. (TR)
		 */
		if($this->getRecordType() == 'SPU')
			// TODO: extra conditional for collection shares > 0
		{
			$this->addFieldLevelValidationRule(40, [
				"FieldName"		=> "PublisherIPINameNumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If Record Type is equal to SPU and is the collecting publisher the Publisher IPI Name Number must be entered. (TR)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\Equals('E'),
				),
			]);
		}



		/*
		 * 41. For registrations to Societies requiring Society Assigned Agreement Numbers only: A Society Assigned Agreement Number must be provided missing on SPU (TR)
		 */



		/*
		 * 42. For registrations to Societies requiring Society Assigned Agreement Numbers only:– The provided Society Assigned Agreement Number must be not represent a terminated agreement (TR)
		 */



		/*
		 * 43. For registrations to Societies requiring Society Assigned Agreement Numbers only: The provided Society Assigned Agreement Number must exist in the Society system (TR)
		 */



		/*
		 * 44. For registrations to Societies requiring Society Assigned Agreement Numbers only:– The claimed territory on the provided Society Assigned Agreement Number must be included in the agreement on file at the Society (TR)
		 */



		/*
		 * 45. For registrations to ICE Societies only – The Society Assigned Agreement Number must refer to the quoted combination of Submitter, Assignor and Agreement number on SPU on transaction (TR – ICE only) For registrations to SACEM only: The IPI-name-number provided for the Original Publisher SPU must be equal to the assignor IPI-name-number for the agreement represented by the first 7 characters of the Society Provided Agreement Number.
		 */
		// TODO: Bumping to receiver-specific validation rules



		/*
		 * 46. For registrations to SACEM only: The IPI-name-number provided for the Sub-Publisher SPU must be equal to the assignee IPI-name-number for the agreement represented by the last 7 characters of the Society Provided Agreement Number.
		 */
		// TODO: Bumping to receiver-specific validation rules




	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
