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

final class XRF extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('XRF');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('OrganisationCode', [
			"Name"			=> "OrganisationCode",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number assigned to the Organisation (e.g. Society, publisher, DSP etc...) which generated the Work Code. These values reside in the Transmitter Code Table, or can be “ISW” for ISWC or “ISR” for ISRC. Note: Do not use “000”or “099”.",
		]);
		$this->_addField('Identifier', [
			"Name"			=> "Identifier",
			"Start"			=> 23,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Society work # that relates to this registration. It may have been found on an unidentified list, or a website etc.",
			"LookupTable"	=> "IdentifierType",
		]);

		$this->_addField('IdentifierType', [
			"Name"			=> "Identifier Type",
			"Start"			=> 37,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates that this information relates to performing rights, mechanical rights, sync. rights or all rights (ALL)",
			"LookupTable"	=> "IdentifierType",
		]);

		$this->_addField('Validity', [
			"Name"			=> "Validity",
			"Start"			=> 38,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether the Identifier is valid or not:“Y” is valid, “U” the link is invalid, “N” the identifier is invalid",
			"LookupTable"	=> "IdentifierValidity",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setOrganisationCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OrganisationCode']->setValue($value);
		return $this;
	}
	public function setIdentifier($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Identifier']->setValue($value);
		return $this;
	}
	public function setIdentifierType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['IdentifierType']->setValue($value);
		return $this;
	}
	public function setValidity($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Validity']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getOrganisationCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OrganisationCode']->getRawValue();
	}
	public function getIdentifier($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Identifier']->getRawValue();
	}
	public function getIdentifierType($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['IdentifierType']->getRawValue();
	}
	public function getValidity($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Validity']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{


		/**
		 * 1. Organisation Code must be entered and must match an entry in the Transmitter Code Table. (RR)
		 */
		$LookupProcessor_SenderId = new LookupProcessor('SenderID');
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "OrganisationCode",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Organisation Code must be entered and must match an entry in the Transmitter Code Table. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_SenderId->getDataKeys()),
			),
		]);
		

		/**
		 * 2. Identifier Type must be entered and must be equal to W, R, or P. (RR)
		 */
		$LookupProcessor_IdentifierType = new LookupProcessor('IdentifierType');
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "IdentifierType",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Identifier Type must be entered and must be equal to W, R, or P. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_IdentifierType->getDataKeys()),
			),
		]);


		/**
		 * 3. Validity Indicator must be entered and must be equal to Y, N or U. (RR)
		 */
		$LookupProcessor_IdentifierValidity = new LookupProcessor('IdentifierValidity');
		$this->addFieldLevelValidationRule(3, [
			"FieldName"		=> "IdentifierValidity",
			"ErrorLevel"	=> "RR",
			"Description"	=> "Validity Indicator must be entered and must be equal to Y, N or U. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_IdentifierValidity->getDataKeys()),
			),
		]);




	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
