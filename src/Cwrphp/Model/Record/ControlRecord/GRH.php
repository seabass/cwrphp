<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\ControlRecord;

use \Cwrphp\Model;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\CwrFormatter;
use \Cwrphp\Data\FormatData;

use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;


class GRH extends \Cwrphp\Model\Record\ControlRecord\BaseControlRecord
{
	private $Group;

	public function __construct(\Cwrphp\Model\Structure\Group $Group)
	{
		parent::__construct('GRH');

		$this->Group = $Group;

		// Create DataElements
		$this->_addContentDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "GRH = Group Header",
			"Value"			=> "GRH",
			"LookupTable"	=> "RecordType",
		]);
		$this->_addContentDataElement('TransactionType', [
			"Name"			=> "Transaction Type",
			"Start"			=> 4,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of transactions included in this group. Values for this field reside in the Transaction Type table.",
			"LookupTable"	=> 'TransactionType',
			"DynamicValue"	=> function() {
				return $this->Group->getTransactionType();
			},
		]);
		$this->_addContentDataElement('GroupID', [
			"Name"			=> "Group ID",
			"Start"			=> 7,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A unique sequential number for this group within this file. Group ID should start at 00001.",
			"DynamicValue"	=> function() {
				return $this->Group->getGroupID();
			},
		]);

		$this->_addContentDataElement('VersionNumber', [
			"Name"			=> "Version Number for this transaction type",
			"Start"			=> 12,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the version of the previously referred to transaction type that will follow within this group. For Cwr version 2.1, set to 02.10",
			"DynamicValue"	=> function() {				
				$CwrFormatter = new CwrFormatter;
				return $CwrFormatter->formatCWRVersionForGRH($this->getConfig("CWR_VERSION"));
			},
		]);
		$this->_addContentDataElement('BatchRequest', [
			"Name"			=> "Batch request",
			"Start"			=> 17,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "A unique sequential number to identify the group. This number is managed by the submitter to identify the group among multiple submission files",
		]);
		$this->_addContentDataElement('SubmissionType', [
			"Name"			=> "Submission/Distribution type",
			"Start"			=> 17,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Set to blank - Not used for Cwr",
		]);

		return $this;
	}




	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	
	public function setTransactionType($value)
	{
		$value = strtoupper(trim((string) $value));
		if($value && in_array($value, $this->__getTransactionTypes())) {

			$this->_data['Content']['TransactionType']->setValue($value);
		}
		return $this;
	}

	public function setTransactionVersionNumber($value)
	{
		$value = strtoupper(trim((string) $value));
		if($value) {
			$this->_data['Content']['TransactionVersionNumber']->setValue($value);
		}
		return $this;
	}

	public function setBatchRequest($value)
	{
		$value = strtoupper(trim((string) $value));
		if($value) {
			$this->_data['Content']['BatchRequest']->setValue($value);
		}
		return $this;
	}

	public function setSubmissionType($value)
	{
		$value = strtoupper(trim((string) $value));
		if($value) {
			$this->_data['Content']['SubmissionType']->setValue($value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getTransactionType() {
		return $this->_data['Content']['TransactionType']->getRawValue();
	}
	public function getTransactionVersionNumber() {
		return $this->_data['Content']['TransactionVersionNumber']->getRawValue();
	}
	public function getBatchRequest() {
		return $this->_data['Content']['BatchRequest']->getRawValue();
	}
	public function getSubmissionType() {
		return $this->_data['Content']['SubmissionType']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function getFieldLevelValidationRules()
	{
		return $this->_data['FieldLevelValidationRules'];
	}
	
	public function setFieldLevelValidationRules()
	{

		/*
		 * 1. Transaction Type must be entered and must match an entry in the Transaction Type table. (GR)
		 */

		$LookupProcessor_CharacterSet = new LookupProcessor('TransactionType');

		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "TransactionType",
			"ErrorLevel"	=> "GR",
			"Description"	=> "Transaction Type must be entered and must match an entry in the Transaction Type table. (GR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\In($LookupProcessor_TransactionType->getDataKeys()),
			),
		]);


		/*
		 * 2. Group ID must be entered, must start at 1, and must increment by 1 sequentially for each new group in the file. (GR)
		 */
		$this->addFieldLevelValidationRule(2, [
			"FieldName"		=> "GroupID",
			"ErrorLevel"	=> "GR",
			"Description"	=> "Group ID must be entered, must start at 1, and must increment by 1 sequentially for each new group in the file. (GR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);
		// TODO: Escalate to Transmission: StructureValidationRule
		/*
		array index calculation of current Record, find previous element
		flat array of Records
		*/


		/*
		 * 3. GRH records must follow either a GRT record or an HDR record. (ER)
		 */
		// TODO: Escalate to parent


		/*
		 * 4. For use of the Cwr version 2 as described in this document, the Version Number must be '02.20’. (GR)
		 */


		/*
		 * 5. Each Group Transaction type can only be used once per file. (GR)
		 */


		/*
		 * Note: Submission / Distribution Type is used only in the case of audio-visual transactions. This field will be ignored for Cwr transactions.
		 */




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
	protected function __getTransactionTypes() {
		return [
			"AGR",
			"NWR",
			"REV",
			"ISW",
			"EXC",
			"ACK",
		];
	}

}