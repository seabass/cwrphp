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
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\Territories;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

abstract class SPU_or_OPU extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		string $SPU_or_OPU,
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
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
			"BlankWhenEmpty"	=> true,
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
			"BlankWhenEmpty"	=> true,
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
			"BlankWhenEmpty"	=> true,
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
			"BlankWhenEmpty"	=> true,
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
	 * CHAIN HELPERS
	 * ==============================================
	 */

	public function isSPU(): bool
	{
		return $this->getRecordType() === 'SPU';
	}

	public function isOPU(): bool
	{
		return $this->getRecordType() === 'OPU';
	}

	/**
	 * Publisher types that may carry ownership shares.
	 */
	public const OWNING_PUBLISHER_TYPES = ['E', 'AQ'];
	/**
	 * Publisher types that start a chain.
	 */
	public const CHAIN_START_TYPES = ['E', 'PA'];

	/**
	 * All SPU/OPU records of this transaction sharing this record's Publisher Sequence #, in file order.
	 *
	 * @return SPU_or_OPU[]
	 */
	public function getChainRecords(): array
	{
		if (!$this->TransactionGroup) {
			return [$this];
		}
		$sequence = $this->getPublisherSequenceNumber();
		return array_values(array_filter(
			$this->TransactionGroup->getDetailRecordsOfType('SPU', 'OPU'),
			fn(SPU_or_OPU $r) => $r->getPublisherSequenceNumber() === $sequence,
		));
	}

	/**
	 * The first record of this record's chain (its original publisher / income participant).
	 */
	public function getChainStart(): SPU_or_OPU
	{
		$chain = $this->getChainRecords();
		return $chain[0] ?? $this;
	}

	public function isFirstInChain(): bool
	{
		return $this->getChainStart() === $this;
	}

	/**
	 * SPU/OPU records of this transaction that precede this one, in file order.
	 */
	public function getPrecedingPublishers(): array
	{
		if (!$this->TransactionGroup) {
			return [];
		}
		$preceding = [];
		foreach ($this->TransactionGroup->getDetailRecordsOfType('SPU', 'OPU') as $record) {
			if ($record === $this) {
				break;
			}
			$preceding[] = $record;
		}
		return $preceding;
	}

	/**
	 * @return \Cwrphp\Model\CWR22\Record\DetailRecord\SPT[]
	 */
	public function getSPTRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['SPTRecords']->getArrayCopy();
	}

	/**
	 * @return \Cwrphp\Model\CWR22\Record\DetailRecord\OPT[]
	 */
	public function getOPTRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['OPTRecords']->getArrayCopy();
	}

	/**
	 * Territory records (SPT for SPU, OPT for OPU) in file order.
	 */
	public function getTerritoryRecords(): array
	{
		return $this->isSPU() ? $this->getSPTRecords() : $this->getOPTRecords();
	}

	/**
	 * Whether any territory record carries a collection share greater than zero.
	 */
	public function hasCollectionShares(): bool
	{
		foreach ($this->getTerritoryRecords() as $t) {
			if ((int) $t->getPRCollectionShare() > 0 || (int) $t->getMRCollectionShare() > 0 || (int) $t->getSRCollectionShare() > 0) {
				return true;
			}
		}
		return false;
	}

	public function hasOwnershipShares(): bool
	{
		return (int) $this->getPROwnershipShare() > 0 || (int) $this->getMROwnershipShare() > 0 || (int) $this->getSROwnershipShare() > 0;
	}

	/**
	 * Society codes (PR, MR, SR) this publisher is affiliated with.
	 */
	public function getAffiliations(): array
	{
		return array_values(array_filter([
			$this->getPRAffiliationSocietyNumber(),
			$this->getMRSociety(),
			$this->getSRSociety(),
		], fn($s) => is_int($s) && $s > 0));
	}

	public function isAffiliatedWith(array $societies): bool
	{
		return array_intersect($this->getAffiliations(), $societies) !== [];
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.4/5.5 SPU/OPU)
	 * ==============================================
	 */

	/**
	 * Characters allowed in names per the CIS character set ("Names" section).
	 */
	private const NAME_CHARACTERS = "/^[ !#$%&'()+\\-.\\/0-9?@A-Z`,]*$/";

	public function edits(): array
	{
		$spu = fn(SPU_or_OPU $r) => $r->isSPU();
		$opu = fn(SPU_or_OPU $r) => $r->isOPU();
		$societyNames = null;

		return [
			// ---------------- Record level
			Edit::record(2)->tr()
				->describe('The first SPU record within a chain must be for an Original Publisher or Income Participant (Publisher Type = "E" or "PA").')
				->when(fn(SPU_or_OPU $r) => $r->isFirstInChain() && !$r->field('PublisherType')->isEmpty())
				->check(fn(SPU_or_OPU $r) => in_array($r->getPublisherType(), self::CHAIN_START_TYPES, true)),

			Edit::record(3)->tr()
				->describe('If Publisher Type is equal to "SE" or "AM" or "PA" or "ES", Ownership Shares must be equal to zero.')
				->when(fn(SPU_or_OPU $r) => in_array($r->getPublisherType(), ['SE', 'AM', 'PA', 'ES'], true))
				->check(fn(SPU_or_OPU $r) => !$r->hasOwnershipShares()),

			Edit::record(4)->tr()
				->describe('If Publisher Type is equal "AM", the publisher must have the right to administer for the preceding publisher.')
				->when(fn(SPU_or_OPU $r) => $r->getPublisherType() === 'AM')
				->external('agreements on file at the society'),

			Edit::record(5)->tr()
				->describe('Administrators and sub-publishers must be assigned the publisher sequence number belonging to the original publisher or income participant on whose behalf they administer/sub-publish.')
				->when(fn(SPU_or_OPU $r) => in_array($r->getPublisherType(), ['SE', 'AM', 'ES'], true))
				->check(function (SPU_or_OPU $r) {
					foreach ($r->getChainRecords() as $other) {
						if ($other === $r) {
							break;
						}
						if (in_array($other->getPublisherType(), self::CHAIN_START_TYPES, true)) {
							return true;
						}
					}
					return 'No original publisher or income participant precedes this ' . $r->getPublisherType() . ' in publisher chain ' . $r->getPublisherSequenceNumber();
				}),

			Edit::record(8)->tr()
				->describe('If the record represents an Acquirer, at least one of PR Ownership share, MR Ownership share, or SR Ownership share must be greater than zero.')
				->when(fn(SPU_or_OPU $r) => $r->getPublisherType() === 'AQ')
				->check(fn(SPU_or_OPU $r) => $r->hasOwnershipShares()),

			Edit::record(9)->tr()->societies(Society::ASCAP)
				->describe('Where there is an ASCAP Original publisher there must be a collection territory that includes the United States within that chain of title.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && $r->isFirstInChain() && $r->getPRAffiliationSocietyNumber() === Society::ASCAP)
				->check(function (SPU_or_OPU $r) {
					foreach ($r->getChainRecords() as $publisher) {
						if ($publisher instanceof SPU_or_OPU && Territories::covers($publisher->getTerritoryRecords(), Territories::UNITED_STATES)) {
							return true;
						}
					}
					return false;
				}),

			Edit::record(11)->tr()->societies(Society::SGAE)
				->describe('SPU records for final Sub-Publishers with SGAE interest must include a pre-notified Society-assigned Agreement number unless the Agreement Type field is set to "OS" or "PS".')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && $r->getPublisherType() === 'SE' && $r->isAffiliatedWith([Society::SGAE]) && !in_array($r->getAgreementType(), ['OS', 'PS'], true))
				->check(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty()),

			Edit::record(12)->tr()->societies(Society::SGAE)
				->describe('If the record is of SGAE interest then it must include an Agreement Type.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && !$r->isFirstInChain() && $r->isAffiliatedWith([Society::SGAE]))
				->check(fn(SPU_or_OPU $r) => !$r->field('AgreementType')->isEmpty()),

			Edit::record(13)->tr()->societies(Society::MUSICMARK)
				->describe('If the original publisher belongs to ASCAP then the sub-publisher or administrator in the chain for the US cannot belong to BMI or SESAC.')
				->when(fn(SPU_or_OPU $r) => in_array($r->getPublisherType(), ['SE', 'AM'], true) && $r->getChainStart()->getPRAffiliationSocietyNumber() === Society::ASCAP && Territories::covers($r->getTerritoryRecords(), Territories::UNITED_STATES))
				->check(fn(SPU_or_OPU $r) => !in_array($r->getPRAffiliationSocietyNumber(), [Society::BMI, Society::SESAC], true)),

			Edit::record(14)->tr()->societies(Society::MUSICMARK)
				->describe('If the original publisher belongs to BMI or SESAC then the sub-publisher or administrator in the chain for the US cannot belong to ASCAP.')
				->when(fn(SPU_or_OPU $r) => in_array($r->getPublisherType(), ['SE', 'AM'], true) && in_array($r->getChainStart()->getPRAffiliationSocietyNumber(), [Society::BMI, Society::SESAC], true) && Territories::covers($r->getTerritoryRecords(), Territories::UNITED_STATES))
				->check(fn(SPU_or_OPU $r) => $r->getPRAffiliationSocietyNumber() !== Society::ASCAP),

			// ---------------- Field level
			Edit::field(1, 'PublisherSequenceNumber')->tr()
				->describe('Publisher Sequence # must be entered. The first publisher chain on a work must have Publisher Sequence # set to 1. Each subsequent publisher chain must be set to the Publisher Sequence # of the prior publisher chain incremented by 1.')
				->mustBeEntered()
				->check(function (SPU_or_OPU $r) {
					$sequence = $r->getPublisherSequenceNumber();
					if (!is_int($sequence) || $sequence < 1) {
						return 'Publisher Sequence # must be 1 or greater';
					}
					if (!$r->isFirstInChain()) {
						return true;
					}
					// Chain starts must be numbered 1, 2, 3... in file order
					$expected = 1;
					foreach ($r->getPrecedingPublishers() as $previous) {
						$expected = max($expected, (int) $previous->getPublisherSequenceNumber() + 1);
					}
					return $sequence === $expected ? true : sprintf('Publisher chain is numbered %d, expected %d', $sequence, $expected);
				}),

			Edit::field(2, 'InterestedPartyNumber')->tr()
				->describe('If Record Type is equal to SPU, Interested Party # must be entered.')
				->when($spu)->mustBeEntered(),

			Edit::field(3, 'InterestedPartyNumber')->tr()
				->describe("Submitters must ensure that the Interested Party # is unique within their system for both current and past controlled parties.")
				->when($spu)->external("the submitter's interested party database"),

			Edit::field(4, 'PublisherName')->tr()
				->describe('If Record Type is equal to SPU or Publisher Unknown Indicator is not equal to "Y", Publisher Name must be entered.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() || $r->getPublisherUnknownIndicator() !== 'Y')
				->mustBeEntered(),

			Edit::field(5, 'PublisherType')->tr()
				->describe('If Record Type is equal to SPU, Publisher Type must be entered.')
				->when($spu)->mustBeEntered(),

			Edit::field(6, 'PublisherType')->tr()
				->describe('If Publisher Type is entered in an SPU record, it must match an entry in the Publisher Type table.')
				->when($spu)->mustMatchLookup(),

			Edit::field(7, 'PublisherUnknownIndicator')->tr()
				->describe('If Record Type is equal to SPU, Publisher Unknown Indicator must be blank.')
				->when($spu)->mustBeBlank(),

			Edit::field(8, 'PublisherUnknownIndicator')->fr()->default('N')
				->describe('If Record Type is equal to OPU and Publisher Unknown Indicator is entered, it must be equal to "Y" or "N".')
				->when($opu)->mustBeIn(['Y', 'N']),

			Edit::field(9, 'PublisherName')->fr()->default(null)
				->describe('If Record Type is equal to OPU and Publisher Unknown Indicator is equal to "Y", Publisher Name must be blank.')
				->when(fn(SPU_or_OPU $r) => $r->isOPU() && $r->getPublisherUnknownIndicator() === 'Y')
				->mustBeBlank(),

			Edit::field(10, 'PublisherIPINameNumber')->fr()->default(null)
				->describe('If Publisher IPI Name # is entered, it must match a publisher entry in the IPI database.')
				->when(fn(SPU_or_OPU $r) => !$r->field('PublisherIPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(11, 'SubmitterAgreementNumber')->fr()->default(null)
				->describe('If Submitter Agreement Number is entered, it must match the identifier for an agreement on file with the society of the acquiring party or it must match an identifier in the AGR transaction.')
				->when(fn(SPU_or_OPU $r) => !$r->field('SubmitterAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(12, 'PRAffiliationSocietyNumber')->fr()->default(null)
				->describe('If entered, PR Affiliation Society # must match an entry in the Society Code table.')
				->mustMatchLookup(),

			Edit::field(13, 'PROwnershipShare')->tr()
				->describe('PR Ownership Share must be numeric. The value must also be between 00000 (0%) and 05000 (50.00%).')
				->mustBeNumeric()->mustBeBetween(0, 5000),

			Edit::field(15, 'MRSociety')->fr()->default(null)
				->describe('If entered, MR Affiliation Society # must match an entry in the Society Code table.')
				->mustMatchLookup(),

			Edit::field(16, 'MROwnershipShare')->tr()
				->describe('MR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(17, 'SRSociety')->fr()->default(null)
				->describe('If entered, SR Affiliation Society # must match an entry in the Society Code table.')
				->mustMatchLookup(),

			Edit::field(18, 'SROwnershipShare')->tr()
				->describe('SR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::record(19)->tr()
				->describe('All ownership shares must be equal to 0 if Publisher Type is not equal to "E" or "AQ" (only Original Publishers can have ownership shares greater than zero).')
				->when(fn(SPU_or_OPU $r) => !$r->field('PublisherType')->isEmpty() && !in_array($r->getPublisherType(), self::OWNING_PUBLISHER_TYPES, true))
				->check(fn(SPU_or_OPU $r) => !$r->hasOwnershipShares()),

			Edit::field(20, 'SpecialAgreementsIndicator')->fr()->default(null)
				->describe('If entered, Special Agreement Indicator must match an entry in the Special Agreement Indicator table.')
				->mustMatchLookup(),

			Edit::field(21, 'FirstRecordingRefusalIndicator')->fr()->default(null)
				->describe('If entered, First Recording Refusal Ind must be equal to Y or N.')
				->mustBeIn(['Y', 'N']),

			Edit::field(23, 'TaxIDNumber')->fr()->default(0)
				->describe('If entered, Tax ID must be numeric.')
				->check(fn(SPU_or_OPU $r) => $r->field('TaxIDNumber')->isEmpty() || ctype_digit((string) $r->getTaxIDNumber())),

			Edit::field(24, 'PublisherIPIBaseNumber')->fr()->default(null)
				->describe('If Publisher IPI Base Number is entered, it must match an entry in the IPI database.')
				->when(fn(SPU_or_OPU $r) => !$r->field('PublisherIPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(25, 'InternationalStandardAgreementCode')->fr()->default(null)
				->describe('If International Standard Agreement Code is entered, it must match an entry in the international agreements database.')
				->when(fn(SPU_or_OPU $r) => !$r->field('InternationalStandardAgreementCode')->isEmpty())
				->external('international agreements database'),

			Edit::field(26, 'SocietyassignedAgreementNumber')->fr()->default(null)
				->describe('If Society-Assigned Agreement Number is entered, it must match the identifier for an agreement on file with the society of the acquiring publisher.')
				->when(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(27, 'SpecialAgreementsIndicator')->fr()->default(null)
				->describe('If Record Type is "OPU", Special Agreements Indicator can only be "L" or blank.')
				->when($opu)->mustBeIn(['L']),

			Edit::field(28, 'PublisherType')->fr()->default('E')
				->describe('If Record type is "OPU", and Publisher type is invalid or missing, default to "E".')
				->when($opu)
				->check(fn(SPU_or_OPU $r) => !$r->field('PublisherType')->isEmpty() && $r->field('PublisherType')->lookupMatches() === true),

			Edit::record(29)->tr()
				->describe('If the Publisher Name matches the name of a society in the Society Code table, and the Publisher IPI Name # is missing or invalid, then the registration is invalid.')
				->when(function (SPU_or_OPU $r) use (&$societyNames) {
					if ($r->field('PublisherName')->isEmpty()) {
						return false;
					}
					if ($societyNames === null) {
						$societyNames = [];
						foreach ((new \Cwrphp\LookupProcessor('SocietyCode'))->getLookupTable()->getDataKeys() as $code) {
							$row = (new \Cwrphp\LookupProcessor('SocietyCode'))->findValue($code);
							if (is_array($row)) {
								$societyNames[strtoupper(trim($row['code']))] = true;
							}
						}
					}
					return isset($societyNames[strtoupper(trim((string) $r->getPublisherName()))]);
				})
				->check(fn(SPU_or_OPU $r) => !$r->field('PublisherIPINameNumber')->isEmpty()),

			Edit::field(30, 'AgreementType')->fr()->default(null)
				->describe('If Agreement Type is entered, it must match an entry in the Agreement Type table.')
				->mustMatchLookup(),

			Edit::field(31, 'USALicenseIndicator')->fr()->default(null)
				->describe('If USA License Ind is entered, it must match a value in the USA License Indicator table.')
				->mustMatchLookup(),

			Edit::record(32)->tr()
				->describe("If the role code is 'AQ', this SPU record must follow an SPU record with a role code of 'E'.")
				->when(fn(SPU_or_OPU $r) => $r->getPublisherType() === 'AQ')
				->check(function (SPU_or_OPU $r) {
					foreach ($r->getChainRecords() as $other) {
						if ($other === $r) {
							break;
						}
						if ($other->getPublisherType() === 'E') {
							return true;
						}
					}
					return false;
				}),

			Edit::record(33)->tr()->societies(Society::GEMA)
				->describe('If Agreement Type is equal to "PS", the Submitter Agreement Number must be entered and must match an entry in a corresponding AGR-record.')
				->when(fn(SPU_or_OPU $r) => $r->getAgreementType() === 'PS')
				->check(function (SPU_or_OPU $r, $ctx) {
					if ($r->field('SubmitterAgreementNumber')->isEmpty()) {
						return 'Submitter Agreement Number must be entered when Agreement Type is PS';
					}
					$transmission = $ctx->getTransmission();
					if (!$transmission) {
						return true;
					}
					$number = trim((string) $r->getSubmitterAgreementNumber());
					$agreements = 0;
					foreach ($transmission->__getStructure('Groups') as $group) {
						if ($group->getTransactionType() !== 'AGR') {
							continue;
						}
						foreach ($group->__getStructure('TransactionGroups') as $tg) {
							$agreements++;
							if (trim((string) $tg->getTransaction()->getSubmitterAgreementNumber()) === $number) {
								return true;
							}
						}
					}
					return $agreements === 0 ? true : sprintf('No AGR transaction in this file carries Submitter Agreement Number %s', $number);
				}),

			Edit::field(34, 'AgreementType')->tr()->societies(Society::GEMA)
				->describe('If Record Type is equal to "SPU" and Publisher Type is equal to "SE", an Agreement Type must be entered.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && $r->getPublisherType() === 'SE')
				->mustBeEntered(),

			Edit::field(37, 'PublisherName')->tr()
				->describe('If entered, Publisher Name must contain only valid ASCII characters from within the "Names" section of the allowed CIS character set.')
				->check(fn(SPU_or_OPU $r) => $r->field('PublisherName')->isEmpty() || preg_match(self::NAME_CHARACTERS, trim($r->field('PublisherName')->getFormattedValue())) === 1),

			Edit::field(38, 'AgreementType')->tr()->societies(Society::SACEM)
				->describe('If Record Type is equal to "SPU" and Publisher Type is equal to "SE", an Agreement Type must be entered. All SPU records for final Sub-Publishers in the FR must supply pre-notified Society-assigned Agreement Number.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && $r->getPublisherType() === 'SE')
				->mustBeEntered(),

			Edit::field(40, 'PublisherIPINameNumber')->since(2.2)->tr()
				->describe('If Record Type is equal to SPU and is the collecting publisher the Publisher IPI Name Number must be entered.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && $r->hasCollectionShares())
				->mustBeEntered(),

			Edit::field(41, 'SocietyassignedAgreementNumber')->since(2.2)->tr()->societies(Society::REQUIRE_SOCIETY_AGREEMENT_NUMBER)
				->describe('For registrations to Societies requiring Society Assigned Agreement Numbers only: A Society Assigned Agreement Number must be provided on SPU.')
				->when(fn(SPU_or_OPU $r) => $r->isSPU() && in_array($r->getPublisherType(), ['SE', 'AM'], true))
				->mustBeEntered(),

			Edit::field(42, 'SocietyassignedAgreementNumber')->since(2.2)->tr()->societies(Society::REQUIRE_SOCIETY_AGREEMENT_NUMBER)
				->describe('The provided Society Assigned Agreement Number must not represent a terminated agreement.')
				->when(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(43, 'SocietyassignedAgreementNumber')->since(2.2)->tr()->societies(Society::REQUIRE_SOCIETY_AGREEMENT_NUMBER)
				->describe('The provided Society Assigned Agreement Number must exist in the Society system.')
				->when(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(44, 'SocietyassignedAgreementNumber')->since(2.2)->tr()->societies(Society::REQUIRE_SOCIETY_AGREEMENT_NUMBER)
				->describe('The claimed territory on the provided Society Assigned Agreement Number must be included in the agreement on file at the Society.')
				->when(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(45, 'SocietyassignedAgreementNumber')->since(2.2)->tr()->societies(Society::ICE, Society::SACEM)
				->describe('The Society Assigned Agreement Number must refer to the quoted combination of Submitter, Assignor and Agreement number on SPU on transaction (ICE); the IPI name number of the Original Publisher SPU must equal the assignor of the agreement in the first 7 characters (SACEM).')
				->when(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(46, 'SocietyassignedAgreementNumber')->since(2.2)->tr()->societies(Society::SACEM)
				->describe('The IPI-name-number provided for the Sub-Publisher SPU must be equal to the assignee IPI-name-number for the agreement represented by the last 7 characters of the Society Provided Agreement Number.')
				->when(fn(SPU_or_OPU $r) => !$r->field('SocietyassignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),
		];
	}
}
