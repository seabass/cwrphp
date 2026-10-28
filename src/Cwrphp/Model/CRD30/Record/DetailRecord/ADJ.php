<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * ADJ: Adjustment Detail Record (CRD 3.0 Rev5, 5.8). Belongs to an MWN transaction.
 */
final class ADJ extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('ADJ', $TransactionGroup, $Header);

		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record (validation rule C).",
		]);
		$this->_addField('OriginalReferenceIdentifier', [
			"Name"			=> "Original reference identifier",
			"Start"			=> 35,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Reference identifier of the original transaction being corrected; a single zero (\"0\") when not available.",
		]);
		$this->_addField('OriginalDistributionIdentifier', [
			"Name"			=> "Original distribution identifier",
			"Start"			=> 50,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Distribution identifier of the original payment. Mandatory for debits.",
		]);
		$this->_addField('OriginalInterestedPartyNumber', [
			"Name"			=> "Original interested party number",
			"Start"			=> 60,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique identifier of the interested party (right owner) as previously reported by the submitter.",
		]);
		$this->_addField('OriginalIPName', [
			"Name"			=> "Original IP name",
			"Start"			=> 71,
			"Size"			=> 90,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the interested party as previously reported by the submitter.",
		]);
		$this->_addField('OriginalIPFirstName', [
			"Name"			=> "Original IP first name",
			"Start"			=> 161,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the interested party as previously reported by the submitter.",
		]);
		$this->_addField('IncorrectShareNumerator', [
			"Name"			=> "Incorrect share numerator",
			"Start"			=> 206,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Numerator of the incorrectly reported share.",
		]);
		$this->_addField('IncorrectShareDenominator', [
			"Name"			=> "Incorrect share denominator",
			"Start"			=> 211,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Denominator of the incorrectly reported share.",
		]);
		$this->_addField('IncorrectSharePercentage', [
			"Name"			=> "Incorrect share percentage",
			"Start"			=> 216,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Percentage of the incorrectly reported share.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('CorrectShareNumerator', [
			"Name"			=> "Correct share numerator",
			"Start"			=> 224,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Numerator of the correct share.",
		]);
		$this->_addField('CorrectShareDenominator', [
			"Name"			=> "Correct share denominator",
			"Start"			=> 229,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Denominator of the correct share.",
		]);
		$this->_addField('CorrectSharePercentage', [
			"Name"			=> "Correct share percentage",
			"Start"			=> 234,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Percentage of the correct share.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('AdjustmentReasonCode', [
			"Name"			=> "Adjustment reason code",
			"Start"			=> 242,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code indicating the reason for the adjustment (Adjustment Reason table).",
			"LookupTable"	=> "CRD30\\AdjustmentReason",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('AdjustmentReasonCommentary', [
			"Name"			=> "Adjustment reason commentary",
			"Start"			=> 244,
			"Size"			=> 80,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Additional comments relating to the reason for the adjustment.",
		]);
		$this->_addField('AdjustmentReferenceNumber', [
			"Name"			=> "Adjustment reference number",
			"Start"			=> 324,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A number or code assigned to the adjustment by the submitter to be used in all subsequent communication regarding the adjustment.",
		]);
		$this->_addField('AdjustmentAmount', [
			"Name"			=> "Adjustment amount",
			"Start"			=> 354,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount of the adjustment.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('AdjustmentAmountSign', [
			"Name"			=> "Adjustment amount sign",
			"Start"			=> 372,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the adjustment amount: \"+\" (positive) for a credit, or \"-\" (negative) for a debit.",
		]);
		$this->_addField('OriginalDistributionCategoryType', [
			"Name"			=> "Original distribution category type",
			"Start"			=> 373,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Source of use generating royalties in the original distribution data (for adjustments to \"E\", \"F\" or \"M\" file payments).",
			"LookupTable"	=> "CRD30\\DistributionCategory",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('OriginalContainerIdentifier', [
			"Name"			=> "Original container identifier",
			"Start"			=> 375,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The recorded product (RPI) or audio-visual program (API) identifier.",
		]);
		$this->_addField('AdjustmentCurrency', [
			"Name"			=> "Adjustment currency",
			"Start"			=> 395,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The currency code of the adjustment amount. If omitted the SDN currency is assumed.",
			"LookupTable"	=> "CRD30\\Currency",
		]);
		$this->_addField('OriginalExploitationSourceIdentifier', [
			"Name"			=> "Original exploitation source identifier",
			"Start"			=> 398,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique identifier assigned to the source by the remitting society (ESI-4); recommended when the original reference identifier is 0.",
		]);

		return $this;
	}

	public function getMWN(): MWN
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setReferenceIdentifier($value = null)
	{
		$this->field('ReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setOriginalReferenceIdentifier($value = null)
	{
		$this->field('OriginalReferenceIdentifier')->setValue($value);
		return $this;
	}
	public function setOriginalDistributionIdentifier($value = null)
	{
		$this->field('OriginalDistributionIdentifier')->setValue($value);
		return $this;
	}
	public function setOriginalInterestedPartyNumber($value = null)
	{
		$this->field('OriginalInterestedPartyNumber')->setValue($value);
		return $this;
	}
	public function setOriginalIPName($value = null)
	{
		$this->field('OriginalIPName')->setValue($value);
		return $this;
	}
	public function setOriginalIPFirstName($value = null)
	{
		$this->field('OriginalIPFirstName')->setValue($value);
		return $this;
	}
	public function setIncorrectShareNumerator($value = null)
	{
		$this->field('IncorrectShareNumerator')->setValue($value);
		return $this;
	}
	public function setIncorrectShareDenominator($value = null)
	{
		$this->field('IncorrectShareDenominator')->setValue($value);
		return $this;
	}
	public function setIncorrectSharePercentage($value = null)
	{
		$this->field('IncorrectSharePercentage')->setValue($value);
		return $this;
	}
	public function setCorrectShareNumerator($value = null)
	{
		$this->field('CorrectShareNumerator')->setValue($value);
		return $this;
	}
	public function setCorrectShareDenominator($value = null)
	{
		$this->field('CorrectShareDenominator')->setValue($value);
		return $this;
	}
	public function setCorrectSharePercentage($value = null)
	{
		$this->field('CorrectSharePercentage')->setValue($value);
		return $this;
	}
	public function setAdjustmentReasonCode($value = null)
	{
		$this->field('AdjustmentReasonCode')->setValue($value);
		return $this;
	}
	public function setAdjustmentReasonCommentary($value = null)
	{
		$this->field('AdjustmentReasonCommentary')->setValue($value);
		return $this;
	}
	public function setAdjustmentReferenceNumber($value = null)
	{
		$this->field('AdjustmentReferenceNumber')->setValue($value);
		return $this;
	}
	public function setAdjustmentAmount($value = null)
	{
		$this->field('AdjustmentAmount')->setValue($value);
		return $this;
	}
	public function setAdjustmentAmountSign($value = null)
	{
		$this->field('AdjustmentAmountSign')->setValue($value);
		return $this;
	}
	public function setOriginalDistributionCategoryType($value = null)
	{
		$this->field('OriginalDistributionCategoryType')->setValue($value);
		return $this;
	}
	public function setOriginalContainerIdentifier($value = null)
	{
		$this->field('OriginalContainerIdentifier')->setValue($value);
		return $this;
	}
	public function setAdjustmentCurrency($value = null)
	{
		$this->field('AdjustmentCurrency')->setValue($value);
		return $this;
	}
	public function setOriginalExploitationSourceIdentifier($value = null)
	{
		$this->field('OriginalExploitationSourceIdentifier')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getReferenceIdentifier()
	{
		return $this->field('ReferenceIdentifier')->getRawValue();
	}
	public function getOriginalReferenceIdentifier()
	{
		return $this->field('OriginalReferenceIdentifier')->getRawValue();
	}
	public function getOriginalDistributionIdentifier()
	{
		return $this->field('OriginalDistributionIdentifier')->getRawValue();
	}
	public function getOriginalInterestedPartyNumber()
	{
		return $this->field('OriginalInterestedPartyNumber')->getRawValue();
	}
	public function getOriginalIPName()
	{
		return $this->field('OriginalIPName')->getRawValue();
	}
	public function getOriginalIPFirstName()
	{
		return $this->field('OriginalIPFirstName')->getRawValue();
	}
	public function getIncorrectShareNumerator()
	{
		return $this->field('IncorrectShareNumerator')->getRawValue();
	}
	public function getIncorrectShareDenominator()
	{
		return $this->field('IncorrectShareDenominator')->getRawValue();
	}
	public function getIncorrectSharePercentage()
	{
		return $this->field('IncorrectSharePercentage')->getRawValue();
	}
	public function getCorrectShareNumerator()
	{
		return $this->field('CorrectShareNumerator')->getRawValue();
	}
	public function getCorrectShareDenominator()
	{
		return $this->field('CorrectShareDenominator')->getRawValue();
	}
	public function getCorrectSharePercentage()
	{
		return $this->field('CorrectSharePercentage')->getRawValue();
	}
	public function getAdjustmentReasonCode()
	{
		return $this->field('AdjustmentReasonCode')->getRawValue();
	}
	public function getAdjustmentReasonCommentary()
	{
		return $this->field('AdjustmentReasonCommentary')->getRawValue();
	}
	public function getAdjustmentReferenceNumber()
	{
		return $this->field('AdjustmentReferenceNumber')->getRawValue();
	}
	public function getAdjustmentAmount()
	{
		return $this->field('AdjustmentAmount')->getRawValue();
	}
	public function getAdjustmentAmountSign()
	{
		return $this->field('AdjustmentAmountSign')->getRawValue();
	}
	public function getOriginalDistributionCategoryType()
	{
		return $this->field('OriginalDistributionCategoryType')->getRawValue();
	}
	public function getOriginalContainerIdentifier()
	{
		return $this->field('OriginalContainerIdentifier')->getRawValue();
	}
	public function getAdjustmentCurrency()
	{
		return $this->field('AdjustmentCurrency')->getRawValue();
	}
	public function getOriginalExploitationSourceIdentifier()
	{
		return $this->field('OriginalExploitationSourceIdentifier')->getRawValue();
	}
}
