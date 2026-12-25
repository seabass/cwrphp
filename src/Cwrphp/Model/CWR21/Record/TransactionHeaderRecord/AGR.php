<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\TransactionHeaderRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR21\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class AGR extends \Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord
{
	use PrefixHeader;

	public function __construct(\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup)
	{
		parent::__construct('AGR');

		$this->TransactionGroup = $TransactionGroup;

		// Create Records and Structures (in order of export)
		$this->_addRecord('IPARecords', new \Cwrphp\Model\CWR21\GenericDataStructure\Collection());
		$this->_addRecord('TERRecords', new \Cwrphp\Model\CWR21\GenericDataStructure\Collection());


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
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Original copyright date of the work.",
			"LookupTable"	=> "FilesManufactureClause",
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
	 * VALIDATION (CWR 2.1 Rev8, 4.1 AGR)
	 * ==============================================
	 */
	/** @return \Cwrphp\Model\CWR21\Record\DetailRecord\IPA[] */
	public function getIPARecords(): array
	{
		return $this->getDetailRecordsOfType('IPA');
	}

	/** @return \Cwrphp\Model\CWR21\Record\DetailRecord\TER[] */
	public function getTERRecords(): array
	{
		return $this->getDetailRecordsOfType('TER');
	}

	public function edits(): array
	{
		$date = fn(string $key) => fn(AGR $r) => $r->field($key)->getRawValue();
		$isDate = fn($v) => $v instanceof \DateTimeInterface;

		return [
			Edit::field(1, 'SubmitterAgreementNumber')->tr()
				->describe("Submitter Agreement Number must be entered and must be unique within the submitter's database.")
				->mustBeEntered(),

			Edit::field(2, 'InternationalStandardAgreementCode')->fr()->default(null)
				->describe('The International Standard Agreement Code must, if entered, be a valid code.')
				->when(fn(AGR $r) => !$r->field('InternationalStandardAgreementCode')->isEmpty())
				->external('international agreements database'),

			Edit::field(3, 'AgreementType')->tr()
				->describe('Agreement Type must be entered and must be a valid entry in the Agreement Type Table.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(4, 'AgreementDateStart')->tr()
				->describe('The Agreement Start Date must be a valid date.')
				->mustBeValidDate(),

			Edit::field(5, 'AgreementDateStart')->tr()
				->describe('The Agreement Start Date must be entered for all agreement types.')
				->mustBeEntered(),

			Edit::field(6, 'AgreementDateEnd')->tr()
				->describe('If entered, the Agreement End Date must be a valid date.')
				->mustBeValidDate(),

			Edit::field(7, 'RetentionDateEnd')->tr()
				->describe('If entered, the Retention End Date must be a valid date equal to or later than the Agreement End Date.')
				->mustBeValidDate()
				->check(function (AGR $r) use ($date, $isDate) {
					$retention = $date('RetentionDateEnd')($r);
					$end = $date('AgreementDateEnd')($r);
					return !$isDate($retention) || !$isDate($end) || $retention >= $end;
				}),

			Edit::field(8, 'PriorRoyaltyStatus')->tr()
				->describe('Prior Royalty Status must be entered, and must be "N" for none, or "A" for all, or "D" for date.')
				->mustBeEntered()->mustBeIn(['N', 'A', 'D']),

			Edit::field(9, 'PriorRoyaltyStartDate')->tr()
				->describe('If the Prior Royalty Status is "D", the Prior Royalty Start Date must be entered and must be earlier than the Agreement Start Date.')
				->when(fn(AGR $r) => $r->field('PriorRoyaltyStatus')->getRawValue() === 'D')
				->mustBeEntered()
				->check(function (AGR $r) use ($date, $isDate) {
					$prior = $date('PriorRoyaltyStartDate')($r);
					$start = $date('AgreementDateStart')($r);
					return !$isDate($prior) || !$isDate($start) || $prior < $start;
				}),

			Edit::field(10, 'PriorRoyaltyStartDate')->tr()
				->describe('If the Prior Royalty Status is "N" or "A", the Prior Royalty Start Date must not be entered.')
				->when(fn(AGR $r) => in_array($r->field('PriorRoyaltyStatus')->getRawValue(), ['N', 'A'], true))
				->mustBeBlank(),

			Edit::field(11, 'PriorRoyaltyStartDate')->tr()
				->describe('If Prior Royalty Start Date is entered, it must be a valid date.')
				->mustBeValidDate(),

			Edit::field(12, 'PriorRoyaltyStatus')->tr()
				->describe('If Prior Royalty Start Date is entered, Prior Royalty Status must be "D".')
				->when(fn(AGR $r) => !$r->field('PriorRoyaltyStartDate')->isEmpty())
				->mustEqual('D'),

			Edit::field(13, 'PostTermCollectionEndDate')->tr()
				->describe('If entered, the Post-term Collection End Date must be a valid date and must be after the Retention End Date (if it exists), or else the Agreement End Date.')
				->mustBeValidDate()
				->check(function (AGR $r) use ($date, $isDate) {
					$post = $date('PostTermCollectionEndDate')($r);
					if (!$isDate($post)) {
						return true;
					}
					$reference = $isDate($date('RetentionDateEnd')($r)) ? $date('RetentionDateEnd')($r) : $date('AgreementDateEnd')($r);
					return !$isDate($reference) || $post > $reference;
				}),

			Edit::field(14, 'PostTermCollectionEndDate')->tr()
				->describe('If Post-Term Collection Status is "D", the Post-term Collection End-Date must be entered.')
				->when(fn(AGR $r) => $r->field('PostTermCollectionStatus')->getRawValue() === 'D')
				->mustBeEntered(),

			Edit::field(15, 'PostTermCollectionEndDate')->tr()
				->describe('If Post-Term Collection Status is "N" or "O", the Post-term Collection End-Date must not be entered.')
				->when(fn(AGR $r) => in_array($r->field('PostTermCollectionStatus')->getRawValue(), ['N', 'O'], true))
				->mustBeBlank(),

			Edit::field(16, 'PostTermCollectionStatus')->tr()
				->describe('Post-term Collection Status must be entered, and must be "N" for no or "O" for open-ended or "D" for date.')
				->mustBeEntered()->mustBeIn(['N', 'O', 'D']),

			Edit::field(17, 'PostTermCollectionStatus')->tr()
				->describe('If Post-Term Collection End Date is entered, Post-term Collection Status must be "D".')
				->when(fn(AGR $r) => !$r->field('PostTermCollectionEndDate')->isEmpty())
				->mustEqual('D'),

			Edit::field(18, 'DateOfSignatureOfAgreement')->fr()->default(null)
				->describe('If entered, the Date of Signature of Agreement must be a valid date.')
				->mustBeValidDate(),

			Edit::field(19, 'SalesAndManufactureClause')->fr()->default(null)
				->describe('If entered, the Sales/Manufacture Clause must be "S" or "M".')
				->mustBeIn(['S', 'M']),

			Edit::field(20, 'SalesAndManufactureClause')->tr()
				->describe('The Sales/Manufacture Clause must be entered for Agreement Type "OS" or "PS".')
				->when(fn(AGR $r) => in_array($r->field('AgreementType')->getRawValue(), ['OS', 'PS'], true))
				->mustBeEntered(),

			Edit::field(21, 'NumberOfWorks')->tr()
				->describe('Number of works must be numeric and greater than zero.')
				->mustBeEntered()->mustBeNumeric()->mustBeBetween(1, 99999),

			Edit::field(22, 'SharesChange')->fr()->default('N')
				->describe('If Shares change is entered, it must be "Y" or "N".')
				->mustBeIn(['Y', 'N']),

			Edit::field(23, 'AdvanceGiven')->fr()->default('N')
				->describe('If Advance Given is entered, it must be "Y" or "N".')
				->mustBeIn(['Y', 'N']),

			Edit::field(24, 'AgreementType')->tr()->societies(Society::UK)
				->describe('Agreement Type must be set to either "OS" or "PS".')
				->mustBeIn(['OS', 'PS']),
		];
	}

	public function transactionEdits(): array
	{
		return [
			Edit::transaction(2)->tr()
				->describe('There must be at least one TER record per AGR transaction.')
				->check(fn($tg) => count($tg->getDetailRecordsOfType('TER')) >= 1),

			Edit::transaction(3)->tr()
				->describe('There must be at least two IPA records per AGR transaction - one with an agreement role code of assignor; and one with an agreement role code of acquirer.')
				->check(function ($tg) {
					$assignors = $acquirers = 0;
					foreach ($tg->getDetailRecordsOfType('IPA') as $ipa) {
						if ($ipa->isAssignor()) {
							$assignors++;
						} elseif ($ipa->isAcquirer()) {
							$acquirers++;
						}
					}
					return $assignors >= 1 && $acquirers >= 1;
				}),

			Edit::transaction(4)->tr()
				->describe('The number of NWR/REV transactions in this file that contain reference to this agreement must be less than or equal the Number of Works.')
				->when(fn($tg, $ctx) => $ctx->getTransmission() !== null && is_int($tg->getTransaction()->field('NumberOfWorks')->getRawValue()))
				->check(function ($tg, $ctx) {
					$number = trim((string) $tg->getTransaction()->field('SubmitterAgreementNumber')->getRawValue());
					if ($number === '') {
						return true;
					}
					$references = 0;
					foreach ($ctx->getTransmission()->__getStructure('Groups') as $group) {
						if (!in_array($group->getTransactionType(), ['NWR', 'REV'], true)) {
							continue;
						}
						foreach ($group->__getStructure('TransactionGroups') as $work) {
							foreach ($work->getDetailRecordsOfType('SPU', 'OPU', 'PWR') as $record) {
								if (trim((string) $record->field('SubmitterAgreementNumber')->getRawValue()) === $number) {
									$references++;
									break;
								}
							}
						}
					}
					$max = (int) $tg->getTransaction()->field('NumberOfWorks')->getRawValue();
					return $references <= $max ? true : sprintf('%d works reference agreement %s but Number of Works is %d', $references, $number, $max);
				}),

			Edit::transaction(5)->tr()
				->describe('The shares within the assignor and acquirer(s) records must total 100% for each type of right covered by the agreement within a tolerance of .06%.')
				->check(function ($tg) {
					$ipas = $tg->getDetailRecordsOfType('IPA');
					foreach (['PRShare', 'MRShare', 'SRShare'] as $share) {
						$total = 0;
						$any = false;
						foreach ($ipas as $ipa) {
							$v = (int) $ipa->field($share)->getRawValue();
							$total += $v;
							$any = $any || $v > 0;
						}
						if ($any && !Shares::equalsWithinTolerance($total, Shares::FULL)) {
							return sprintf('%s totals %s, expected 100.00%%', $share, Shares::percent($total));
						}
					}
					return true;
				}),
		];
	}
}
