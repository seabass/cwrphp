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

final class PWR extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	private $SWR_OR_OWR_flag;
	private $SWR;
	private $OWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SWR|\Cwrphp\Model\CWR22\Record\DetailRecord\OWR &$SWR_OR_OWR,
	) {
		parent::__construct('PWR');

		$this->TransactionGroup = $TransactionGroup;

		// SWR/OWR switcher
		if($SWR_OR_OWR)
		{
			if($SWR_OR_OWR instanceof \Cwrphp\Model\CWR22\Record\DetailRecord\SWR) {
				$this->SWR_OR_OWR_flag = 'SWR';
				$this->SWR = $SWR_OR_OWR;
			}
			if($SWR_OR_OWR instanceof \Cwrphp\Model\CWR22\Record\DetailRecord\OWR) {
				$this->SWR_OR_OWR_flag = 'OWR';
				$this->OWR = $SWR_OR_OWR;
			}
		}


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('PublisherIPINumber', [
			"Name"			=> "Publisher IP #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The publisher interested party number pointing back to the SPU/OPU record for the original publisher/income participant representing this writer.",
		]);

		$this->_addField('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 29,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The name of the publisher indicated by the Interested Party # field.",
		]);

		$this->_addField('SubmitterAgreementNumber', [
			"Name"			=> "Submitter Agreement Number",
			"Start"			=> 74,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The unique number assigned to this agreement by the submitter.",
		]);

		$this->_addField('SocietyAssignedAgreementNumber', [
			"Name"			=> "Society Assigned Agreement Number",
			"Start"			=> 88,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The unique number assigned to this agreement by the society",
		]);

		$this->_addField('Writer1IPINameNumber', [
			"Name"			=> "Writer 1 IPI Name #",
			"Start"			=> 102,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The writer interested party number pointing back to the SWR/OWR record in an explicit link.",
		]);

		$this->_addField('PublisherSequenceNumber', [
			"Name"			=> "Publisher Sequence #",
			"Start"			=> 111,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Reference to publisher chain this link relates to. This allows the specific original publisher/income participant entry for this relationship to be identified.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPublisherIPINumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherIPINumber']->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherName']->setValue($value);
		return $this;
	}
	public function setSubmitterAgreementNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterAgreementNumber']->setValue($value);
		return $this;
	}
	public function setSocietyAssignedAgreementNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SocietyAssignedAgreementNumber']->setValue($value);
		return $this;
	}
	public function setWriter1IPINameNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPINameNumber']->setValue($value);
		return $this;
	}
	public function setPublisherSequenceNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherSequenceNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPublisherIPINumber()
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherIPINumber']->getRawValue();
	}
	public function getPublisherName()
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherName']->getRawValue();
	}
	public function getSubmitterAgreementNumber()
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterAgreementNumber']->getRawValue();
	}
	public function getSocietyAssignedAgreementNumber()
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SocietyAssignedAgreementNumber']->getRawValue();
	}
	public function getWriter1IPINameNumber()
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Writer1IPINameNumber']->getRawValue();
	}
	public function getPublisherSequenceNumber()
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PublisherSequenceNumber']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{

		/*
		 * 1. Edit has been replaced.
		 */



		/*
		 * 2. Edit has been replaced.
		 */



		/*
		 * 3. If Submitter Agreement Number is entered, it must match the identifier for an original agreement on file with the society of the original publisher or it must match an identifier in the AGR transaction with agreement type of “OS” or “OG”. (FR - default to spaces)
		 */



		/*
		 * 4. If Society-Assigned Agreement Number is entered, it must match the identifier for an original agreement on file with the society of the original publisher. (FR - default to spaces)
		 */



		/*
		 * 5. Edit has been replaced
		 */



		/*
		 * 6. For registrations to MusicMark societies only - If SWR is BMI then any related publisher must be BMI or non-US PRO. If SWR is ASCAP then any related publisher must be ASCAP or non-US PRO
		 */



		/*
		 * 7. Publisher Sequence # must be entered and it must match the Publisher Sequence # of the relating Original SPU/OPU record. (TR)
		 */
		$this->addFieldLevelValidationRule(7, [
			"FieldName"		=> "PublisherSequenceNumber",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Publisher Sequence # must be entered and it must match the Publisher Sequence # of the relating Original SPU/OPU record. (TR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals($this->{$this->SWR_OR_OWR_flag}->getPublisherSequenceNumber()),
			),
		]);




		if($this->SWR_OR_OWR_flag == 'SWR')
		{
			/*
			 * 8. For controlled chains (where the PWR follows an SWR) writer IP # must be entered.(TR)
			 */
			$this->addFieldLevelValidationRule(8, [
				"FieldName"		=> "Writer1IPINameNumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "For controlled chains (where the PWR follows an SWR) writer IP # must be entered.(TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);


			/*
			 * 9. For controlled chains (where the PWR follows an SWR) the Publisher IP # must be entered. (TR)
			 */
			$this->addFieldLevelValidationRule(9, [
				"FieldName"		=> "PublisherIPINumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "For controlled chains (where the PWR follows an SWR) the Publisher IP # must be entered. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);



			/*
			 * 10. For controlled chains (where the PWR follows an SWR) the Publisher Name must be entered. (TR)
			 */
			$this->addFieldLevelValidationRule(10, [
				"FieldName"		=> "PublisherName",
				"ErrorLevel"	=> "TR",
				"Description"	=> "For controlled chains (where the PWR follows an SWR) the Publisher Name must be entered. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\NotBlank(),
				),
			]);
		}



		/*
		 * 11. Writer IP # must match the Interested Party # entered on the preceding SWR/OWR record. Note this can be blank on an OWR record. (TR)
		 */

		if($this->SWR_OR_OWR_flag == 'SWR')
		{
			$this->addFieldLevelValidationRule(11, [
				"FieldName"		=> "Writer1IPINameNumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "Writer IP # must match the Interested Party # entered on the preceding SWR/OWR record. Note this can be blank on an OWR record. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($this->SWR->getWriterIPINameNumber()),
				),
			]);
		}

		if($this->SWR_OR_OWR_flag == 'OWR')
		{
			$this->addFieldLevelValidationRule(11, [
				"FieldName"		=> "Writer1IPINameNumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "Writer IP # must match the Interested Party # entered on the preceding SWR/OWR record. Note this can be blank on an OWR record. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($this->OWR->getWriterIPINameNumber()),
					new Rules\Optional(),
				),
			]);
		}



		/*
		 * 12. Publisher IP # must match the Interested Party # for the original publisher/income participant referenced by the publisher sequence # field. Note this can be blank on an OWR record. (TR)
		 */
		if($this->SWR_OR_OWR_flag == 'SWR')
		{
			$this->addFieldLevelValidationRule(12, [
				"FieldName"		=> "PublisherIPINumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "Publisher IP # must match the Interested Party # for the original publisher/income participant referenced by the publisher sequence # field. Note this can be blank on an OWR record. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($this->SWR->getWriterIPINameNumber()),
				),
			]);
		}

		if($this->SWR_OR_OWR_flag == 'OWR')
		{
			$this->addFieldLevelValidationRule(12, [
				"FieldName"		=> "PublisherIPINumber",
				"ErrorLevel"	=> "TR",
				"Description"	=> "Publisher IP # must match the Interested Party # for the original publisher/income participant referenced by the publisher sequence # field. Note this can be blank on an OWR record. (TR)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($this->OWR->getWriterIPINameNumber()),
					new Rules\Optional(),
				),
			]);
		}



		/*
		 * 13. Publisher Name must match the name of the original publisher/income participant referenced by the publisher sequence # field. (FR - default to the proper name referred to by the publisher sequence #). (FR)
		 */



		/*
		 * 14. For registrations to ICE Societies only – Agreement number missing on PWR (TR – ICE only)
		 */



		/*
		 * 15. For registrations to ICE Societies only – Agreement not found in ICE on quoted combination of Submitter, Assignor and Agreement number on PWR on transaction (TR – ICE only)
		 */



		/*
		 * 16. For registrations to ICE Societies only – Agreement is terminated (TR – ICE only)
		 */



		/*
		 * 17. For registrations to ICE Societies only – Agreement number on PWR does not exist in ICE (TR – ICE only)
		 */



		/*
		 * 18. For registrations to ICE Societies only – Claimed territory on transaction is not included on publisher's agreement in ICE (TR – ICE only)
		 */



		/*
		 * 19. For registrations to ICE Societies only – Original publisher on transaction does not own the quoted agreement number (TR – ICE only)
		 */




	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
