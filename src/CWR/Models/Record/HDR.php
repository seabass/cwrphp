<?php

declare(strict_types=1);

namespace CWR\Models\Record;

use CWR\Model;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class HDR extends CWR\Model\TransmissionGroup
{
	const EDI_VERSION = "01.10";

	protected $TransmissionGroup;

	public function __construct() {
		$this->TransmissionGroup = parent;
		
		// Create DataElements
		$this->data['SenderType'] = new CWR\DataElement([
			"Name"			=> "Sender Type",
			"Start"			=> 4,
			"Size"			=> 2,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "Indicates if the sender of the file is a society or a publisher. Values are PB = Publisher, SO = Society, AA = Administrative Agency, WR = Writer. If CWR Sender ID (IPNN) greater than 9 digits (without the 2 leading 0) then use Sender Type field to provide leading numbers of the CWR Sender ID.",
		]);
		$this->data['SenderID'] = new CWR\DataElement([
			"Name"			=> "Sender ID",
			"Start"			=> 6,
			"Size"			=> 9,
			"Format"		=> "N",
			"Required"		=> "M",
			"Description"	=> "If Sender Type is equal to PB, AA, or WR, the sender must enter their assigned CWR IPI # in this field. These values reside in the CWR Sender ID and Codes Table. If Sender Type is equal to SO, the sending society must enter their Society Code. These values reside in the Society Code Table. If CWR Sender ID (IPNN) greater than 9 digits then use Sender ID to provide remaining numbers of the CWR Sender ID.",
		]);
		$this->data['SenderName'] = new CWR\DataElement([
			"Name"			=> "Sender Name",
			"Start"			=> 15,
			"Size"			=> 45,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "The name of the sender (publisher, society, agency)",
		]);
		$this->data['EDIStandardVersionNumber'] = new CWR\DataElement([
			"Name"			=> "EDI Standard Version Number",
			"Start"			=> 60,
			"Size"			=> 5,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "Indicates which version of the header and trailer records was used to create the data in this file. This field must be set to 01.10 for this version of the standard.",
			"DefaultValue"	=> $this->EDI_VERSION, // this Class
		]);
		$this->data['CreationDate'] = new CWR\DataElement([
			"Name"			=> "Creation Date",
			"Start"			=> 65,
			"Size"			=> 8,
			"Format"		=> "D",
			"Required"		=> "M",
			"Description"	=> "The date that this file was created.",
		]);
		$this->data['CreationTime'] = new CWR\DataElement([
			"Name"			=> "Creation Time",
			"Start"			=> 73,
			"Size"			=> 6,
			"Format"		=> "T",
			"Required"		=> "M",
			"Description"	=> "The time of day that this file was created.",
		]);
		$this->data['TransmissionDate'] = new CWR\DataElement([
			"Name"			=> "Transmission Date",
			"Start"			=> 79,
			"Size"			=> 8,
			"Format"		=> "D",
			"Required"		=> "M",
			"Description"	=> "The date that this file was transmitted to all receiving entities.",
		]);
		$this->data['CharacterSet'] = new CWR\DataElement([
			"Name"			=> "Character Set",
			"Start"			=> 87,
			"Size"			=> 15,
			"Format"		=> "L",
			"Required"		=> "O",
			"Description"	=> "To be used if this file contains data in a character set other than ASCII.",
		]);
		$this->data['Version'] = new CWR\DataElement([
			"Name"			=> "Version",
			"Start"			=> 102,
			"Size"			=> 3,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "CWR version (2.2)",
		]);
		$this->data['Revision'] = new CWR\DataElement([
			"Name"			=> "Revision",
			"Start"			=> 105,
			"Size"			=> 3,
			"Format"		=> "N",
			"Required"		=> "O",
			"Description"	=> "CWR revision number",
		]);
		$this->data['SoftwarePackage'] = new CWR\DataElement([
			"Name"			=> "Software Package",
			"Start"			=> 108,
			"Size"			=> 30,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "Name of the software package from which the file originated",
		]);
		$this->data['SoftwarePackageVersion'] = new CWR\DataElement([
			"Name"			=> "Software Package Version",
			"Start"			=> 138,
			"Size"			=> 30,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "Version of the software package from which the file originated",
			"DefaultValue"	=> $this->CWR_VERSION, // from root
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
		if($value && in_array($value, $this->__getSenderTypes())) {
			$value = strtoupper(trim((string) $value));

			$this->data['SenderType']->setValue($value);
		}
		return $this;
	}

	public function setSenderID($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->data['SenderID']->setValue($value);
		}
		return $this;
	}

	public function setSenderName($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->data['SenderName']->setValue($value);
		}
		return $this;
	}

	public function setEDIStandardVersionNumber($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->data['RecordType']->setValue($EDIStandardVersionNumber);
		}
		return $this;
	}

	public function setCreationDate($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->data['CreationDate']->setValue($value);
		}
		return $this;
	}

	public function setCreationTime($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->data['CreationTime']->setValue($value);
		}
		return $this;
	}

	public function setTransmissionDate($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));

			$this->data['RecordType']->TransmissionDate($value);
		}
		return $this;
	}

	public function setCharacterSet($value)
	{
		if($value && in_array($value, $this->__getCharacterSets())) {
			$value = strtoupper(trim((string) $value));

			$this->data['CharacterSet']->setValue($value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getSenderType() {
		return $this->data['SenderType']->getValue();
	}
	public function getSenderID() {
		return $this->data['SenderID']->getValue();
	}
	public function getSenderName() {
		return $this->data['SenderName']->getValue();
	}
	public function getEDIStandardVersionNumber() {
		return $this->data['EDIStandardVersionNumber']->getValue();
	}
	public function getCreationDate() {
		return $this->data['CreationDate']->getValue();
	}
	public function getCreationTime() {
		return $this->data['CreationTime']->getValue();
	}
	public function getTransmissionDate() {
		return $this->data['TransmissionDate']->getValue();
	}
	public function getCharacterSet() {
		return $this->data['CharacterSet']->getValue();
	}
	public function getVersion() {
		return $this->data['Version']->getValue();
	}
	public function getRevision() {
		return $this->data['Revision']->getValue();
	}
	public function getSoftwarePackage() {
		return $this->data['SoftwarePackage']->getValue();
	}
	public function getSoftwarePackageVersion() {
		return $this->data['SoftwarePackageVersion']->getValue();
	}
	

	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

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
		 * 3. If Sender Type is equal to PB, WR, or AA, Sender ID must be entered and must match the assigned entry in the CWR Sender ID and Codes Table 
		 * 
		 * and if Sender Type has the leading 2 numbers of the Sender’s IPNN, then Sender Type plus Sender ID must match the assigned entry in the CWR Sender ID and Codes Table. (ER)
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
		 * 5. If Sender Type is equal to PB, Sender Name must match the name on the corresponding entry in the CWR Sender ID and Codes Table. (ER)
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
		 * 12. If the Sender Type is PB, the Sender ID must be for an approved CWR participant. (ER)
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
		  * 16. Revision number if entered must be a valid CWR version 2.2 revision number from the version number lookup table, the current value must be 1 (for this revision 1) (ER)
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
	 * If CWR Sender ID (IPNN) greater than 9 digits (without the 2 leading 0) then use Sender Type field to provide leading numbers of the CWR Sender ID.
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