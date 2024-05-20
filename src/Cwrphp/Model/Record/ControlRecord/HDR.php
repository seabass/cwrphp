<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\ControlRecord;

use \Cwrphp\Model;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\CwrFormatter;
use \Cwrphp\Data\FormatData;
use \Cwrphp\Data\RequiredData;

use \Cwrphp\Trait\PrefixHeader;

use Respect\Validation\Validator as Validator;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;


use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\Formatter;

class HDR extends \Cwrphp\Model\Record\ControlRecord\BaseControlRecord
{

	private $Transmission;

	public function __construct(\Cwrphp\Model\Structure\Transmission $Transmission)
	{
		parent::__construct('HDR');

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_addField('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "HDR = Transmission Header",
			"Value"			=> "HDR",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addField('SenderType', [
			"Name"			=> "Sender Type",
			"Start"			=> 4,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates if the sender of the file is a society or a publisher. Values are PB = Publisher, SO = Society, AA = Administrative Agency, WR = Writer. If Cwr Sender ID (IPNN) greater than 9 digits (without the 2 leading 0) then use Sender Type field to provide leading numbers of the Cwr Sender ID.",
			"DynamicValue"	=> function()
			{
				return $this->Transmission->SendingEntity->getEntityType();
			},
		]);
		$this->_addField('SenderID', [
			"Name"			=> "Sender ID",
			"Start"			=> 6,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If Sender Type is equal to PB, AA, or WR, the sender must enter their assigned Cwr IPI # in this field. These values reside in the Cwr Sender ID and Codes Table. If Sender Type is equal to SO, the sending society must enter their Society Code. These values reside in the Society Code Table. If Cwr Sender ID (IPNN) greater than 9 digits then use Sender ID to provide remaining numbers of the Cwr Sender ID.",
			"DynamicValue"	=> function()
			{
				return $this->Transmission->SendingEntity->getEntityID();
			},
		]);
		$this->_addField('SenderName', [
			"Name"			=> "Sender Name",
			"Start"			=> 15,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of the sender (publisher, society, agency)",
			"DynamicValue"	=> function()
			{
				return $this->Transmission->SendingEntity->getEntityName();
			},
		]);
		$this->_addField('EDIStandardVersionNumber', [
			"Name"			=> "EDI Standard Version Number",
			"Start"			=> 60,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates which version of the header and trailer records was used to create the data in this file. This field must be set to 01.10 for this version of the standard.",
			"DynamicValue"	=> function()
			{
				return $this->getConfig('EDI_VERSION');
			},
		]);
		$this->_addField('CreationDate', [
			"Name"			=> "Creation Date",
			"Start"			=> 65,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date that this file was created.",
			"DynamicValue"	=> function()
			{
				return date_format($this->getConfig('CreationDate'), self::DATE_FORMAT);
			},
		]);
		$this->_addField('CreationTime', [
			"Name"			=> "Creation Time",
			"Start"			=> 73,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The time of day that this file was created.",
			"DynamicValue"	=> function()
			{
				return date_format($this->getConfig('CreationDate'), self::TIME_FORMAT);
			},
		]);
		$this->_addField('TransmissionDate', [
			"Name"			=> "Transmission Date",
			"Start"			=> 79,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date that this file was transmitted to all receiving entities.",
			"DynamicValue"	=> function()
			{
				return date_format($this->getConfig('CreationDate'), self::DATE_FORMAT);
			},
		]);
		$this->_addField('CharacterSet', [
			"Name"			=> "Character Set",
			"Start"			=> 87,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "To be used if this file contains data in a character set other than ASCII.",
			"LookupTable"	=> "CharacterSet",
		]);
		$this->_addField('Version', [
			"Name"			=> "Version",
			"Start"			=> 102,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Cwr version (2.2)",
			"DynamicValue"	=> function() {
				return CwrFormatter::formatCWRVersionForHDR($this->getConfig("CWR_VERSION"));
			},
		]);
		$this->_addField('Revision', [
			"Name"			=> "Revision",
			"Start"			=> 105,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Cwr revision number",
		]);
		$this->_addField('SoftwarePackage', [
			"Name"			=> "Software Package",
			"Start"			=> 108,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the software package from which the file originated",
			"DynamicValue"	=> function() {
				return self::APPLICATION_NAME;
			},
		]);
		$this->_addField('SoftwarePackageVersion', [
			"Name"			=> "Software Package Version",
			"Start"			=> 138,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Version of the software package from which the file originated",
			"DynamicValue"	=> function() {
				return self::APPLICATION_VERSION;
			},
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setSenderType($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SenderType']->setValue($value);
		return $this;
	}

	public function setSenderID($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SenderID']->setValue($value);
		return $this;
	}

	public function setSenderName($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SenderName']->setValue($value);
		return $this;
	}

	public function setEDIStandardVersionNumber($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordType']->setValue($EDIStandardVersionNumber);
		return $this;
	}

	public function setCreationDate($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationDate']->setValue($value);
		return $this;
	}

	public function setCreationTime($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationTime']->setValue($value);
		return $this;
	}

	public function setTransmissionDate($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordType']->TransmissionDate($value);
		return $this;
	}

	public function setCharacterSet($value)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CharacterSet']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getSenderType() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['SenderType']->getRawValue();
	}
	public function getSenderID() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['SenderID']->getRawValue();
	}
	public function getSenderName() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['SenderName']->getRawValue();
	}
	public function getEDIStandardVersionNumber() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['EDIStandardVersionNumber']->getRawValue();
	}
	public function getCreationDate() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationDate']->getRawValue();
	}
	public function getCreationTime() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationTime']->getRawValue();
	}
	public function getTransmissionDate() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['TransmissionDate']->getRawValue();
	}
	public function getCharacterSet() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['CharacterSet']->getRawValue();
	}
	public function getVersion() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['Version']->getRawValue();
	}
	public function getRevision() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['Revision']->getRawValue();
	}
	public function getSoftwarePackage() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['SoftwarePackage']->getRawValue();
	}
	public function getSoftwarePackageVersion() {
		return $this->_data[Model::MODEL_TYPE_FIELD]['SoftwarePackageVersion']->getRawValue();
	}
	


	public function getFieldLevelValidationRules()
	{
		return $this->_data['FieldLevelValidationRules'];
	}
	
	public function setFieldLevelValidationRules()
	{

		// TODO: Validation suppression

		/**
		 * ============================================================
		 * Field Level Validation
		 * ============================================================
		 */

		/**
		 * 1. Record Type must be equal to HDR. (ER)
		 * 
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "RecordType",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Record Type must be equal to HDR. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals('HDR'),
			),
		]);


		/**
		 * 2. Sender Type must be equal to PB (publisher), SO (society), WR (writer), or AA (administrative agency) except where sender needs to use the Sender Type field to supply the leading 2 numbers of their IPNN. (ER)
		 */

		$LookupProcessor_SenderType = new LookupProcessor('SenderType');

		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "SenderType",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Sender Type must be equal to PB (publisher), SO (society), WR (writer), or AA (administrative agency) except where sender needs to use the Sender Type field to supply the leading 2 numbers of their IPNN. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_SenderType->getDataKeys()),
			),
		]);


		/**
		 * 3. If Sender Type is equal to PB, WR, or AA, Sender ID must be entered and must match the assigned entry in the Cwr Sender ID and Codes Table 
		 * 
		 * and if Sender Type has the leading 2 numbers of the Sender’s IPNN, then Sender Type plus Sender ID must match the assigned entry in the Cwr Sender ID and Codes Table. (ER)
		 * 
		 */
		$LookupProcessor_SenderId = new LookupProcessor('SenderId');

		if(in_array($this->__getFieldFormattedValue('SenderType'), ['PB', 'WR', 'AA'])) {

			$expected_SenderID = null;
			$foundValue = $LookupProcessor_SenderId->findValue($this->__getFieldFormattedValue('SenderID'));
			if($foundValue)
			{
				$expected_SenderID = (new Formatter($foundValue['SenderID']))->standardFormat_N(9)->getValue();
			} else
			{
				// throw stuff around
			}

			$this->addFieldLevelValidationRule(3, [
				"FieldName"		=> "SenderID",
				"ErrorLevel"	=> "ER",
				"Description"	=> "If Sender Type is equal to PB, WR, or AA, Sender ID must be entered and must match the assigned entry in the CWR Sender ID and Codes Table and if Sender Type has the leading 2 numbers of the Sender’s IPNN, then Sender Type plus Sender ID must match the assigned entry in the CWR Sender ID and Codes Table. (ER)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($expected_SenderID),
				),
			]);
		}

		
		/**
		 * 4. If Sender Type is equal to SO, Sender ID must be entered and must match an entry in the Society Code Table. (ER)
		 * 
		 */
		$LookupProcessor_SocietyCode = new LookupProcessor('SocietyCode');
		if($this->__getFieldFormattedValue('SenderType') == "SO") {

			$this->addFieldLevelValidationRule(4, [
				"FieldName"		=> "SenderID",
				"ErrorLevel"	=> "ER",
				"Description"	=> "If Sender Type is equal to SO, Sender ID must be entered and must match an entry in the Society Code Table. (ER)",
				"Rules"			=> new Rules\AllOf(
					//new Rules\NotBlank(),
					new Rules\In($LookupProcessor_SocietyCode->getDataKeys()),
				),
			]);
		}

		
		/**
		 * 5. If Sender Type is equal to PB, Sender Name must match the name on the corresponding entry in the Cwr Sender ID and Codes Table. (ER)
		 * 
		 */
		if($this->__getFieldFormattedValue('SenderType') == "PB")
		{
			$expected_SenderName = null;
			$foundValue = $LookupProcessor_SenderId->findValue($this->__getFieldFormattedValue('SenderID'));
			if($foundValue)
			{
				$expected_SenderName = (new Formatter($foundValue['SenderName']))->standardFormat_A(45)->getValue();
			} else
			{
				// throw stuff around
			}

			$this->addFieldLevelValidationRule(5, [
				"FieldName"		=> "SenderName",
				"ErrorLevel"	=> "ER",
				"Description"	=> "If Sender Type is equal to PB, Sender Name must match the name on the corresponding entry in the Cwr Sender ID and Codes Table. (ER)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($expected_SenderName),
				),
			]);
		}

		
		/**
		 * 6. If Sender Type is equal to SO, Sender Name must match the name on the corresponding entry in the Society Code Table. (ER)
		 * 
		 */
		if($this->__getFieldFormattedValue('SenderType') == "SO")
		{
			$expected_SenderName = null;
			$foundValue = $LookupProcessor_SocietyCode->findValue($this->__getFieldFormattedValue('SenderID'));
			if($foundValue)
			{
				$expected_SenderName = (new Formatter($foundValue['code']))->standardFormat_A(45)->getValue();
			} else
			{
				// throw stuff around
			}

			$this->addFieldLevelValidationRule(5, [
				"FieldName"		=> "SenderName",
				"ErrorLevel"	=> "ER",
				"Description"	=> "If Sender Type is equal to PB, Sender Name must match the name on the corresponding entry in the Cwr Sender ID and Codes Table. (ER)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($expected_SenderName),
				),
			]);
		}

		
		/**
		 * 7. If Sender Type is equal to AA, Sender ID must contain the IPI# of the Publisher that the Administrative Agency is acting on behalf of. Note that transactions for multiple submitting publishers cannot be co-mingled in a single file. (ER)
		 * 
		 */

		
		/**
		 * 8. If Sender Type is equal to AA, Sender Name must match the name on the corresponding entry in the Publisher Code Table. (ER)
		 * 
		 */
		if($this->__getFieldFormattedValue('SenderType') == "AA")
		{
			$expected_SenderName = null;
			$foundValue = $LookupProcessor_SocietyCode->findValue($this->__getFieldFormattedValue('SenderID'));
			if($foundValue)
			{
				$expected_SenderName = (new Formatter($foundValue['code']))->standardFormat_A(45)->getValue();
			} else
			{
				// throw stuff around
			}

			$this->addFieldLevelValidationRule(8, [
				"FieldName"		=> "SenderName",
				"ErrorLevel"	=> "ER",
				"Description"	=> "If Sender Type is equal to AA, Sender Name must match the name on the corresponding entry in the Publisher Code Table. (ER)",
				"Rules"			=> new Rules\AllOf(
					new Rules\Equals($expected_SenderName),
				),
			]);
		}

		
		/**
		 * 9. EDI Standard Version Number must be equal to the constant value “01.10”. (ER)
		 * 
		 */
		$this->addFieldLevelValidationRule(9, [
			"FieldName"		=> "EDIStandardVersionNumber",
			"ErrorLevel"	=> "ER",
			"Description"	=> "EDI Standard Version Number must be equal to the constant value “01.10”. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Equals('01.10'),
			),
		]);

		
		/**
		 * 10. Creation Date must be a valid date. (ER)
		 * 
		 */
		$this->addFieldLevelValidationRule(10, [
			"FieldName"		=> "CreationDate",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Creation Date must be a valid date. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Date('Ymd'),
			),
		]);

		
		/**
		 * 11. Transmission Date must be a valid date. (ER)
		 * 
		 */
		$this->addFieldLevelValidationRule(11, [
			"FieldName"		=> "TransmissionDate",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Transmission Date must be a valid date. (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\Date('Ymd'),
			),
		]);
		
		/**
		 * 12. If the Sender Type is PB, the Sender ID must be for an approved Cwr participant. (ER)
		 * 
		 */

		
		/**
		 * 13. If the Sender Type is equal to WR, Sender ID must be a valid IPI # for a writer. (ER)
		 * 
		 */


		/**
		  * 14. If entered, the Character Set must be one of Traditional [Big5] or Simplified [GB] or a value from the Unicode table, UTF-8 (reference www.unicode.org/charts) (ER)
		  *
		  */
		$LookupProcessor_CharacterSet = new LookupProcessor('CharacterSet');

		$this->addFieldLevelValidationRule(14, [
			"FieldName"		=> "CharacterSet",
			"ErrorLevel"	=> "ER",
			"Description"	=> "If entered, the Character Set must be one of Traditional [Big5] or Simplified [GB] or a value from the Unicode table, UTF-8 (reference www.unicode.org/charts) (ER)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_CharacterSet->getDataKeys()),
			),
		]);


		/**
		  * 15. Version if entered and must be 2.2 (ER)
		  *
		  */
		$this->addFieldLevelValidationRule(15, [
			"FieldName"		=> "Version",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Version if entered and must be 2.2 (ER)",
			"Rules"			=> new Rules\AnyOf(
				//new Rules\Equals(""),
				new Rules\Equals('2.2'),
			),
		]);


		/**
		  * 16. Revision number if entered must be a valid Cwr version 2.2 revision number from the version number lookup table, the current value must be 1 (for this revision 1) (ER)
		  *
		  */
		/*
		$this->addFieldLevelValidationRule(16, [
			"FieldName"		=> "Revision",
			"ErrorLevel"	=> "ER",
			"Description"	=> "Revision number if entered must be a valid Cwr version 2.2 revision number from the version number lookup table, the current value must be 1 (for this revision 1) (ER)",
			"Rules"			=> new Rules\AnyOf(
				new Rules\Equals(""),
				new Rules\Equals('2.2'),
			),
		]);
		*/



	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	

	/**
	 * Indicates if the sender of the file is a society or a publisher. Values are 
	 * 		PB = Publisher
	 * 		SO = Society
	 * 		AA = Administrative Agency
	 * 		WR = Writer
	 * 
	 * If Cwr Sender ID (IPNN) greater than 9 digits (without the 2 leading 0) then use Sender Type field to provide leading numbers of the Cwr Sender ID.
	 */
	protected function __getSenderTypes() {
		return [
			'PB',
			'SO',
			'AA',
			'WR',
		];
	}


	/**
	 * Haha fuck
	 */ 
	protected function __getCharacterSets() {
		return [
			'ASCII',
			'Traditional',
			'Simplified',
		];
	}


}