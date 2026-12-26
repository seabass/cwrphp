<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\DetailRecord;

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
use Cwrphp\Validation\Support\Shares;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\LookupProcessor;

abstract class SWR_or_OWR extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		$SWR_or_OWR,
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
	) {
		// SPU_or_OPU must be in ['SWR', 'OWR']
		parent::__construct($SWR_or_OWR);

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create Records and Structures (in order of export)
		$this->_addRecord('NWNRecord', null);
		// SWT records belong to SWR writers; the collection exists on OWR too so that a stray SWT after an OWR can be parsed and reported
		$this->_addRecord('SWTRecords', new \Cwrphp\Model\CWR21\GenericDataStructure\Collection());
		$this->_addRecord('PWRRecords', new \Cwrphp\Model\CWR21\GenericDataStructure\Collection());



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
			"BlankWhenEmpty"	=> true,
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
			"BlankWhenEmpty"	=> true,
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
			"BlankWhenEmpty"	=> true,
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
			"BlankWhenEmpty"	=> true,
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
	 * HELPERS
	 * ==============================================
	 */

	public function isSWR(): bool
	{
		return $this->getRecordType() === 'SWR';
	}

	public function isOWR(): bool
	{
		return $this->getRecordType() === 'OWR';
	}

	/**
	 * Writer designation codes of creators (as opposed to arrangers, adapters, translators...).
	 */
	public const CREATOR_ROLES = ['C', 'CA', 'A'];
	/**
	 * Writer designation codes that modify an existing work.
	 */
	public const MODIFIER_ROLES = ['AR', 'AD', 'SR', 'SA', 'TR'];

	/**
	 * Territory records (SWT) in file order. OWR records carry no territory records in CWR 2.1.
	 */
	public function getTerritoryRecords(): array
	{
		return $this->isSWR() ? $this->getSWTRecords() : [];
	}

	/**
	 * @return SWT[] SWT records attached to this writer, in file order (including stray ones after an OWR).
	 */
	public function getSWTRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['SWTRecords']->getArrayCopy();
	}

	/**
	 * @return PWR[]
	 */
	public function getPWRRecords(): array
	{
		return $this->_data[Model::MODEL_TYPE_RECORD]['PWRRecords']->getArrayCopy();
	}

	public function hasOwnershipShares(): bool
	{
		return (int) $this->getPROwnershipShare() > 0 || (int) $this->getMROwnershipShare() > 0 || (int) $this->getSROwnershipShare() > 0;
	}

	public function hasCollectionShares(): bool
	{
		foreach ($this->getTerritoryRecords() as $t) {
			if ($t->hasCollectionShares()) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Society codes (PR, MR, SR) this writer is affiliated with.
	 */
	public function getAffiliations(): array
	{
		return array_values(array_filter([
			$this->getPRAffiliationSocietyNumber(),
			$this->getMRSociety(),
			$this->getSRSociety(),
		], fn($s) => is_int($s) && $s > 0));
	}

	/**
	 * All SWR/OWR records of this transaction in file order.
	 */
	public function getAllWriters(): array
	{
		return $this->TransactionGroup ? $this->TransactionGroup->getDetailRecordsOfType('SWR', 'OWR') : [$this];
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.8/5.9 SWR/OWR)
	 * ==============================================
	 */
	public function edits(): array
	{
		$swr = fn(SWR_or_OWR $r) => $r->isSWR();
		$owr = fn(SWR_or_OWR $r) => $r->isOWR();

		return [
			// ---------------- Record level
			Edit::record(2)->tr()
				->describe("Unless the total writers' ownership shares is equal to 100% for each right (that is, the work is unpublished), each SWR record must be followed by at least one PWR record.")
				->when(function (SWR_or_OWR $r) {
					if (!$r->isSWR()) {
						return false;
					}
					$writers = $r->getAllWriters();
					foreach (['getPROwnershipShare', 'getMROwnershipShare', 'getSROwnershipShare'] as $getter) {
						if (!Shares::equalsWithinTolerance(Shares::sum($writers, $getter), Shares::FULL)) {
							return true; // published for this right
						}
					}
					return false;
				})
				->check(fn(SWR_or_OWR $r) => count($r->getPWRRecords()) > 0),

			// ---------------- Field level
			Edit::field(1, 'InterestedPartyNumber')->tr()
				->describe('If Record Type is equal to SWR, Interested Party # must be entered.')
				->when($swr)->mustBeEntered(),

			Edit::field(2, 'InterestedPartyNumber')->tr()
				->describe('Submitters must ensure that the Interested Party # is unique within their system for both current and past controlled parties.')
				->when($swr)->external("the submitter's interested party database"),

			Edit::field(3, 'WriterLastName')->tr()
				->describe('If Record Type is equal to SWR or Writer Unknown Indicator is not equal to "Y", Writer Last Name must be entered.')
				->when(fn(SWR_or_OWR $r) => $r->isSWR() || $r->getWriterUnknownIndicator() !== 'Y')
				->mustBeEntered(),

			Edit::field(4, 'WriterUnknownIndicator')->tr()
				->describe('If Record Type is equal to SWR, Writer Unknown Indicator must be blank.')
				->when($swr)->mustBeBlank(),

			Edit::field(5, 'WriterUnknownIndicator')->fr()->default('N')
				->describe('If Record Type is equal to OWR, and Writer Unknown Indicator is entered, it must be equal to Y or N.')
				->when($owr)->mustBeIn(['Y', 'N']),

			Edit::field(6, 'WriterLastName')->fr()->default(null)
				->describe('If Record Type is equal to OWR, and Writer Unknown Indicator is equal to "Y", Writer Last Name must be blank.')
				->when(fn(SWR_or_OWR $r) => $r->isOWR() && $r->getWriterUnknownIndicator() === 'Y')
				->mustBeBlank(),

			Edit::field(7, 'WriterDesignationCode')->tr()
				->describe('For SWR records, Writer Designation Code must be entered.')
				->when($swr)->mustBeEntered(),

			Edit::field(8, 'WriterDesignationCode')->tr()
				->describe('If entered, Writer Designation Code must match an entry in the Writer Designation table.')
				->mustMatchLookup(),

			Edit::field(9, 'WriterIPINameNumber')->fr()->default(null)
				->describe('If entered, Writer IPI Name # must match a writer entry in the IPI database.')
				->when(fn(SWR_or_OWR $r) => !$r->field('WriterIPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(10, 'PRAffiliationSocietyNumber')->tr()
				->describe('If entered, PR Affiliation Society # must match an entry in the Society Code table.')
				->mustMatchLookup(),

			Edit::field(11, 'PROwnershipShare')->tr()
				->describe('PR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(12, 'MRSociety')->tr()
				->describe('If entered, MR Affiliation Society # must match an entry in the Society Code table.')
				->mustMatchLookup(),

			Edit::field(13, 'MROwnershipShare')->tr()
				->describe('MR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(14, 'SRSociety')->tr()
				->describe('If entered, SR Affiliation Society # must match an entry in the Society Code table.')
				->mustMatchLookup(),

			Edit::field(15, 'SROwnershipShare')->tr()
				->describe('SR Ownership Share must be numeric. The value must also be between 00000 (0%) and 10000 (100.00%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(16, 'ReversionaryIndicator')->fr()->default(null)
				->describe('If entered, Reversionary Indicator must be equal to Y, N, or U.')
				->mustBeIn(['Y', 'N', 'U']),

			Edit::field(17, 'FirstRecordingRefusalIndicator')->fr()->default(null)
				->describe('If entered, First Recording Refusal Ind must be equal to Y or N.')
				->mustBeIn(['Y', 'N']),

			Edit::field(18, 'WorkForHireIndicator')->fr()->default(null)
				->describe("If entered, Work for Hire Indicator must be equal to 'Y' or 'N'.")
				->mustBeIn(['Y', 'N']),

			Edit::record(20)->tr()
				->describe('When Version equals "MOD", if Writer Designation code equal "C" or "CA" or "A" and with zero shares, there must exist another SWR with non-zero shares and Writer Designation of "AR", "TR", "SA", "SR" or "AD".')
				->when(function (SWR_or_OWR $r) {
					$header = $r->getTransactionHeader();
					return $header && method_exists($header, 'getVersionType') && $header->getVersionType() === 'MOD'
						&& in_array($r->getWriterDesignationCode(), self::CREATOR_ROLES, true) && !$r->hasOwnershipShares();
				})
				->check(function (SWR_or_OWR $r) {
					foreach ($r->getAllWriters() as $writer) {
						if ($writer !== $r && $writer->hasOwnershipShares() && in_array($writer->getWriterDesignationCode(), self::MODIFIER_ROLES, true)) {
							return true;
						}
					}
					return false;
				}),

			Edit::field(21, 'TaxIDNumber')->fr()->default(0)
				->describe('If entered, Tax ID must be numeric.')
				->check(fn(SWR_or_OWR $r) => $r->field('TaxIDNumber')->isEmpty() || ctype_digit((string) $r->getTaxIDNumber())),

			Edit::field(22, 'WriterIPIBaseNumber')->fr()->default(null)
				->describe('If Writer IPI Base Number is entered, it must match an entry in the IPI database.')
				->when(fn(SWR_or_OWR $r) => !$r->field('WriterIPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(24, 'USALicenseIndicator')->fr()->default(null)
				->describe('If USA License Ind is entered, it must match a value in the USA License Indicator table.')
				->mustMatchLookup(),

			Edit::field(27, 'WriterUnknownIndicator')->tr()->societies(Society::SGAE)
				->describe('The Writer Unknown Indicator must not be set to "Y".')
				->mustNotBeIn(['Y']),

			Edit::field(28, 'WriterLastName')->tr()->societies(Society::SGAE)
				->describe('The Writer Last Name must not be set to "Unknown" or any other name indicating the Writer is not known.')
				->check(fn(SWR_or_OWR $r) => !preg_match('/^(UNKNOWN|UNKNOW|INCONNU|DESCONOCIDO|SCONOSCIUTO|UNBEKANNT|N\/?A|NONE|-+|\?+)$/i', trim((string) $r->getWriterLastName()))),

			Edit::field(29, 'WriterLastName')->tr()
				->describe('If entered, Writer Last Name must contain only valid ASCII characters from within the "Names" section of the allowed CIS character set.')
				->check(fn(SWR_or_OWR $r) => CharacterSets::isValidName(trim($r->field('WriterLastName')->getFormattedValue()))),

			Edit::field(30, 'WriterFirstName')->tr()
				->describe('If entered, Writer First Name must contain only valid ASCII characters from within the "Names" section of the allowed CIS character set.')
				->check(fn(SWR_or_OWR $r) => CharacterSets::isValidName(trim($r->field('WriterFirstName')->getFormattedValue()))),

			Edit::field(31, 'WriterLastName')->rr()->societies(Society::SACEM)
				->describe('If Record Type is OWR, the Writer Last Name must be entered, or else the Writer will be ignored.')
				->when($owr)->mustBeEntered(),

			Edit::field(25, 'FirstRecordingRefusalIndicator')->tr()->societies(Society::UK)
				->describe('If Record Type is equal to "SWR", then the First Recording Refusal Indicator must be entered.')
				->when($swr)->mustBeEntered(),

			Edit::field(26, 'WriterLastName')->rr()->societies(Society::NORDIC)
				->describe('If Record Type is OWR, the Writer Last Name must be entered, or else the Writer will be ignored.')
				->when($owr)->mustBeEntered(),

			Edit::record(3)->tr()->societies(Society::NORDIC)
				->describe('The same Territory may not be included on more than one SWT record for the same SWR, unless the collection shares are the same.')
				->when($swr)
				->check(function (SWR_or_OWR $r) {
					$seen = [];
					foreach ($r->getSWTRecords() as $swt) {
						if ($swt->getInclusionExclusionIndicator() !== 'I') {
							continue;
						}
						$tis = (string) $swt->getTISNumericCode();
						$shares = [$swt->getPRCollectionShare(), $swt->getMRCollectionShare(), $swt->getSRCollectionShare()];
						if (isset($seen[$tis]) && $seen[$tis] !== $shares) {
							return sprintf('Territory %s is included twice with different collection shares', $tis);
						}
						$seen[$tis] = $shares;
					}
					return true;
				}),
		];
	}
}
