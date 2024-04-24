<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement;
use \Cwr\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class HDR extends BaseRecord
{

	private $Transmission;

	public function __construct(\Cwr\Model\Transmission $Transmission)
	{
		parent::__construct('HDR');
		$this->type = parent::RECORD_TYPE_CONTROL_RECORD;

		$this->Transmission = $Transmission;

		// Create DataElements
		$this->_addContentDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "HDR = Transmission Header",
			"Value"			=> "HDR",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addContentDataElement('SenderType', [
			"Name"			=> "Sender Type",
			"Start"			=> 4,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates if the sender of the file is a society or a publisher. Values are PB = Publisher, SO = Society, AA = Administrative Agency, WR = Writer. If Cwr Sender ID (IPNN) greater than 9 digits (without the 2 leading 0) then use Sender Type field to provide leading numbers of the Cwr Sender ID.",
		]);
		$this->_addContentDataElement('SenderID', [
			"Name"			=> "Sender ID",
			"Start"			=> 6,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If Sender Type is equal to PB, AA, or WR, the sender must enter their assigned Cwr IPI # in this field. These values reside in the Cwr Sender ID and Codes Table. If Sender Type is equal to SO, the sending society must enter their Society Code. These values reside in the Society Code Table. If Cwr Sender ID (IPNN) greater than 9 digits then use Sender ID to provide remaining numbers of the Cwr Sender ID.",
		]);
		$this->_addContentDataElement('SenderName', [
			"Name"			=> "Sender Name",
			"Start"			=> 15,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of the sender (publisher, society, agency)",
		]);
		$this->_addContentDataElement('EDIStandardVersionNumber', [
			"Name"			=> "EDI Standard Version Number",
			"Start"			=> 60,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates which version of the header and trailer records was used to create the data in this file. This field must be set to 01.10 for this version of the standard.",
			"DefaultValue"	=> $this->getConfig('EDI_VERSION'),
		]);
		$this->_addContentDataElement('CreationDate', [
			"Name"			=> "Creation Date",
			"Start"			=> 65,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date that this file was created.",
			"DefaultValue"	=> date_format($this->getConfig('CreationDate'), self::DATE_FORMAT)
		]);
		$this->_addContentDataElement('CreationTime', [
			"Name"			=> "Creation Time",
			"Start"			=> 73,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The time of day that this file was created.",
			"DefaultValue"	=> date_format($this->getConfig('CreationDate'), self::TIME_FORMAT),
		]);
		$this->_addContentDataElement('TransmissionDate', [
			"Name"			=> "Transmission Date",
			"Start"			=> 79,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date that this file was transmitted to all receiving entities.",
			"DefaultValue"	=> date_format($this->getConfig('CreationDate'), self::DATE_FORMAT),
		]);
		$this->_addContentDataElement('CharacterSet', [
			"Name"			=> "Character Set",
			"Start"			=> 87,
			"Size"			=> 15,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "To be used if this file contains data in a character set other than ASCII.",
			"LookupTable"	=> "CharacterSet",
		]);
		$this->_addContentDataElement('Version', [
			"Name"			=> "Version",
			"Start"			=> 102,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Cwr version (2.2)",
		]);
		$this->_addContentDataElement('Revision', [
			"Name"			=> "Revision",
			"Start"			=> 105,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Cwr revision number",
		]);
		$this->_addContentDataElement('SoftwarePackage', [
			"Name"			=> "Software Package",
			"Start"			=> 108,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the software package from which the file originated",
			"DefaultValue"	=> self::APPLICATION_NAME,
		]);
		$this->_addContentDataElement('SoftwarePackageVersion', [
			"Name"			=> "Software Package Version",
			"Start"			=> 138,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Version of the software package from which the file originated",
			"DefaultValue"	=> self::APPLICATION_VERSION,
		]);


		$this->Exportables = [
			'RecordType',
			'SenderType',
			'SenderID',
			'SenderName',
			'EDIStandardVersionNumber',
			'CreationDate',
			'CreationTime',
			'TransmissionDate',
			'CharacterSet',
			'Version',
			'Revision',
			'SoftwarePackage',
			'SoftwarePackageVersion',
		];

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setSenderType($value)
	{
		if($value && in_array($value, $this->__getSenderTypes())) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['SenderType']->setValue($value);
		}
		return $this;
	}

	public function setSenderID($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['SenderID']->setValue($value);
		}
		return $this;
	}

	public function setSenderName($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['SenderName']->setValue($value);
		}
		return $this;
	}

	public function setEDIStandardVersionNumber($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['RecordType']->setValue($EDIStandardVersionNumber);
		}
		return $this;
	}

	public function setCreationDate($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['CreationDate']->setValue($value);
		}
		return $this;
	}

	public function setCreationTime($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['CreationTime']->setValue($value);
		}
		return $this;
	}

	public function setTransmissionDate($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['RecordType']->TransmissionDate($value);
		}
		return $this;
	}

	public function setCharacterSet($value)
	{
		if($value && in_array($value, $this->__getCharacterSets())) {
			$value = strtoupper(trim((string) $value));

			$this->_data['Content']['CharacterSet']->setValue($value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getSenderType() {
		return $this->_data['Content']['SenderType']->getValue();
	}
	public function getSenderID() {
		return $this->_data['Content']['SenderID']->getValue();
	}
	public function getSenderName() {
		return $this->_data['Content']['SenderName']->getValue();
	}
	public function getEDIStandardVersionNumber() {
		return $this->_data['Content']['EDIStandardVersionNumber']->getValue();
	}
	public function getCreationDate() {
		return $this->_data['Content']['CreationDate']->getValue();
	}
	public function getCreationTime() {
		return $this->_data['Content']['CreationTime']->getValue();
	}
	public function getTransmissionDate() {
		return $this->_data['Content']['TransmissionDate']->getValue();
	}
	public function getCharacterSet() {
		return $this->_data['Content']['CharacterSet']->getValue();
	}
	public function getVersion() {
		return $this->_data['Content']['Version']->getValue();
	}
	public function getRevision() {
		return $this->_data['Content']['Revision']->getValue();
	}
	public function getSoftwarePackage() {
		return $this->_data['Content']['SoftwarePackage']->getValue();
	}
	public function getSoftwarePackageVersion() {
		return $this->_data['Content']['SoftwarePackageVersion']->getValue();
	}
	


	protected function getValidationRules() {
		$ValidationRules_list = [];

		// TODO: Validation suppression

		/**
		 * 1. Record Type must be equal to HDR. (ER)
		 * 
		 */
		$ValidationRules_list['HDR_1'] = new Rules\Key('RecordType', new Rules\AllOf(
			new Rules\Equals('HDR'),
		));


		/**
		 * 2. Sender Type must be equal to PB (publisher), SO (society), WR (writer), or AA (administrative agency) 
		 * 
		 * except where sender needs to use the Sender Type field to supply the leading 2 numbers of their IPNN. (ER)
		 */
		$ValidationRules_list['HDR_2'] = new Rules\Key('SenderType', new Rules\AllOf(
			new Rules\In($this->__getSenderTypes()),
		));


		/**
		 * 3. If Sender Type is equal to PB, WR, or AA, Sender ID must be entered and must match the assigned entry in the Cwr Sender ID and Codes Table 
		 * 
		 * and if Sender Type has the leading 2 numbers of the Sender’s IPNN, then Sender Type plus Sender ID must match the assigned entry in the Cwr Sender ID and Codes Table. (ER)
		 * 
		 */
		if(in_array(['PB', 'WR', 'AA'], $this->__get('SenderType'))) {
			$ValidationRules_list['HDR_3'] = new Rules\Key('SenderID', new Rules\AllOf(
				new Rules\NotBlank(),
				//new Rules\In($this->__getSenderIDs()), // todo
			));
		}

		
		/**
		 * 4. If Sender Type is equal to SO, Sender ID must be entered and must match an entry in the Society Code Table. (ER)
		 * 
		 */

		
		/**
		 * 5. If Sender Type is equal to PB, Sender Name must match the name on the corresponding entry in the Cwr Sender ID and Codes Table. (ER)
		 * 
		 */

		
		/**
		 * 6. If Sender Type is equal to SO, Sender Name must match the name on the corresponding entry in the Society Code Table. (ER)
		 * 
		 */

		
		/**
		 * 7. If Sender Type is equal to AA, Sender ID must contain the IPI# of the Publisher that the Administrative Agency is acting on behalf of. Note that transactions for multiple submitting publishers cannot be co-mingled in a single file. (ER)
		 * 
		 */

		
		/**
		 * 8. If Sender Type is equal to AA, Sender Name must match the name on the corresponding entry in the Publisher Code Table. (ER)
		 * 
		 */

		
		/**
		 * 9. EDI Standard Version Number must be equal to the constant value “01.10”. (ER)
		 * 
		 */
		$ValidationRules_list['HDR_9'] = new Rules\Key('EDIStandardVersionNumber', new Rules\AllOf(
			new Rules\Equals('01.10'),
		));

		
		/**
		 * 10. Creation Date must be a valid date. (ER)
		 * 
		 */
		$ValidationRules_list['HDR_10'] = new Rules\Key('CreationDate', new Rules\AllOf(
			new Rules\NotBlank(),
		));

		
		/**
		 * 11. Transmission Date must be a valid date. (ER)
		 * 
		 */
		$ValidationRules_list['HDR_10'] = new Rules\Key('TransmissionDate', new Rules\AllOf(
			new Rules\NotBlank(),
		));

		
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


		/**
		  * 15. Version if entered and must be 2.2 (ER)
		  *
		  */
		$ValidationRules_list['HDR_10'] = new Rules\Key('TransmissionDate', new Rules\AnyOf(
			new Rules\Blank(),
			new Rules\Equals("2.2"),
		));


		/**
		  * 16. Revision number if entered must be a valid Cwr version 2.2 revision number from the version number lookup table, the current value must be 1 (for this revision 1) (ER)
		  *
		  */


		return $ValidationRules_list;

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