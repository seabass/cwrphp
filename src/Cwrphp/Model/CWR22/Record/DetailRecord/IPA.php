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
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\LookupProcessor;

final class IPA extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;

	private $AGR_OR_TER_flag;
	private $TER;
	private $AGR;

	/**
	 * @param \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\AGR|\Cwrphp\Model\CWR22\Record\DetailRecord\TER $AGR_OR_TER
	 */
	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		&$AGR_OR_TER
	)
	{
		parent::__construct('IPA');

		$this->TransactionGroup = $TransactionGroup;

		// AGR/TER switcher
		if($AGR_OR_TER)
		{
			if($AGR_OR_TER instanceof \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\AGR) {
				$this->AGR_OR_TER_flag = 'AGR';
				$this->AGR = $AGR_OR_TER;
			}
			if($AGR_OR_TER instanceof \Cwrphp\Model\CWR22\Record\DetailRecord\TER) {
				$this->AGR_OR_TER_flag = 'TER';
				$this->TER = $AGR_OR_TER;
			}
		}


		$this->_addRecord('NPARecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// Create DataElements
		$this->addPrefixData();


		$this->_addField('AgreementRoleCode', [
			"Name"			=> "Agreement Role Code",
			"Start"			=> 20,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Code defining the role of the interested party in this agreement. The interested party can be either an assigning party or an acquiring party.",
			"LookupTable"	=> "AgreementRole",
		]);

		$this->_addField('InterestedPartyIPINameNumber', [
			"Name"			=> "Interested Party IPI Name #",
			"Start"			=> 22,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI name # assigned to this interested party. These values reside in the IPI Database.",
			"LookupTable"	=> "PublisherIpi",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);

		$this->_addField('InterestedPartyIPIBaseNumber', [
			"Name"			=> "IPI Base Number",
			"Start"			=> 33,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this interested party.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);

		$this->_addField('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 46,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitter’s unique identifier for this interested party.",
		]);
		$this->_addField('InterestedPartyLastName', [
			"Name"			=> "Interested Party Last Name",
			"Start"			=> 55,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The last name of this writer or the name of the publisher. Note that if the submitter does not have the ability to split first and last names of writers, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addField('InterestedPartyFirstName', [
			"Name"			=> "Interested Party First Name",
			"Start"			=> 100,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The first name of this writer along with all qualifying and middle names. An entry is only allowed if the Agreement type is OS or OG and the Agreement Role Code is Assignor.",
		]);

		$this->_addField('PRAffiliationSociety', [
			"Name"			=> "PR Affiliation Society",
			"Start"			=> 130,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the performing rights society with which the IP is affiliated. These values reside on the Society Code Table. Required if PR share is greater than zero.",
			"LookupTable"	=> "SocietyCode",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);

		$this->_addField('PRShare', [
			"Name"			=> "PR Share",
			"Start"			=> 133,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the performing rights to the work, claimed by this interested party. Within an individual IPA record, this value can range from 0 to 100%. The PR-shares of all IPA records within an AGR transaction must add up to 100.00 if the agreement covers performing rights or must be 00000 if the agreement does not cover performing rights. At least one of PR share, MR share, or SR share must be greater than 0.",
		]);

		$this->_addField('MRAffiliationSociety', [
			"Name"			=> "MR Affiliation Society",
			"Start"			=> 138,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the mechanical rights society with which this interested party is affiliated. These values reside on the Society Code Table. Required if MR share is greater than zero.",
			"LookupTable"	=> "SocietyCode",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);

		$this->_addField('MRShare', [
			"Name"			=> "MR Share",
			"Start"			=> 141,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the mechanical rights to the work, claimed by this interested party. Within an individual IPA record, this value can range from 0 to 100.00. The MR-shares of all IPA records within an AGR transaction must add up to 100.00 if the agreement covers the mechanical rights or to 000.00 if the agreement does not cover the mechanical rights. At least one of PR share, MR share, or SR share must be greater than 0.",
		]);

		$this->_addField('SRAffiliationSociety', [
			"Name"			=> "SR Affiliation Society",
			"Start"			=> 146,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Number assigned to the synchronization rights society with which the IP is affiliated. These values reside on the Society Code Table. Required if SR share is greater than zero.",
			"LookupTable"	=> "SocietyCode",
			"LookupNumeric"	=> true,
			"BlankWhenEmpty"	=> true,
		]);

		$this->_addField('SRShare', [
			"Name"			=> "SR Share",
			"Start"			=> 149,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Defines the percentage of the synchronization rights to the work, claimed by this interested party. Within an individual IPA record, this value can range from 0 to 100.00. The SR-shares of all IPA records within an AGR transaction must add up to 100.00 if the agreement covers the synchronization rights or to 000.00 if the agreement does not cover the synchronization rights. At least one of PR share, MR share, or SR share must be greater than 0.",
		]);

		return $this;
	}

	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countNPARecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['NPARecords']);
	}
	public function createNPARecord()
	{
		$NPA = $this->TransactionGroup->createDetailRecord('NPA', $this);
		$NPA->setTransactionSequenceNumber($this->countNPARecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NPARecords'][] = $NPA;
		return $NPA;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setAgreementRoleCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AgreementRoleCode']->setValue($value);
		return $this;
	}
	public function setInterestedPartyIPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyIPINameNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyIPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyIPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyLastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyLastName']->setValue($value);
		return $this;
	}
	public function setInterestedPartyFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyFirstName']->setValue($value);
		return $this;
	}
	public function setPRAffiliationSociety($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PRAffiliationSociety']->setValue($value);
		return $this;
	}
	public function setPRShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PRShare']->setValue($value);
		return $this;
	}
	public function setMRAffiliationSociety($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MRAffiliationSociety']->setValue($value);
		return $this;
	}
	public function setMRShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MRShare']->setValue($value);
		return $this;
	}
	public function setSRAffiliationSociety($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SRAffiliationSociety']->setValue($value);
		return $this;
	}
	public function setSRShare($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SRShare']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getAgreementRoleCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AgreementRoleCode']->getRawValue();
	}
	public function getInterestedPartyIPINameNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyIPINameNumber']->getRawValue();
	}
	public function getInterestedPartyIPIBaseNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyIPIBaseNumber']->getRawValue();
	}
	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyNumber']->getRawValue();
	}
	public function getInterestedPartyLastName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyLastName']->getRawValue();
	}
	public function getInterestedPartyFirstName($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['InterestedPartyFirstName']->getRawValue();
	}
	public function getPRAffiliationSociety($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PRAffiliationSociety']->getRawValue();
	}
	public function getPRShare($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PRShare']->getRawValue();
	}
	public function getMRAffiliationSociety($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MRAffiliationSociety']->getRawValue();
	}
	public function getMRShare($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MRShare']->getRawValue();
	}
	public function getSRAffiliationSociety($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SRAffiliationSociety']->getRawValue();
	}
	public function getSRShare($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SRShare']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.2 IPA)
	 * ==============================================
	 */
	public function isAssignor(): bool
	{
		return $this->field('AgreementRoleCode')->getRawValue() === 'AS';
	}

	public function isAcquirer(): bool
	{
		return $this->field('AgreementRoleCode')->getRawValue() === 'AC';
	}

	public function hasShares(): bool
	{
		return (int) $this->field('PRShare')->getRawValue() > 0 || (int) $this->field('MRShare')->getRawValue() > 0 || (int) $this->field('SRShare')->getRawValue() > 0;
	}

	public function edits(): array
	{
		$shareNeedsSociety = fn(string $share, string $society) => fn(IPA $r) => (int) $r->field($share)->getRawValue() > 0 && $r->field($society)->isEmpty();

		return [
			Edit::record(1)->tr()
				->describe('Must follow a TER or IPA record.')
				->check(function (IPA $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['TER', 'IPA', 'NPA'], true);
				}),

			Edit::record(3)->tr()
				->describe('At least one of PR share, MR share, or SR share must be greater than 0 in an acquirer IPA record.')
				->when(fn(IPA $r) => $r->isAcquirer())
				->check(fn(IPA $r) => $r->hasShares()),

			Edit::field(1, 'AgreementRoleCode')->tr()
				->describe('Agreement Role Code must be entered and must be either "AS" for assignor or "AC" for acquirer.')
				->mustBeEntered()->mustBeIn(['AS', 'AC']),

			Edit::field(2, 'InterestedPartyIPINameNumber')->fr()->default(null)
				->describe('If entered, Interested Party IPI Name # must match an entry in the IPI system.')
				->when(fn(IPA $r) => !$r->field('InterestedPartyIPINameNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(3, 'InterestedPartyNumber')->tr()
				->describe('Interested Party # cannot duplicate the number of a different interested party currently or previously controlled by the submitting publisher.')
				->external("the submitter's interested party database"),

			Edit::field(4, 'InterestedPartyFirstName')->fr()->default(null)
				->describe('The Interested Party Writer First Name entry is only allowed if the Agreement type is "OS" or "OG" and the Agreement Role Code is Assignor.')
				->when(fn(IPA $r) => !$r->field('InterestedPartyFirstName')->isEmpty())
				->check(function (IPA $r) {
					$header = $r->getTransactionHeader();
					$type = $header && $header->hasField('AgreementType') ? $header->field('AgreementType')->getRawValue() : null;
					return $r->isAssignor() && in_array($type, ['OS', 'OG'], true);
				}),

			Edit::field(5, 'PRAffiliationSociety')->fr()->default(null)
				->describe('If the PR Affiliation Society is entered, it must be held in the Society Code Table.')
				->mustMatchLookup(),

			Edit::field(6, 'PRShare')->tr()
				->describe('PR Share must be numeric and in the range 00000 (0%) to 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(7, 'MRAffiliationSociety')->fr()->default(null)
				->describe('If the MR Affiliation Society is entered, it must reside in the Society Code Table.')
				->mustMatchLookup(),

			Edit::field(8, 'MRShare')->tr()
				->describe('The MR Share must be numeric and in the range 00000 (0%) to 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::field(9, 'SRAffiliationSociety')->fr()->default(null)
				->describe('If the SR Affiliation Society is present, it must reside in the Society Code Table.')
				->mustMatchLookup(),

			Edit::field(10, 'SRShare')->tr()
				->describe('The SR Share must be numeric and in the range 00000 (0%) to 10000 (100%).')
				->mustBeNumeric()->mustBeBetween(0, 10000),

			Edit::record(11)->tr()
				->describe('One of PR Affiliation Society or MR Affiliation Society must be entered.')
				->check(fn(IPA $r) => !$r->field('PRAffiliationSociety')->isEmpty() || !$r->field('MRAffiliationSociety')->isEmpty()),

			Edit::field(12, 'PRAffiliationSociety')->tr()
				->describe('If PR Share is entered, then PR Affiliation must be entered.')
				->when(fn(IPA $r) => (int) $r->field('PRShare')->getRawValue() > 0)
				->mustBeEntered(),

			Edit::field(13, 'MRAffiliationSociety')->tr()
				->describe('If MR Share is entered, then MR Affiliation must be entered.')
				->when(fn(IPA $r) => (int) $r->field('MRShare')->getRawValue() > 0)
				->mustBeEntered(),

			Edit::field(14, 'SRAffiliationSociety')->tr()
				->describe('If SR Share is entered, then SR Affiliation must be entered.')
				->when(fn(IPA $r) => (int) $r->field('SRShare')->getRawValue() > 0)
				->mustBeEntered(),

			Edit::field(15, 'InterestedPartyLastName')->tr()
				->describe('Interested Party Last Name must be entered.')
				->mustBeEntered(),

			Edit::field(16, 'InterestedPartyNumber')->tr()
				->describe('Interested Party # must be entered.')
				->mustBeEntered(),

			Edit::field(17, 'InterestedPartyIPIBaseNumber')->fr()->default(null)
				->describe('If IPI Base Number is entered, it must match an entry in the IPI database.')
				->when(fn(IPA $r) => !$r->field('InterestedPartyIPIBaseNumber')->isEmpty())
				->external('IPI database'),

			Edit::field(18, 'InterestedPartyLastName')->tr()
				->describe('Interested Party Last Name must contain only valid ASCII characters from within the "Names" section of the allowed CIS character set.')
				->check(fn(IPA $r) => CharacterSets::isValidName(trim($r->field('InterestedPartyLastName')->getFormattedValue()))),

			Edit::field(19, 'InterestedPartyFirstName')->tr()
				->describe('If entered, Interested Party Writer First Name must contain only valid ASCII characters from within the "Names" section of the allowed CIS character set.')
				->check(fn(IPA $r) => CharacterSets::isValidName(trim($r->field('InterestedPartyFirstName')->getFormattedValue()))),
		];
	}
}
