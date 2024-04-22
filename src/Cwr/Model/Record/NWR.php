<?php

declare(strict_types=1);

namespace Cwr\Model\Record;

use Cwr\Model;
use Cwr\Model\Record;
use Cwr\Data\DataElement;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class NWR extends BaseRecord
{
	private $TransactionGroup;

	public function __construct(\Cwr\Model\TransactionGroup $TransactionGroup)
	{
		parent::__construct('NWR');
		$this->type = parent::RECORD_TYPE_TRANSACTION_HEADER;

		$this->TransactionGroup = $TransactionGroup;
		

		// Create DataElements

		$this->_data['RecordPrefix'] = new DataElement([
			"Name"			=> "Record Prefix",
			"Start"			=> 1,
			"Size"			=> 19,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "Set Record Type = NWR (New Work Registration) for new registrations, REV (Revised Registration) for revisions, or ISW (Notification of ISWC) or EXC (Existing Work in Conflict) for outgoing notifications.",
			"DefaultValue"	=> "NWR",
		]);
		$this->_data['WorkTitle'] = new DataElement([
			"Name"			=> "Work Title",
			"Start"			=> 20,
			"Size"			=> 60,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "Name/Title of the work.",
		]);
		$this->_data['LanguageCode'] = new DataElement([
			"Name"			=> "Language Code",
			"Start"			=> 80,
			"Size"			=> 2,
			"Format"		=> "L",
			"Required"		=> "O",
			"Description"	=> "The code representing the language of this title. These values reside in the Language Code Table.",
		]);
		$this->_data['SubmitterWorkNumber'] = new DataElement([
			"Name"			=> "Submitter Work #",
			"Start"			=> 82,
			"Size"			=> 14,
			"Format"		=> "A",
			"Required"		=> "M",
			"Description"	=> "Number assigned to the work by the publisher submitting or receiving the file. This number must be unique for the publisher.",
		]);
		$this->_data['ISWC'] = new DataElement([
			"Name"			=> "ISWC",
			"Start"			=> 96,
			"Size"			=> 11,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "The International Standard Work Code assigned to this work.",
		]);
		$this->_data['CopyrightDate'] = new DataElement([
			"Name"			=> "Copyright Date",
			"Start"			=> 107,
			"Size"			=> 8,
			"Format"		=> "D",
			"Required"		=> "O",
			"Description"	=> "Original copyright date of the work.",
		]);
		$this->_data['CopyrightNumber'] = new DataElement([
			"Name"			=> "Copyright Number",
			"Start"			=> 115,
			"Size"			=> 12,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "Original copyright number of the work.",
		]);
		$this->_data['MusicalWorkDistribution'] = new DataElement([
			"Name"			=> "Musical Work Distribution",
			"Start"			=> 127,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "M",
			"Description"	=> "Describes the type of music as it applies to special distribution rules. Values for this field reside in the Musical Work Distribution Category Table.",
		]);
		$this->_data['Duration'] = new DataElement([
			"Name"			=> "Duration",
			"Start"			=> 130,
			"Size"			=> 6,
			"Format"		=> "T",
			"Required"		=> "C",
			"Description"	=> "Duration of the work in hours, minutes, and seconds. This field must be greater than zero if Musical Work Distribution Category is equal to SER. Note that some societies may also require duration for works where the Musical Work Distribution Category is equal to JAZ (e.g. BMI).",
		]);
		$this->_data['RecordedIndicator'] = new DataElement([
			"Name"			=> "Recorded Indicator",
			"Start"			=> 136,
			"Size"			=> 1,
			"Format"		=> "F",
			"Required"		=> "M",
			"Description"	=> "Indicates whether or not the work has ever been recorded.",
		]);
		$this->_data['TextMusicRelationship'] = new DataElement([
			"Name"			=> "Text Music Relationship",
			"Start"			=> 137,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "O",
			"Description"	=> "Indicates whether this work contains music, text, and/or both. Values reside in the Text Music Relationship Table.",
		]);
		$this->_data['CompositeType'] = new DataElement([
			"Name"			=> "Composite Type",
			"Start"			=> 140,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "O",
			"Description"	=> "If this is a composite work, this field will indicate the type of composite. Values reside in the Composite Type Table.",
		]);
		$this->_data['VersionType'] = new DataElement([
			"Name"			=> "Version Type",
			"Start"			=> 143,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "M",
			"Description"	=> "Indicates relationships between this work and other works. Note that this field is used to indicate whether or not this work is an arrangement. Values reside in the Version Type Table.",
		]);
		$this->_data['ExcerptType'] = new DataElement([
			"Name"			=> "Excerpt Type",
			"Start"			=> 146,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "O",
			"Description"	=> "If this is an excerpt, this field will indicate the type of excerpt. Values reside in the Excerpt Type Table.",
		]);
		$this->_data['MusicArrangement'] = new DataElement([
			"Name"			=> "Music Arrangement",
			"Start"			=> 149,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "C",
			"Description"	=> "If Version Type is equal to “MOD”, this field indicates the type of music arrangement. Values reside in the Music Arrangement Table.",
		]);
		$this->_data['LyricAdaptation'] = new DataElement([
			"Name"			=> "Lyric Adaptation",
			"Start"			=> 152,
			"Size"			=> 3,
			"Format"		=> "L",
			"Required"		=> "C",
			"Description"	=> "If Version Type is equal to “MOD”, this field indicates the type of lyric adaptation. Values reside in the Lyric Adaptation Table.",
		]);
		$this->_data['ContactName'] = new DataElement([
			"Name"			=> "Contact Name",
			"Start"			=> 155,
			"Size"			=> 30,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "The name of a business contact person at the organization that originated this transaction.",
			"DefaultValue"	=>	$this->getConfig('defaultContactName'),
		]);
		$this->_data['ContactID'] = new DataElement([
			"Name"			=> "Contact ID",
			"Start"			=> 185,
			"Size"			=> 10,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "An identifier associated with the contact person at the organization that originated this transaction.",
			"DefaultValue"	=>	$this->getConfig('defaultContactID'),
		]);
		$this->_data['CWRWorkType'] = new DataElement([
			"Name"			=> "CWR Work Type",
			"Start"			=> 195,
			"Size"			=> 2,
			"Format"		=> "L",
			"Required"		=> "O",
			"Description"	=> "These values reside in the CWR Work Type table.",
		]);
		$this->_data['GrandRightsIndicator'] = new DataElement([
			"Name"			=> "Grand Rights Ind",
			"Start"			=> 197,
			"Size"			=> 1,
			"Format"		=> "B",
			"Required"		=> "C",
			"Description"	=> "Indicates whether this work is originally intended for performance on stage. Note that this field is mandatory for registrations with the UK societies.",
		]);
		$this->_data['CompositeComponentCount'] = new DataElement([
			"Name"			=> "Composite Component Count",
			"Start"			=> 198,
			"Size"			=> 3,
			"Format"		=> "N",
			"Required"		=> "C",
			"Description"	=> "If Composite Type is entered, this field represents the number of components contained in this composite. Note that this is required for composite works where ASCAP is represented on the work.",
		]);
		$this->_data['PrintedEditionDate'] = new DataElement([
			"Name"			=> "Date of publication of printed edition",
			"Start"			=> 201,
			"Size"			=> 8,
			"Format"		=> "D",
			"Required"		=> "O",
			"Description"	=> "For registrations with GEMA: Indicates the date that the printed, new edition published by the submitting publisher appeared. This information is especially relevant for the notification of sub-published works by GEMA-sub-publishers.",
		]);
		$this->_data['ExceptionalClause'] = new DataElement([
			"Name"			=> "Exceptional Clause",
			"Start"			=> 209,
			"Size"			=> 1,
			"Format"		=> "F",
			"Required"		=> "O",
			"Description"	=> "For registrations with GEMA: By entering Y (Yes), the submitting GEMA-sub-publisher declares that the exceptional clause of the GEMA distribution rules with regard to printed editions applies (GEMA-Verteilungsplan A Anhang III).",
		]);
		$this->_data['OpusNumber'] = new DataElement([
			"Name"			=> "Opus Number",
			"Start"			=> 210,
			"Size"			=> 25,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "Indicates the number assigned to this work, usually by the composer. Part numbers are to be added with an # e.g. 28#3 (meaning Opus 28 part 3).",
		]);
		$this->_data['CatalogueNumber'] = new DataElement([
			"Name"			=> "Catalogue Number",
			"Start"			=> 235,
			"Size"			=> 25,
			"Format"		=> "A",
			"Required"		=> "O",
			"Description"	=> "The work catalogue number. The abbreviated name of the catalogue is to be added (like BWV, KV), without dots. Part numbers are to be added with an # e.g. KV 297#1 (meaning Köchel Verzeichnis Nr.297 part 1).",
		]);
		$this->_data['PriorityFlag'] = new DataElement([
			"Name"			=> "Priority Flag",
			"Start"			=> 260,
			"Size"			=> 1,
			"Format"		=> "F",
			"Required"		=> "O",
			"Description"	=> "Indicates that this work should be processed faster because it is on the charts, is by a well-known composer, etc.",
		]);

		$this->Exportables = [
			'RecordType',

			'RecordPrefix',
			'WorkTitle',
			'LanguageCode',
			'SubmitterWorkNumber',
			'ISWC',
			'CopyrightDate',
			'CopyrightNumber',
			'MusicalWorkDistribution',
			'Duration',
			'RecordedIndicator',
			'TextMusicRelationship',
			'CompositeType',
			'VersionType',
			'ExcerptType',
			'MusicArrangement',
			'LyricAdaptation',
			'ContactName',
			'ContactID',
			'CWRWorkType',
			'GrandRightsIndicator',
			'CompositeComponentCount',
			'PrintedEditionDate',
			'ExceptionalClause',
			'OpusNumber',
			'CatalogueNumber',
			'PriorityFlag',
		];

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setRecordPrefix($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['RecordPrefix']->setValue($value);
		}
		return $this;
	}

	public function setWorkTitle($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['WorkTitle']->setValue($value);
		}
		return $this;
	}

	public function setLanguageCode($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['LanguageCode']->setValue($value);
		}
		return $this;
	}

	public function setSubmitterWorkNumber($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['SubmitterWorkNumber']->setValue($value);
		}
		return $this;
	}

	public function setISWC($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['ISWC']->setValue($value);
		}
		return $this;
	}

	public function setCopyrightDate($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['CopyrightDate']->setValue($value);
		}
		return $this;
	}

	public function setCopyrightNumber($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['CopyrightNumber']->setValue($value);
		}
		return $this;
	}

	public function setMusicalWorkDistribution($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['MusicalWorkDistribution']->setValue($value);
		}
		return $this;
	}

	public function setDuration($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['Duration']->setValue($value);
		}
		return $this;
	}

	public function setRecordedIndicator($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['RecordedIndicator']->setValue($value);
		}
		return $this;
	}

	public function setTextMusicRelationship($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['TextMusicRelationship']->setValue($value);
		}
		return $this;
	}

	public function setCompositeType($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['CompositeType']->setValue($value);
		}
		return $this;
	}

	public function setVersionType($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['VersionType']->setValue($value);
		}
		return $this;
	}

	public function setExcerptType($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['ExcerptType']->setValue($value);
		}
		return $this;
	}

	public function setMusicArrangement($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['MusicArrangement']->setValue($value);
		}
		return $this;
	}

	public function setLyricAdaptation($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['LyricAdaptation']->setValue($value);
		}
		return $this;
	}

	public function setContactName($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['ContactName']->setValue($value);
		}
		return $this;
	}

	public function setContactID($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['ContactID']->setValue($value);
		}
		return $this;
	}

	public function setCWRWorkType($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['CWRWorkType']->setValue($value);
		}
		return $this;
	}

	public function setGrandRightsIndicator($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['GrandRightsIndicator']->setValue($value);
		}
		return $this;
	}

	public function setCompositeComponentCount($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['CompositeComponentCount']->setValue($value);
		}
		return $this;
	}

	public function setPrintedEditionDate($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['PrintedEditionDate']->setValue($value);
		}
		return $this;
	}

	public function setExceptionalClause($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['ExceptionalClause']->setValue($value);
		}
		return $this;
	}

	public function setOpusNumber($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['OpusNumber']->setValue($value);
		}
		return $this;
	}

	public function setCatalogueNumber($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['CatalogueNumber']->setValue($value);
		}
		return $this;
	}

	public function setPriorityFlag($value)
	{
		if($value) {
			$value = strtoupper(trim((string) $value));
			$this->_data['PriorityFlag']->setValue($value);
		}
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getRecordPrefix() {
		return $this->_data['RecordPrefix'];
	}
	public function getWorkTitle() {
		return $this->_data['WorkTitle'];
	}
	public function getLanguageCode() {
		return $this->_data['LanguageCode'];
	}
	public function getSubmitterWorkNumber() {
		return $this->_data['SubmitterWorkNumber'];
	}
	public function getISWC() {
		return $this->_data['ISWC'];
	}
	public function getCopyrightDate() {
		return $this->_data['CopyrightDate'];
	}
	public function getCopyrightNumber() {
		return $this->_data['CopyrightNumber'];
	}
	public function getMusicalWorkDistribution() {
		return $this->_data['MusicalWorkDistribution'];
	}
	public function getDuration() {
		return $this->_data['Duration'];
	}
	public function getRecordedIndicator() {
		return $this->_data['RecordedIndicator'];
	}
	public function getTextMusicRelationship() {
		return $this->_data['TextMusicRelationship'];
	}
	public function getCompositeType() {
		return $this->_data['CompositeType'];
	}
	public function getVersionType() {
		return $this->_data['VersionType'];
	}
	public function getExcerptType() {
		return $this->_data['ExcerptType'];
	}
	public function getMusicArrangement() {
		return $this->_data['MusicArrangement'];
	}
	public function getLyricAdaptation() {
		return $this->_data['LyricAdaptation'];
	}
	public function getContactName() {
		return $this->_data['ContactName'];
	}
	public function getContactID() {
		return $this->_data['ContactID'];
	}
	public function getCWRWorkType() {
		return $this->_data['CWRWorkType'];
	}
	public function getGrandRightsIndicator() {
		return $this->_data['GrandRightsIndicator'];
	}
	public function getCompositeComponentCount() {
		return $this->_data['CompositeComponentCount'];
	}
	public function getPrintedEditionDate() {
		return $this->_data['PrintedEditionDate'];
	}
	public function getExceptionalClause() {
		return $this->_data['ExceptionalClause'];
	}
	public function getOpusNumber() {
		return $this->_data['OpusNumber'];
	}
	public function getCatalogueNumber() {
		return $this->_data['CatalogueNumber'];
	}
	public function getPriorityFlag() {
		return $this->_data['PriorityFlag'];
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


		return $ValidationRules_list;

	}


	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	

	/*
	Language Code Table

	Musical Work Distribution Category Table

	Text Music Relationship Table

	Composite Type Table

	Version Type Table

	Music Arrangement Table

	CWR Work Type table
	*/


}