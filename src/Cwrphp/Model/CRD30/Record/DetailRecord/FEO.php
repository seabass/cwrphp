<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * FEO: Fees in Error Notification to Original Society Detail Record (CRD 3.0 Rev5, 5.9). Belongs to an MWN transaction.
 */
final class FEO extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('FEO', $TransactionGroup, $Header);

		$this->_addField('ReferenceIdentifier', [
			"Name"			=> "Reference identifier",
			"Start"			=> 20,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier of this record (validation rule C).",
		]);
		$this->_addField('DistributionCategoryType', [
			"Name"			=> "Distribution Category Type",
			"Start"			=> 35,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Source of use generating royalties, e.g. radio, TV, cinema, sound carriers.",
			"LookupTable"	=> "CRD30\\DistributionCategory",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('FeeInErrorReasonCode', [
			"Name"			=> "Fee in Error reason code",
			"Start"			=> 37,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code representing the reason for the fee in error by the submitter of the report (Receiving Society) to the Original Society (Returned Royalty Reason table).",
			"LookupTable"	=> "CRD30\\ReturnedRoyaltyReason",
		]);
		$this->_addField('TypeOfRightCategory', [
			"Name"			=> "Type of right category",
			"Start"			=> 40,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The type of right associated with the original payment: PER, MEC, BOT or SYN.",
			"LookupTable"	=> "CRD30\\TypeOfRightCategory",
		]);
		$this->_addField('OriginalReferenceIdentifier', [
			"Name"			=> "Original reference identifier",
			"Start"			=> 43,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Reference identifier of the original transaction detail record from the Original Society that caused this Fee in Error.",
		]);
		$this->_addField('OriginalDistributionIdentifier', [
			"Name"			=> "Original distribution identifier",
			"Start"			=> 58,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Identifier of the Original Society's distribution that remitted the payment.",
		]);
		$this->_addField('OriginalAdjustmentIndicator', [
			"Name"			=> "Original adjustment indicator",
			"Start"			=> 68,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether the Original Society's original payment was the result of an adjustment.",
		]);
		$this->_addField('FullShareIndicator', [
			"Name"			=> "Full share indicator",
			"Start"			=> 69,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether the full share is being returned.",
		]);
		$this->_addField('OriginalAmount', [
			"Name"			=> "Original amount",
			"Start"			=> 70,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Amount received in the original payment from the Original Society. Required if full share is being returned.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('OriginalAmountSign', [
			"Name"			=> "Original amount sign",
			"Start"			=> 88,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\"). Required if the original amount is populated.",
		]);
		$this->_addField('FeeInErrorAmount', [
			"Name"			=> "Fee in Error amount",
			"Start"			=> 89,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Amount received from the Original Society that was in error.",
			"Decimals"		=> self::DECIMALS_AMOUNT,
		]);
		$this->_addField('FeeInErrorAmountSign', [
			"Name"			=> "Fee in Error amount sign",
			"Start"			=> 107,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Sign of the preceding amount (\"+\" or \"-\").",
		]);
		$this->_addField('OriginalSocietyWorkIdentifier', [
			"Name"			=> "Original society work identifier",
			"Start"			=> 108,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Identifier of the musical work as allocated by the Original Society as originally reported.",
		]);
		$this->_addField('OriginalWorkTitle', [
			"Name"			=> "Original work title",
			"Start"			=> 122,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Title of the musical work as originally reported.",
		]);
		$this->_addField('ISWC', [
			"Name"			=> "ISWC",
			"Start"			=> 182,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "ISWC number of the resolved work.",
		]);
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 193,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Filler added to preserve the overall record length while adjusting the size of the ISWC field.",
		]);
		$this->_addField('ISRC', [
			"Name"			=> "ISRC",
			"Start"			=> 195,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "ISRC number of the resolved work.",
		]);
		$this->_addField('OriginalSocietyAVWorkIdentifier', [
			"Name"			=> "Original society AV work identifier",
			"Start"			=> 207,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Unique identifier assigned to the audiovisual work by the Original Society and as originally reported.",
		]);
		$this->_addField('OriginalAVWorkTitle', [
			"Name"			=> "Original AV work title",
			"Start"			=> 222,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title of the audiovisual work as originally reported by the Original Society.",
		]);
		$this->_addField('OriginalInterestedPartyNumber', [
			"Name"			=> "Original interested party number",
			"Start"			=> 282,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the interested party (right owner) by the Original Society as originally reported.",
		]);
		$this->_addField('OriginalIPName', [
			"Name"			=> "Original IP name",
			"Start"			=> 293,
			"Size"			=> 90,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name of the interested party, as originally reported by the Original Society.",
		]);
		$this->_addField('OriginalIPFirstName', [
			"Name"			=> "Original IP first name",
			"Start"			=> 383,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the interested party, as originally reported by the Original Society.",
		]);
		$this->_addField('OriginalShareNumerator', [
			"Name"			=> "Original share numerator",
			"Start"			=> 428,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Originally reported share numerator.",
		]);
		$this->_addField('OriginalShareDenominator', [
			"Name"			=> "Original share denominator",
			"Start"			=> 433,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Originally reported share denominator.",
		]);
		$this->_addField('OriginalSharePercentage', [
			"Name"			=> "Original share percentage",
			"Start"			=> 438,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Originally reported share as a percentage, if the share was expressed as a percentage.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('OriginalIPRole', [
			"Name"			=> "Original IP role",
			"Start"			=> 446,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Interested party's role in the musical work as originally reported by the Original Society.",
		]);
		$this->_addField('ResolvedIPSociety', [
			"Name"			=> "Resolved IP society",
			"Start"			=> 448,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "CISAC code for the society to which the resolved interested party (right owner) is affiliated if the Intended Society is known; 099 if unknown.",
			"LookupTable"	=> "CRD30\\SocietyCode",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('ResolvedIPNameNumber', [
			"Name"			=> "Resolved IP-NAME-NUMBER",
			"Start"			=> 451,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "IP-NAME-NUMBER of the interested party as identified by the submitter of the report (Receiving Society) if the Intended Society is known.",
		]);
		$this->_addField('ResolvedIPName', [
			"Name"			=> "Resolved IP name",
			"Start"			=> 462,
			"Size"			=> 90,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Name of the interested party as identified by the submitter of the report (Receiving Society) if the Intended Society is not 099.",
		]);
		$this->_addField('ResolvedIPFirstName', [
			"Name"			=> "Resolved IP first name",
			"Start"			=> 552,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the interested party as identified by the submitter of the report (Receiving Society) if the Intended Society is not 099.",
		]);
		$this->_addField('ReturnedShareNumerator', [
			"Name"			=> "Returned share numerator",
			"Start"			=> 597,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Returned share numerator.",
		]);
		$this->_addField('ReturnedShareDenominator', [
			"Name"			=> "Returned share denominator",
			"Start"			=> 602,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Returned share denominator.",
		]);
		$this->_addField('ReturnedSharePercentage', [
			"Name"			=> "Returned share percentage",
			"Start"			=> 607,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Returned share as a percentage.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('Currency', [
			"Name"			=> "Currency",
			"Start"			=> 615,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code identifying the currency of the amount from the Original Society as indicated in the CRD file.",
			"LookupTable"	=> "CRD30\\Currency",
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
	public function setDistributionCategoryType($value = null)
	{
		$this->field('DistributionCategoryType')->setValue($value);
		return $this;
	}
	public function setFeeInErrorReasonCode($value = null)
	{
		$this->field('FeeInErrorReasonCode')->setValue($value);
		return $this;
	}
	public function setTypeOfRightCategory($value = null)
	{
		$this->field('TypeOfRightCategory')->setValue($value);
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
	public function setOriginalAdjustmentIndicator($value = null)
	{
		$this->field('OriginalAdjustmentIndicator')->setValue($value);
		return $this;
	}
	public function setFullShareIndicator($value = null)
	{
		$this->field('FullShareIndicator')->setValue($value);
		return $this;
	}
	public function setOriginalAmount($value = null)
	{
		$this->field('OriginalAmount')->setValue($value);
		return $this;
	}
	public function setOriginalAmountSign($value = null)
	{
		$this->field('OriginalAmountSign')->setValue($value);
		return $this;
	}
	public function setFeeInErrorAmount($value = null)
	{
		$this->field('FeeInErrorAmount')->setValue($value);
		return $this;
	}
	public function setFeeInErrorAmountSign($value = null)
	{
		$this->field('FeeInErrorAmountSign')->setValue($value);
		return $this;
	}
	public function setOriginalSocietyWorkIdentifier($value = null)
	{
		$this->field('OriginalSocietyWorkIdentifier')->setValue($value);
		return $this;
	}
	public function setOriginalWorkTitle($value = null)
	{
		$this->field('OriginalWorkTitle')->setValue($value);
		return $this;
	}
	public function setISWC($value = null)
	{
		$this->field('ISWC')->setValue($value);
		return $this;
	}
	public function setFiller($value = null)
	{
		$this->field('Filler')->setValue($value);
		return $this;
	}
	public function setISRC($value = null)
	{
		$this->field('ISRC')->setValue($value);
		return $this;
	}
	public function setOriginalSocietyAVWorkIdentifier($value = null)
	{
		$this->field('OriginalSocietyAVWorkIdentifier')->setValue($value);
		return $this;
	}
	public function setOriginalAVWorkTitle($value = null)
	{
		$this->field('OriginalAVWorkTitle')->setValue($value);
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
	public function setOriginalShareNumerator($value = null)
	{
		$this->field('OriginalShareNumerator')->setValue($value);
		return $this;
	}
	public function setOriginalShareDenominator($value = null)
	{
		$this->field('OriginalShareDenominator')->setValue($value);
		return $this;
	}
	public function setOriginalSharePercentage($value = null)
	{
		$this->field('OriginalSharePercentage')->setValue($value);
		return $this;
	}
	public function setOriginalIPRole($value = null)
	{
		$this->field('OriginalIPRole')->setValue($value);
		return $this;
	}
	public function setResolvedIPSociety($value = null)
	{
		$this->field('ResolvedIPSociety')->setValue($value);
		return $this;
	}
	public function setResolvedIPNameNumber($value = null)
	{
		$this->field('ResolvedIPNameNumber')->setValue($value);
		return $this;
	}
	public function setResolvedIPName($value = null)
	{
		$this->field('ResolvedIPName')->setValue($value);
		return $this;
	}
	public function setResolvedIPFirstName($value = null)
	{
		$this->field('ResolvedIPFirstName')->setValue($value);
		return $this;
	}
	public function setReturnedShareNumerator($value = null)
	{
		$this->field('ReturnedShareNumerator')->setValue($value);
		return $this;
	}
	public function setReturnedShareDenominator($value = null)
	{
		$this->field('ReturnedShareDenominator')->setValue($value);
		return $this;
	}
	public function setReturnedSharePercentage($value = null)
	{
		$this->field('ReturnedSharePercentage')->setValue($value);
		return $this;
	}
	public function setCurrency($value = null)
	{
		$this->field('Currency')->setValue($value);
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
	public function getDistributionCategoryType()
	{
		return $this->field('DistributionCategoryType')->getRawValue();
	}
	public function getFeeInErrorReasonCode()
	{
		return $this->field('FeeInErrorReasonCode')->getRawValue();
	}
	public function getTypeOfRightCategory()
	{
		return $this->field('TypeOfRightCategory')->getRawValue();
	}
	public function getOriginalReferenceIdentifier()
	{
		return $this->field('OriginalReferenceIdentifier')->getRawValue();
	}
	public function getOriginalDistributionIdentifier()
	{
		return $this->field('OriginalDistributionIdentifier')->getRawValue();
	}
	public function getOriginalAdjustmentIndicator()
	{
		return $this->field('OriginalAdjustmentIndicator')->getRawValue();
	}
	public function getFullShareIndicator()
	{
		return $this->field('FullShareIndicator')->getRawValue();
	}
	public function getOriginalAmount()
	{
		return $this->field('OriginalAmount')->getRawValue();
	}
	public function getOriginalAmountSign()
	{
		return $this->field('OriginalAmountSign')->getRawValue();
	}
	public function getFeeInErrorAmount()
	{
		return $this->field('FeeInErrorAmount')->getRawValue();
	}
	public function getFeeInErrorAmountSign()
	{
		return $this->field('FeeInErrorAmountSign')->getRawValue();
	}
	public function getOriginalSocietyWorkIdentifier()
	{
		return $this->field('OriginalSocietyWorkIdentifier')->getRawValue();
	}
	public function getOriginalWorkTitle()
	{
		return $this->field('OriginalWorkTitle')->getRawValue();
	}
	public function getISWC()
	{
		return $this->field('ISWC')->getRawValue();
	}
	public function getFiller()
	{
		return $this->field('Filler')->getRawValue();
	}
	public function getISRC()
	{
		return $this->field('ISRC')->getRawValue();
	}
	public function getOriginalSocietyAVWorkIdentifier()
	{
		return $this->field('OriginalSocietyAVWorkIdentifier')->getRawValue();
	}
	public function getOriginalAVWorkTitle()
	{
		return $this->field('OriginalAVWorkTitle')->getRawValue();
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
	public function getOriginalShareNumerator()
	{
		return $this->field('OriginalShareNumerator')->getRawValue();
	}
	public function getOriginalShareDenominator()
	{
		return $this->field('OriginalShareDenominator')->getRawValue();
	}
	public function getOriginalSharePercentage()
	{
		return $this->field('OriginalSharePercentage')->getRawValue();
	}
	public function getOriginalIPRole()
	{
		return $this->field('OriginalIPRole')->getRawValue();
	}
	public function getResolvedIPSociety()
	{
		return $this->field('ResolvedIPSociety')->getRawValue();
	}
	public function getResolvedIPNameNumber()
	{
		return $this->field('ResolvedIPNameNumber')->getRawValue();
	}
	public function getResolvedIPName()
	{
		return $this->field('ResolvedIPName')->getRawValue();
	}
	public function getResolvedIPFirstName()
	{
		return $this->field('ResolvedIPFirstName')->getRawValue();
	}
	public function getReturnedShareNumerator()
	{
		return $this->field('ReturnedShareNumerator')->getRawValue();
	}
	public function getReturnedShareDenominator()
	{
		return $this->field('ReturnedShareDenominator')->getRawValue();
	}
	public function getReturnedSharePercentage()
	{
		return $this->field('ReturnedSharePercentage')->getRawValue();
	}
	public function getCurrency()
	{
		return $this->field('Currency')->getRawValue();
	}
}
