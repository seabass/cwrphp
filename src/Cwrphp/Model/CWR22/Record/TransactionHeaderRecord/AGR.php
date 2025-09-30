<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\TransactionHeaderRecord;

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

final class AGR extends \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	public function __construct(\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup)
	{
		parent::__construct('AGR');

		$this->TransactionGroup = $TransactionGroup;

		// Create Records and Structures (in order of export)
		$this->_addRecord('AGRRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());
		$this->_addRecord('TERRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();


		$this->_addField('SubmitterAgreementNumber', [
			"Name"			=> "Submitter Agreement Number",
			"Start"			=> 20,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the agreement number unique to the submitter under which this publisher has acquired the rights to this work.",
		]);
		$this->_addField('InternationalStandardAgreementCode', [
			"Name"			=> "International Standard Agreement Code",
			"Start"			=> 34,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The ISAC that has been assigned to the agreement under which this publisher share is to be administered.",
		]);
		$this->_addField('AgreementType', [
			"Name"			=> "Agreement Type",
			"Start"			=> 48,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code defining the category of agreement. The values reside in the Agreement Type Table.",
			"LookupTable"	=> "AgreementType",
		]);
		$this->_addField('AgreementDateStart', [
			"Name"			=> "Agreement Date Start",
			"Start"			=> 50,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date on which the transfer of rights to the acquiring party becomes effective. This field is mandatory.",
		]);
		$this->_addField('AgreementDateEnd', [
			"Name"			=> "Agreement Date End",
			"Start"			=> 58,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The date on which the transfer of rights to the acquiring party ceases except for the agreed provisions concerning entitlements such as a collection.",
		]);
		$this->_addField('RetentionDateEnd', [
			"Name"			=> "Retention Date End",
			"Start"			=> 66,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The end date of the retention period. This date supersedes the function of the Agreement End Date when a retention period is part of the agreement. The Retention End Date must be equal to or later than the Agreement End Date.",
		]);


		$this->_addField('PriorRoyaltyStatus', [
			"Name"			=> "Prior Royalty Status",
			"Start"			=> 74,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			//"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC, // bad documentation
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether or not the acquiring party is entitled to collect monies that were accrued before the Agreement Start Date of this agreement but not yet distributed by the societies. Possible values are: <N>one, or <A>ll, or <D>ate (the latter indicating a date is entered in Prior Royalty Start Date).",
			"LookupTable"	=> "PriorRoyaltyStatus",
		]);
		$this->_addField('PriorRoyaltyStartDate', [
			"Name"			=> "Prior Royalty Start Date",
			"Start"			=> 75,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Date before the Agreement Start Date of this agreement from which royalties are accrued to which the acquiring party is entitled to collect monies not yet distributed by societies. This date must be entered if and only if the Prior Royalty Status is 'D'ate.",
		]);
		$this->_addField('PostTermCollectionStatus', [
			"Name"			=> "Post-term Collection Status",
			"Start"			=> 83,
			"Size"			=> 1,
			//"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC, // bad documentation
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number assigned to the work by the publisher submitting or receiving the file. This number must be unique for the publisher.",
			"LookupTable"	=> "PostTermCollectionStatus",
		]);
		$this->_addField('PostTermCollectionEndDate', [
			"Name"			=> "Post-term Collection End Date",
			"Start"			=> 84,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The date until which the acquiring party is entitled to collect monies that were accrued before the Retention End Date (if it exists), or else the Agreement End Date but not yet distributed by the societies. This date must be after the Retention End Date (if it exists), or else the Agreement End Date. This date must be entered if and only if the Post-term Collection Status is 'D'ate.",
		]);
		$this->_addField('DateOfSignatureOfAgreement', [
			"Name"			=> "Date of Signature of Agreement",
			"Start"			=> 92,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The date when the written form of the agreement (the contract) was signed.",
		]);
		$this->_addField('NumberOfWorks', [
			"Name"			=> "Number of Works",
			"Start"			=> 100,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number of works registered subject to this agreement specific to this file.",
		]);
		$this->_addField('SalesAndManufactureClause', [
			"Name"			=> "Sales / Manufacture Clause Date",
			"Start"			=> 105,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Original copyright date of the work.",
			"LookupTable"	=> "FilesManufactureClause",
		]);
		$this->_addField('CopyrightNumber', [
			"Name"			=> "Copyright Number",
			"Start"			=> 115,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Original copyright number of the work.",
		]);
		$this->_addField('SharesChange', [
			"Name"			=> "Shares change",
			"Start"			=> 106,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If the shares for the writer interest can change as a result of sub-publication or similar reason, set this field to “Y”. Default is “N”.",
		]);
		$this->_addField('AdvanceGiven', [
			"Name"			=> "Advance Given",
			"Start"			=> 107,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If there is an advance paid for this agreement, set this field to “Y”. Default is “N”.",
		]);
		$this->_addField('SocietyAssignedAgreementNumber', [
			"Name"			=> "Society-assigned Agreement Number",
			"Start"			=> 108,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The agreement number assigned by the society of the sub-publisher. This is generally not known when the AGR is submitted but can be supplied by the societies in the ACK transaction.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countIPARecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['IPARecords']);
	}
	public function createIPARecord()
	{
		$IPA = $this->TransactionGroup->createDetailRecord('IPA', $this);
		$IPA->setTransactionSequenceNumber($this->countIPARecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['IPARecords'][] = $IPA;
		return $IPA;
	}


	public function countTERRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['TERRecords']);
	}
	public function createTERRecord()
	{
		$TER = $this->TransactionGroup->createDetailRecord('TER', $this);
		$TER->setTransactionSequenceNumber($this->countTERRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['TERRecords'][] = $TER;
		return $TER;
	}




	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSubmitterAgreementNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterAgreementNumber']->setValue($value);
		return $this;
	}
	public function setInternationalStandardAgreementCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InternationalStandardAgreementCode']->setValue($value);
		return $this;
	}
	public function setAgreementType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AgreementType']->setValue($value);
		return $this;
	}
	public function setAgreementDateStart($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AgreementDateStart']->setValue($value);
		return $this;
	}
	public function setAgreementDateEnd($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AgreementDateEnd']->setValue($value);
		return $this;
	}
	public function setRetentionDateEnd($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RetentionDateEnd']->setValue($value);
		return $this;
	}
	public function setPriorRoyaltyStatus($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PriorRoyaltyStatus']->setValue($value);
		return $this;
	}
	public function setPriorRoyaltyStartDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PriorRoyaltyStartDate']->setValue($value);
		return $this;
	}
	public function setPostTermCollectionStatus($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PostTermCollectionStatus']->setValue($value);
		return $this;
	}
	public function setPostTermCollectionEndDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PostTermCollectionEndDate']->setValue($value);
		return $this;
	}
	public function setDateOfSignatureOfAgreement($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['DateOfSignatureOfAgreement']->setValue($value);
		return $this;
	}
	public function setNumberOfWorks($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['NumberOfWorks']->setValue($value);
		return $this;
	}
	public function setSalesAndManufactureClause($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SalesAndManufactureClause']->setValue($value);
		return $this;
	}
	public function setCopyrightNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CopyrightNumber']->setValue($value);
		return $this;
	}
	public function setSharesChange($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SharesChange']->setValue($value);
		return $this;
	}
	public function setAdvanceGiven($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AdvanceGiven']->setValue($value);
		return $this;
	}
	public function setSocietyAssignedAgreementNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SocietyAssignedAgreementNumber']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getSubmitterAgreementNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterAgreementNumber']->getRawValue();
	}
	public function getInternationalStandardAgreementCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InternationalStandardAgreementCode']->getRawValue();
	}
	public function getAgreementType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AgreementType']->getRawValue();
	}
	public function getAgreementDateStart()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AgreementDateStart']->getRawValue();
	}
	public function getAgreementDateEnd()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AgreementDateEnd']->getRawValue();
	}
	public function getRetentionDateEnd()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RetentionDateEnd']->getRawValue();
	}
	public function getPriorRoyaltyStatus()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PriorRoyaltyStatus']->getRawValue();
	}
	public function getPriorRoyaltyStartDate()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PriorRoyaltyStartDate']->getRawValue();
	}
	public function getPostTermCollectionStatus()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PostTermCollectionStatus']->getRawValue();
	}
	public function getPostTermCollectionEndDate()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PostTermCollectionEndDate']->getRawValue();
	}
	public function getDateOfSignatureOfAgreement()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['DateOfSignatureOfAgreement']->getRawValue();
	}
	public function getNumberOfWorks()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['NumberOfWorks']->getRawValue();
	}
	public function getSalesAndManufactureClause()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SalesAndManufactureClause']->getRawValue();
	}
	public function getCopyrightNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CopyrightNumber']->getRawValue();
	}
	public function getSharesChange()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SharesChange']->getRawValue();
	}
	public function getAdvanceGiven()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AdvanceGiven']->getRawValue();
	}
	public function getSocietyAssignedAgreementNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SocietyAssignedAgreementNumber']->getRawValue();
	}



	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{

		/**
		 * 1. Submitter Agreement Number must be entered and must be unique within the submitter’s database. (TR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "SubmitterAgreementNumber",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Submitter Agreement Number must be entered and must be unique within the submitter’s database. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 2. The International Standard Agreement Code must, if entered, be a valid code. (FR - default to spaces)
		 */


		/**
		 * 3. Agreement Type must be entered and must be a valid entry in the Agreement Type Table. (TR)
		 */
		$LookupProcessor_AgreementType = new LookupProcessor('AgreementType');
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "AgreementType",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Agreement Type must be entered and must be a valid entry in the Agreement Type Table. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_AgreementType->getDataKeys()),
			),
		]);


		/**
		 * 4. The Agreement Start Date must be a valid date. (TR)
		 */


		/**
		 * 5. The Agreement Start Date must be entered for all agreement types. (TR)
		 */
		$this->addFieldLevelValidationRule(5, [
			"FieldName"		=> "AgreementDateStart",
			"ErrorLevel"	=> "TR",
			"Description"	=> "The Agreement Start Date must be entered for all agreement types. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 6. If entered, the Agreement End Date must be a valid date. (TR)
		 */


		/**
		 * 7. If entered, the Retention End Date must be a valid date equal to or later than the Agreement End Date. (TR)
		 */


		/**
		 * 8. Prior Royalty Status must be entered, and must be “N” for none, or “A” for all, or “D” for date. (TR)
		 */
		$LookupProcessor_PriorRoyaltyStatus = new LookupProcessor('PriorRoyaltyStatus');
		$this->addFieldLevelValidationRule(8, [
			"FieldName"		=> "PriorRoyaltyStatus",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Prior Royalty Status must be entered, and must be “N” for none, or “A” for all, or “D” for date. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_PriorRoyaltyStatus->getDataKeys()),
			),
		]);


		/**
		 * 9. If the Prior Royalty Status is “D”, the Prior Royalty Start Date must be entered and must be earlier than the Agreement Start Date. (TR)
		 */
		if($this->getPriorRoyaltyStatus() == 'D')
		{
			$this->addFieldLevelValidationRule(9, [
				"FieldName"		=> "PriorRoyaltyStartDate",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If the Prior Royalty Status is “D”, the Prior Royalty Start Date must be entered and must be earlier than the Agreement Start Date. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		}


		/**
		 * 10. If the Prior Royalty Status is “N” or “A”, the Prior Royalty Start Date must not be entered. (TR)
		 */
		if(in_array($this->getPriorRoyaltyStatus(), ['N', 'A']))
		{
			$this->addFieldLevelValidationRule(9, [
				"FieldName"		=> "PriorRoyaltyStartDate",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If the Prior Royalty Status is “N” or “A”, the Prior Royalty Start Date must not be entered. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Not(new Rules\NotBlank()),
				),
			]);
		}


		/**
		 * 11. If Prior Royalty Start Date is entered, it must be a valid date. (TR).
		 */


		/**
		 * 12. If Prior Royalty Start Date is entered, Prior Royalty Status must be “D”. (TR)
		 */
		if($this->getPriorRoyaltyStartDate())
		{
			$this->addFieldLevelValidationRule(9, [
				"FieldName"		=> "PriorRoyaltyStatus",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If Prior Royalty Start Date is entered, Prior Royalty Status must be “D”. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals('D'),
				),
			]);
		}


		/**
		 * 13. If entered, the Post-term Collection End Date must be a valid date and must be after the Retention End Date (if it exists), or else the Agreement End Date. (TR)
		 */


		/**
		 * 14. If Post-Term Collection Status is “D”, the Post-term Collection End-Date must be entered. (TR)
		 */


		/**
		 * 15. If Post-Term Collection Status is “N” or “O”, the Post-term Collection End-Date must not be entered. (TR)
		 */


		/**
		 * 16. Post-term Collection Status must be entered, and must be “N” for no or “O” for open-ended or “D” for date. (TR)
		 */


		/**
		 * 17. If Post-Term Collection End Date is entered, Post-term Collection Status must be “D”. (TR)
		 */
		if($this->getPostTermCollectionEndDate())
		{
			$this->addFieldLevelValidationRule(17, [
				"FieldName"		=> "PostTermCollectionStatus",
				"ErrorLevel"	=> "TR",
				"Description"	=> "If Post-Term Collection End Date is entered, Post-term Collection Status must be “D”. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals('D'),
				),
			]);
		}


		/**
		 * 18. If entered, the Date of Signature of Agreement must be a valid date. (FR- default to zeros)
		 */


		/**
		 * 19. If entered, the Sales/Manufacture Clause must be “S” or “M”. (FR- default to space)
		 */
		$LookupProcessor_SalesManufactureClause = new LookupProcessor('SalesManufactureClause');
		$this->addFieldLevelValidationRule(19, [
			"FieldName"		=> "SalesManufactureClause",
			"ErrorLevel"	=> "TR",
			"Description"	=> "If entered, the Sales/Manufacture Clause must be “S” or “M”. (FR- default to space)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In($LookupProcessor_SalesManufactureClause->getDataKeys()),
			),
		]);


		/**
		 * 20. The Sales/Manufacture Clause must be entered for Agreement Type “OS” or “PS”. (TR)
		 */
		if(in_array($this->getAgreementType(), ['OS', 'PS']))
		{
			$this->addFieldLevelValidationRule(19, [
				"FieldName"		=> "SalesManufactureClause",
				"ErrorLevel"	=> "TR",
				"Description"	=> "The Sales/Manufacture Clause must be entered for Agreement Type “OS” or “PS”. (TR)",
				"Rules"			=> new Rules\AnyOf(
					new Rules\NotBlank(),
				),
			]);
		}


		/**
		 * 21. Number of works must be numeric and greater than zero. (TR)
		 */
		$this->addFieldLevelValidationRule(21, [
			"FieldName"		=> "NumberOfWorks",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Number of works must be numeric and greater than zero. (TR)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\GreaterThan(0),
			),
		]);


		/**
		 * 22. If Shares change is entered, it must be “Y” or “N”. (FR - default to “N”)
		 */
		$this->addFieldLevelValidationRule(22, [
			"FieldName"		=> "PriorRoyaltyStatus",
			"ErrorLevel"	=> "TR",
			"Description"	=> "If Shares change is entered, it must be “Y” or “N”. (FR - default to “N”)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In(['Y', 'N']),
			),
		]);



		/**
		 * 23. If Advance Given is entered, it must be “Y” or “N”. (FR - default to “N”)
		 */
		$this->addFieldLevelValidationRule(23, [
			"FieldName"		=> "AdvanceGiven",
			"ErrorLevel"	=> "TR",
			"Description"	=> "If Advance Given is entered, it must be “Y” or “N”. (FR - default to “N”)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\In(['Y', 'N']),
			),
		]);


		/**
		 * 24. Edit has been removed.
		 */




	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
