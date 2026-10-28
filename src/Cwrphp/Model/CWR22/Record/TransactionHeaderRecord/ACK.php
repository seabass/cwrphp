<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\TransactionHeaderRecord;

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

final class ACK extends \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	public function __construct(\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup)
	{
		parent::__construct('ACK');

		$this->TransactionGroup = $TransactionGroup;


		// Create Records and Structures (in order of export)

		$this->_addRecord('MSGRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// The transaction this ACK refers to may follow (AGR, NWR, REV or EXC)
		$this->_addRecord('AGRRecord', null);
		$this->_addRecord('NWRRecord', null);
		$this->_addRecord('REVRecord', null);
		$this->_addRecord('EXCRecord', null);

		// Create DataElements
		$this->addPrefixData();



		$this->_addField('CreationDate', [
			"Name"			=> "Creation Date",
			"Start"			=> 20,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Creation Date of the original file that contained the transaction to which this ACK applies.",
		]);
		$this->_addField('CreationTime', [
			"Name"			=> "Creation Time",
			"Start"			=> 28,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Creation Time of the original file that contained the transaction to which this ACK applies.",
		]);
		$this->_addField('OriginalGroupID', [
			"Name"			=> "Original Group ID",
			"Start"			=> 34,
			"Size"			=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Group ID within which the original transaction to which this ACK applies. Note that if the ACK is a result of a HDR or TRL record problem, set this field to zeroes.",
		]);
		$this->_addField('OriginalTransactionSequenceNumber', [
			"Name"			=> "Original Transaction Sequence #",
			"Start"			=> 39,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Transaction Sequence # of the original transaction to which this ACK applies. Note that if the ACK is a result of a HDR or TRL record problem, set this field to zeroes.",
		]);
		$this->_addField('OriginalTransactionType', [
			"Name"			=> "Original Transaction Type",
			"Start"			=> 47,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Transaction Type of the original transaction to which this ACK applies. Note that if the ACK is a result of a HDR or TRL record problem, set this field to HDR or TRL (whichever is applicable).",
		]);
		$this->_addField('CreationTitle', [
			"Name"			=> "Creation Title",
			"Start"			=> 50,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The creation title as delivered by the submitter (i.e. the title of the musical work or audio visual production…). This field is required if the ACK is in response to an NWR or REV transaction.",
		]);
		$this->_addField('SubmitterCreationNumber', [
			"Name"			=> "Submitter Creation #",
			"Start"			=> 110,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The unique identifier assigned by the original submitter to this work. This field is required if the ACK is in response to a transaction.",
		]);
		$this->_addField('RecipientCreationNumber', [
			"Name"			=> "Recipient Creation #",
			"Start"			=> 130,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The unique identifier assigned by the recipient to this work. This field is required if the ACK is in response to a transaction and if the transaction status indicates that the recipient has accepted the work.",
		]);
		$this->_addField('ProcessingDate', [
			"Name"			=> "Processing Date",
			"Start"			=> 150,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The date this transaction or file was formally processed by the recipient.",
		]);
		$this->_addField('TransactionStatus', [
			"Name"			=> "Transaction Status",
			"Start"			=> 158,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The current status of this transaction. Values for this field reside in the Transaction Status Table.",
			"LookupTable"	=> "TransactionStatus",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countMSGRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['MSGRecords']);
	}
	public function createMSGRecord()
	{
		$MSG = $this->TransactionGroup->createDetailRecord('MSG', $this);
		$MSG->setTransactionSequenceNumber($this->countMSGRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['MSGRecords'][] = $MSG;
		return $MSG;
	}

	private function attachEmbeddedTransaction(string $RecordType)
	{
		$Record = $this->TransactionGroup->attachEmbeddedTransactionHeader($RecordType);
		$this->_data[Model::MODEL_TYPE_RECORD][$RecordType . 'Record'] = $Record;
		return $Record;
	}
	public function createAGRRecord()
	{
		return $this->attachEmbeddedTransaction('AGR');
	}
	public function createNWRRecord()
	{
		return $this->attachEmbeddedTransaction('NWR');
	}
	public function createREVRecord()
	{
		return $this->attachEmbeddedTransaction('REV');
	}
	public function createEXCRecord()
	{
		return $this->attachEmbeddedTransaction('EXC');
	}
	public function getEmbeddedTransaction()
	{
		foreach (['AGR', 'NWR', 'REV', 'EXC'] as $t) {
			if ($this->_data[Model::MODEL_TYPE_RECORD][$t . 'Record']) {
				return $this->_data[Model::MODEL_TYPE_RECORD][$t . 'Record'];
			}
		}
		return null;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setCreationDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationDate']->setValue($value);
		return $this;
	}
	public function setCreationTime($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationTime']->setValue($value);
		return $this;
	}
	public function setOriginalTransactionSequenceNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionSequenceNumber']->setValue($value);
		return $this;
	}
	public function setOriginalTransactionType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionType']->setValue($value);
		return $this;
	}
	public function setCreationTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CreationTitle']->setValue($value);
		return $this;
	}
	public function setSubmitterCreationNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterCreationNumber']->setValue($value);
		return $this;
	}
	public function setRecipientCreationNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecipientCreationNumber']->setValue($value);
		return $this;
	}
	public function setProcessingDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ProcessingDate']->setValue($value);
		return $this;
	}
	public function setTransactionStatus($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TransactionStatus']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getCreationDate($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationDate']->getRawValue();
	}
	public function getCreationTime($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationTime']->getRawValue();
	}
	public function getOriginalTransactionSequenceNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionSequenceNumber']->getRawValue();
	}
	public function getOriginalTransactionType($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OriginalTransactionType']->getRawValue();
	}
	public function getCreationTitle($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CreationTitle']->getRawValue();
	}
	public function getSubmitterCreationNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterCreationNumber']->getRawValue();
	}
	public function getRecipientCreationNumber($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecipientCreationNumber']->getRawValue();
	}
	public function getProcessingDate($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ProcessingDate']->getRawValue();
	}
	public function getTransactionStatus($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TransactionStatus']->getRawValue();
	}



	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{


		// TODO: Validation suppression



		/**
		 * 1. Only one NWR or REV or ISW or EXC is allowed per transaction. (TR)
		 */


		/**
		 * 2. If Record Type is equal to REV and this work has not been successfully registered with the receiving society in a CWR transaction, then the record type will be changed to NWR. (FR)
		 */


		/**
		 * 3. Edit Replaced
		 */


		/**
		 * 4. Total Ownership shares across all SPU and OPU records must be less than or equal to 05000 (50%) for PR Shares and must be less than or equal to 10000 (100%) for MR Shares and SR Shares. Note that a tolerance of plus or minus 00006 (.06%) is allowed. (TR)
		 */
		// Delegated to Group


		/**
		 * 5. Edit has been removed.
		 */


		/**
		 * 6. Edit has been removed
		 */


		/**
		 * 7. For each publisher controlled by the submitter that has collection shares, there must be at least one SPT record. (TR)
		 */


		/**
		 * 8. Detail records other than those listed in the Transaction Format table may not be submitted for this transaction (RR)
		 */


		/**
		 * 9. Total Ownership shares across all SWR and OWR records must be either 00000 (0%) or greater than or equal to 05000 (50%) for performing rights shares and less than or equal to 10000 (100%) for all rights. Note that a tolerance of plus or minus 00006 (.06%) is allowed. (TR)
		 */


		/**
		 * 10. If Version Type is equal to “MOD”, at least one SWR or OWR record must contain a Writer Designation Code equal to “AR” (Arranger), “AD”: (Adapter), “SR” (Sub-Arranger), “SA” (Sub-Author), or “TR” (Translator). (TR)
		 */


		/**
		 * 11. The total ownership shares for all writers and publishers for each right must total either 10000 (100%) plus or minus 00006 (0.06%) or 00000 (0%). (TR)
		 */


		/**
		 * 12. A transaction must contain at least one writer record, SWR, or OWR. (TR)
		 */


		/**
		 * 13. If Record Type is "NWR", the work can not previously have been sent and accepted on a CWR transaction. (TR)
		 */


		/**
		 * 14. The total of collection shares cannot exceed 100% for a given right for a territory. Note that a tolerance of plus or minus 00006 (.06%) is allowed. (TR)
		 */


		/**
		 * 15. There must be at least one writer (Writer Designation Code = “CA”, “A”, “C”) in a work. (TR)
		 */


		/**
		 * 16. A non-controlled publisher (OPU) can not appear in a chain started with a controlled original publisher (SPU). (TR)
		 */


		/**
		 * 17. There can only be one original publisher (Publisher Type = “E”) in a publisher chain. (TR)
		 */


		/**
		 * 18. Edit has been removed
		 */


		/**
		 * 19. Edit has been removed.
		 */


		/**
		 * 20. For each writer controlled by the submitter that has collection shares, there must be at least one SWT. (TR)
		 */


		/**
		 * 21. Edit has been removed.
		 */


		/**
		 * 22. The Transaction Record Type (e.g. NWR or REV) must be the same as the Transaction Type of the immediately preceding GRH record. (GR)
		 */


		/**
		 * 23. If Version Type is equal to “ORI”, there cannot be an SWR or OWR record that contains a Writer Designation Code equal to “AR” (Arranger), “AD”: (Adapter), “SR” (Sub-Arranger), “SA” (Sub-Author), or “TR” (Translator). (TR)
		 */


		/**
		 * 24. If all writers (SWR/OWR) are in the public domain, then the total ownership shares for performing rights must equal zero. (Since a PD work cannot be registered for performing rights). (TR)
		 */


		/**
		 * 25. For each SPU publisher chain (but not OPUs), the sum of at least one of PR Ownership Share, MR Ownership Share, or SR Ownership Share for SPU records with publisher type ‘E’ and ‘AQ’ must be greater than zero. (TR)
		 */


		/**
		 * 26. If an SPU record with publisher type “AQ” appears in a chain of title then the Ownership shares on the preceding Original publisher must be zero. (TR)
		 */


		/**
		 * 27. For performing rights: Within each chain of title, the sum of Collection Shares for any group of SPT records within a territory must equal the total of Ownership shares on the preceding Original Publisher and Acquirer SPU records provided:
		 *
		 * 		 • The Shares Changed when sub-published is ‘N’
		 * 		 • There is no interested party (SPU/POP/SWR/OWR) with a role code of ‘PA’ (income participant)
		 *
		 * 		 Note that a tolerance of plus or minus 00006 (.06%) is allowed. (TR)
		 */


		/**
		 * 		28. Edit Removed
		 */


		/**
		 * 		29. Edit Removed
		 */


		/**
		 * 30. For registrations to GEMA only - A work transaction must contain at least one SPU with either “PR Affiliation society” or “MR Affiliation society” set to 035 (GEMA), otherwise the work will be rejected with the transaction status set to “NP”. (TR – GEMA only)
		 */


		/**
		 * 31. For registrations to GEMA only – If all the Writer’s Last Names are entered as “DP” (i.e. Public Domain), then the work will be rejected with Transaction Status “NP”. (TR – GEMA only)
		 */


		/**
		 * 32. For registrations to Harry Fox only – A transaction must contain at least one SWR record. (TR – Harry Fox only)
		 */


		/**
		 * 33. Edit has been removed.
		 */


		/**
		 * 34. Edit has been removed
		 */


		/**
		 * 35. For registrations to SGAE only - All SPU records for Spanish sub-publishers must include a Society-assigned Agreement Number, or a Specific agreement must already have been notified to SGAE. (TR – SGAE only)
		 */


		/**
		 * 36. For Registrations to SGAE only - For SGAE territories, the total Ownership shares of non-controlled right-owners (OPUs and OWRs) and the Collection shares of controlled right-owners (SPTs and SWTs) must equal 100% for each right. Note that a tolerance of plus or minus 00006 (0.06%) is allowed. (TR – SGAE only)
		 */


		/**
		 * 37. For Registrations to SGAE only - For SGAE territories, the total of PR Ownership shares of Non-Controlled publishers (OPUs) and the PR Collection shares of controlled publishers (SPTs) must be less or equal to 50%. Note that a tolerance of plus or minus 00006 (0.06%) is allowed. (TR – SGAE only)
		 */


		/**
		 * 38. For registrations to SGAE only – If all the Writers are Public Domain, then the work will be rejected. (TR – SGAE only)
		 */


		/**
		 * 39. If CWR Work Type is equal to “FM”, the transaction must include an ORN (Work Origin) record with a Production Title. (TR)
		 */


		/**
		 * 40. For registrations to ABRAMUS and UBC only – all SPU records for final Sub-Publisher’s collecting shares in the territory of Brazil must include the start date of the sub-publishing agreement in the Society-assigned Agreement Number field. The date should be left-justified in the format YYYYMMDD, and the rest of the field should be left blank. Invalid dates will be rejected. (TR – ABRAMUS and UBC only)
		 */


		/**
		 * 41. For registrations to SACEM only - A work transaction must contain at least one SPU with either “PR Affiliation society” or “MR Affiliation society” set to 058 (SACEM), otherwise the work will be rejected with the transaction status set to “NP”. (TR – SACEM only).
		 */


		/**
		 * 42. For registration SIAE only – There must be at least one writer designation code of C or CA on a transaction. (TR – SIAE only)
		 */


		/**
		 * 43. The sequence of records within the transaction must be as follows: NWR/REV/ISW/EXC, SPU, NPN, SPT, OPT, OPU, NPN, OPT, SWR, NWN, SWT, PWR, OWR, NWN, OWT, PWR, ALT, NAT, EWT, NET, NOW, VER, NVT, NOW, PER, NPR, REC, ORN, INS, IND,COM, NCT, NOW, ARI, XRF (TR)
		 */


		/**
		 * 44. For any territory and any right type the total controlled collection (SPT/SWT)and non-controlled collection (OPT/OWT) must not be greater than 100. Note that a tolerance of plus 00006 (.06%) is allowed. (TR)
		 */


		/**
		 * 45. If the Text Music Relationship indicator is MUS (music only), then there should be no CA or A or SA or TR role codes among the work creators in SWR and OWR records (they should only be C or AR) (TR)
		 */


		/**
		 * 46. For registrations to ICE Societies only – If writer designation code AR on work, a different writer's designation code must be C or CA (TR – ICE only)
		 */


		/**
		 * 47. For registrations to ICE Societies only – If writer designation code SA on work, a different writer's designation code must be A or CA (TR – ICE only)
		 */


		/**
		 * 48. For registrations to MusicMark societies only. If SWR is BMI then any related publisher must be BMI or non-US PRO. If SWR is ASCAP then any related publisher must be ASCAP or non-US PRO (TR- MusicMark only)
		 */


		/**
		 * 49. For registrations to SGAE only. Part of the agreements hierarchy missed. There is no agreements link registered (notified) between original publisher and the submitter of the work (TR – SGAE only).
		 */


		/**
		 * 50. For registrations to SGAE only.The sub-publisher of the work is not the registered (notified) for the original publisher (TR – SGAE only).
		 */


		/**
		 * 51. For registrations to SGAE only.The shares for the sub-publisher are different from the shares registered (notified) in the agreement (TR – SGAE only).
		 */


		/**
		 * 52. For Registrations to ASCAP only: The sum of collection shares for the performing rights across all writers and publishers for the territory of US must equal 100% (plus or minus the usual tolerance). Note: if no OPT or OWT is present for the US, collection will be defaulted to ownership.
		 */


		/**
		 * 53. If Musical Work Distribution Category is equal to ‘SER’, the transaction must include an INS (Instrumentation Summary) record or an IND (Instrumentation Detail) record. (TR)
		 */



	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
