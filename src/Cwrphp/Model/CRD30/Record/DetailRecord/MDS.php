<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\MWN;

/**
 * MDS: Musical Work Distribution Status Detail Record (CRD 3.0 Rev5, 5.3). Belongs to an MWN transaction.
 */
final class MDS extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, MWN $Header)
	{
		parent::__construct('MDS', $TransactionGroup, $Header);

		$this->_addField('MDSIdentifier', [
			"Name"			=> "MDS Identifier",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "MDS (Musical Work Distribution Status) identifier within the musical work. First MDS receives 1 and is incremented by 1 for each following MDS record within a MWN transaction.",
		]);
		$this->_addField('TypeOfShareStructure', [
			"Name"			=> "Type of share structure",
			"Start"			=> 23,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the presence of interested party records in the musical work: 1 = all right owners are individually identified, 2 = some, but not all, right owners are individually identified, 0 = unknown.",
		]);
		$this->_addField('PaymentRuleIndicator', [
			"Name"			=> "Payment rule indicator",
			"Start"			=> 24,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Used to indicate which (if any) CISAC Rule was invoked for this payment to this sharer. W = Warsaw, R = Rome, or blank.",
		]);
		$this->_addField('WorkStatusStartDate', [
			"Name"			=> "Work Status start date",
			"Start"			=> 25,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date this distribution work status is valid from for the specified territories and rights; empty if earlier than the start of the distribution period as per SDN-6.",
		]);
		$this->_addField('WorkStatusEndDate', [
			"Name"			=> "Work Status end date",
			"Start"			=> 33,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date this distribution work status is valid till for the specified territories and rights; empty if later than the end of the distribution period as per SDN-7.",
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
	public function setMDSIdentifier($value = null)
	{
		$this->field('MDSIdentifier')->setValue($value);
		return $this;
	}
	public function setTypeOfShareStructure($value = null)
	{
		$this->field('TypeOfShareStructure')->setValue($value);
		return $this;
	}
	public function setPaymentRuleIndicator($value = null)
	{
		$this->field('PaymentRuleIndicator')->setValue($value);
		return $this;
	}
	public function setWorkStatusStartDate($value = null)
	{
		$this->field('WorkStatusStartDate')->setValue($value);
		return $this;
	}
	public function setWorkStatusEndDate($value = null)
	{
		$this->field('WorkStatusEndDate')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getMDSIdentifier()
	{
		return $this->field('MDSIdentifier')->getRawValue();
	}
	public function getTypeOfShareStructure()
	{
		return $this->field('TypeOfShareStructure')->getRawValue();
	}
	public function getPaymentRuleIndicator()
	{
		return $this->field('PaymentRuleIndicator')->getRawValue();
	}
	public function getWorkStatusStartDate()
	{
		return $this->field('WorkStatusStartDate')->getRawValue();
	}
	public function getWorkStatusEndDate()
	{
		return $this->field('WorkStatusEndDate')->getRawValue();
	}
}
