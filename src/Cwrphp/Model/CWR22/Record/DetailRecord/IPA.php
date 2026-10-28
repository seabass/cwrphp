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

final class IPA extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	private $TER_OR_AGR_flag;
	private $TER;
	private $AGR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\AGR|\Cwrphp\Model\CWR22\Record\DetailRecord\TER &$AGR_OR_TER,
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
			"DefaultValue"	=> 0,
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
			"DefaultValue"	=> 0,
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
			"DefaultValue"	=> 0,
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
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{

		/**
		 * 1. Agreement Role Code must be entered and must be either “AS” for assignor or “AC” for acquirer. (TR)
		 */
		$LookupProcessor_AgreementRole = new LookupProcessor('AgreementRole');
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "AgreementRole",
			"ErrorLevel"	=> "FR",
			"Description"	=> "Agreement Role Code must be entered and must be either “AS” for assignor or “AC” for acquirer. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_AgreementRole->getDataKeys()),
			),
		]);


		/**
		 * 2. If entered, Interested Party IPI Name # must match an entry in the IPI system. (FR)
		 */


		/**
		 * 3. Interested Party # cannot duplicate the number of a different interested party currently or previously controlled by the submitting publisher. (TR)
		 */


		/**
		 * 4. The Interested Party Writer First Name entry is only allowed if the Agreement type is “OS” or “OG” and the Agreement Role Code is Assignor. (FR)
		 */
		if($this->AGR && in_array($this->AGR->getAgreementType(), ['OS', 'OG']) && $this->getAgreementRole() == 'AS')
		{
			$this->addFieldLevelValidationRule(4, [
				"FieldName"		=> "InterestedPartyFirstName",
				"ErrorLevel"	=> "FR",
				"Description"	=> "Agreement Role Code must be entered and must be either “AS” for assignor or “AC” for acquirer. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		} else {
			$this->addFieldLevelValidationRule(4, [
				"FieldName"		=> "InterestedPartyFirstName",
				"ErrorLevel"	=> "FR",
				"Description"	=> "Agreement Role Code must be entered and must be either “AS” for assignor or “AC” for acquirer. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Not(new Rules\NotBlank()),
				),
			]);
		}


		/**
		 * 5. If the PR Affiliation Society is entered, it must be held in the Society Code Table. (FR)
		 */


		/**
		 * 6. PR Share must be numeric and in the range 00000 (0%) to 10000 (100%). (TR)
		 */
		$this->addFieldLevelValidationRule(6, [
			"FieldName"		=> "PRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "PR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);


		/**
		 * 7. If the MR Affiliation Society is entered, it must reside in the Society Code Table. (FR)
		 */


		/**
		 * 8. The MR Share must be numeric and in the range 00000 (0%) to 10000 (100%). (TR)
		 */
		$this->addFieldLevelValidationRule(8, [
			"FieldName"		=> "MRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "MR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);


		/**
		 * 9. If the SR Affiliation Society is present, it must reside in the Society Code Table. (FR)
		 */


		/**
		 * 10. The SR Share must be numeric and in the range 00000 (0%) to 10000 (100%). (TR)
		 */
		$this->addFieldLevelValidationRule(10, [
			"FieldName"		=> "SRCollectionShare",
			"ErrorLevel"	=> "TR",
			"Description"	=> "SR Collection Share must be between 00000 (0%) and 10000 (100%). (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Intval(),
				new Rules\Between(0,10000),
			),
		]);


		/**
		 * 11. One of PR Affiliation Society or MR Affiliation Society must be entered. (TR)
		 */


		/**
		 * 12. If PR Share is entered, then PR Affiliation must be entered. (TR)
		 */


		/**
		 * 13. If MR Share is entered, then MR Affiliation must be entered. (TR)
		 */


		/**
		 * 14. If SR Share is entered, then SR Affiliation must be entered. (TR)
		 */


		/**
		 * 15. Interested Party Last Name must be entered. (TR)
		 */
		$this->addFieldLevelValidationRule(15, [
			"FieldName"		=> "InterestedPartyLastName",
			"ErrorLevel"	=> "FR",
			"Description"	=> "Interested Party Last Name must be entered. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 16. Interested Party # must be entered (TR)
		 */
		$this->addFieldLevelValidationRule(16, [
			"FieldName"		=> "InterestedPartyNumber",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Interested Party # must be entered (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 17. If IPI Base Number is entered, it must match an entry in the IPI database. (FR)
		 */


		/**
		 * 18. Interested Party Last Name must contain only valid ASCII characters from within the “Names” section of the allowed CIS character set. (TR)
		 */


		/**
		 * 19. If entered, Interested Party Writer First Name must contain only valid ASCII characters from within the “Names” section of the allowed CIS character set. (TR)
		 */




	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
