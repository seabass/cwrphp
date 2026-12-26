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
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\Validation\Support\Territories;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Model\CWR22\Structure\TransactionGroup;
use Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU;
use Cwrphp\Model\CWR22\Record\DetailRecord\SWR_or_OWR;
use Cwrphp\LookupProcessor;

abstract class NWR_REV_ISW_EXC extends \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord
{
	use PrefixHeader;

	public function __construct(
		$NWR_REV_ISW_EXC,
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup
	) {
		parent::__construct($NWR_REV_ISW_EXC);

		$this->TransactionGroup = $TransactionGroup;


		// Create Records and Structures (in order of export)

		// Controlled_Publisher_Info[]
		$this->_addRecord('SPURecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// Other_Publisher_Information[]
		$this->_addRecord('OPURecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// Controlled_Writer_Information[]
		$this->_addRecord('SWRRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// Other_Writer_Information[]
		$this->_addRecord('OWRRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// ALT_Alternate_Title[]
		$this->_addRecord('ALTRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// NAT_Non-Roman_Alphabet_Title
		$this->_addRecord('NATRecord', null);

		// Information_for_Excerpts
		$this->_addRecord('EWTRecord', null);

		// Information_for_Versions
		$this->_addRecord('VERRecord', null);

		// PER_Performing_Artist[]
		$this->_addRecord('PERRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// NPR_Performing Artist_in_Non-Roman_Alphabet[]
		$this->_addRecord('NPRRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// REC_Recording_Information
		$this->_addRecord('RECRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// ORN_Work_Origin
		$this->_addRecord('ORNRecord', null);

		// Instrumentation_Information[]
		$this->_addRecord('INSRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// Information_for_Components []
		$this->_addRecord('COMRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// ARI_Additional_Related_Information[]
		$this->_addRecord('ARIRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());

		// XRF_Work ID Cross Reference []
		$this->_addRecord('XRFRecords', new \Cwrphp\Model\CWR22\GenericDataStructure\Collection());


		// Create DataElements
		$this->addPrefixData();


		$this->_addField('WorkTitle', [
			"Name"			=> "Work Title",
			"Start"			=> 20,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name/Title of the work. May contain lower case from Rev3 on.",
			"MixedCaseSinceRevision" => 3,
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 80,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The code representing the language of this title. These values reside in the Language Code Table.",
			"LookupTable"	=> "Language",
		]);
		$this->_addField('SubmitterWorkNumber', [
			"Name"			=> "Submitter Work #",
			"Start"			=> 82,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number assigned to the work by the publisher submitting or receiving the file. This number must be unique for the publisher.",
		]);
		$this->_addField('ISWC', [
			"Name"			=> "ISWC",
			"Start"			=> 96,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The International Standard Work Code assigned to this work.",
		]);
		$this->_addField('CopyrightDate', [
			"Name"			=> "Copyright Date",
			"Start"			=> 107,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Original copyright date of the work.",
		]);
		$this->_addField('CopyrightNumber', [
			"Name"			=> "Copyright Number",
			"Start"			=> 115,
			"Size"			=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Original copyright number of the work.",
		]);
		$this->_addField('MusicalWorkDistribution', [
			"Name"			=> "Musical Work Distribution",
			"Start"			=> 127,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Describes the type of music as it applies to special distribution rules. Values for this field reside in the Musical Work Distribution Category Table.",
			"LookupTable"	=> "MusicWorkDistributionCategory",
		]);
		$this->_addField('Duration', [
			"Name"			=> "Duration",
			"Start"			=> 130,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Duration of the work in hours, minutes, and seconds. This field must be greater than zero if Musical Work Distribution Category is equal to SER. Note that some societies may also require duration for works where the Musical Work Distribution Category is equal to JAZ (e.g. BMI).",
		]);
		$this->_addField('RecordedIndicator', [
			"Name"			=> "Recorded Indicator",
			"Start"			=> 136,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether or not the work has ever been recorded.",
		]);
		$this->_addField('TextMusicRelationship', [
			"Name"			=> "Text Music Relationship",
			"Start"			=> 137,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether this work contains music, text, and/or both. Values reside in the Text Music Relationship Table.",
			"LookupTable"	=> "TextMusicRelationship",
		]);
		$this->_addField('CompositeType', [
			"Name"			=> "Composite Type",
			"Start"			=> 140,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If this is a composite work, this field will indicate the type of composite. Values reside in the Composite Type Table.",
			"LookupTable"	=> "CompositeType",
		]);
		$this->_addField('VersionType', [
			"Name"			=> "Version Type",
			"Start"			=> 143,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates relationships between this work and other works. Note that this field is used to indicate whether or not this work is an arrangement. Values reside in the Version Type Table.",
			"LookupTable"	=> "VersionType",
		]);
		$this->_addField('ExcerptType', [
			"Name"			=> "Excerpt Type",
			"Start"			=> 146,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "If this is an excerpt, this field will indicate the type of excerpt. Values reside in the Excerpt Type Table.",
			"LookupTable"	=> "ExcerptType",
		]);
		$this->_addField('MusicArrangement', [
			"Name"			=> "Music Arrangement",
			"Start"			=> 149,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If Version Type is equal to “MOD”, this field indicates the type of music arrangement. Values reside in the Music Arrangement Table.",
			"LookupTable"	=> "MusicArrangement",
		]);
		$this->_addField('LyricAdaptation', [
			"Name"			=> "Lyric Adaptation",
			"Start"			=> 152,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If Version Type is equal to “MOD”, this field indicates the type of lyric adaptation. Values reside in the Lyric Adaptation Table.",
			"LookupTable"	=> "LyricAdaptation",
		]);
		$this->_addField('ContactName', [
			"Name"			=> "Contact Name",
			"Start"			=> 155,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The name of a business contact person at the organization that originated this transaction.",
			"DefaultValue"	=>	$this->getConfig('defaultContactName'),
		]);
		$this->_addField('ContactID', [
			"Name"			=> "Contact ID",
			"Start"			=> 185,
			"Size"			=> 10,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "An identifier associated with the contact person at the organization that originated this transaction.",
			"DefaultValue"	=>	$this->getConfig('defaultContactID'),
		]);
		$this->_addField('CWRWorkType', [
			"Name"			=> "CWR Work Type",
			"Start"			=> 195,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "These values reside in the CWR Work Type table.",
			"LookupTable"	=> "WorkType",
		]);
		$this->_addField('GrandRightsIndicator', [
			"Name"			=> "Grand Rights Ind",
			"Start"			=> 197,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates whether this work is originally intended for performance on stage. Note that this field is mandatory for registrations with the UK societies.",
		]);
		$this->_addField('CompositeComponentCount', [
			"Name"			=> "Composite Component Count",
			"Start"			=> 198,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If Composite Type is entered, this field represents the number of components contained in this composite. Note that this is required for composite works where ASCAP is represented on the work.",
		]);
		$this->_addField('PrintedEditionDate', [
			"Name"			=> "Date of publication of printed edition",
			"Start"			=> 201,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "For registrations with GEMA: Indicates the date that the printed, new edition published by the submitting publisher appeared. This information is especially relevant for the notification of sub-published works by GEMA-sub-publishers.",
		]);
		$this->_addField('ExceptionalClause', [
			"Name"			=> "Exceptional Clause",
			"Start"			=> 209,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "For registrations with GEMA: By entering Y (Yes), the submitting GEMA-sub-publisher declares that the exceptional clause of the GEMA distribution rules with regard to printed editions applies (GEMA-Verteilungsplan A Anhang III).",
		]);
		$this->_addField('OpusNumber', [
			"Name"			=> "Opus Number",
			"Start"			=> 210,
			"Size"			=> 25,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the number assigned to this work, usually by the composer. Part numbers are to be added with an # e.g. 28#3 (meaning Opus 28 part 3).",
		]);
		$this->_addField('CatalogueNumber', [
			"Name"			=> "Catalogue Number",
			"Start"			=> 235,
			"Size"			=> 25,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The work catalogue number. The abbreviated name of the catalogue is to be added (like BWV, KV), without dots. Part numbers are to be added with an # e.g. KV 297#1 (meaning Köchel Verzeichnis Nr.297 part 1).",
		]);
		$this->_addField('PriorityFlag', [
			"Name"			=> "Priority Flag",
			"Start"			=> 260,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates that this work should be processed faster because it is on the charts, is by a well-known composer, etc.",
		]);

		// Fields for Version 2.2 R3: written only to files that declare revision 3 or later
		$this->_addField('RevocationIndicator', [
			"Name"			=> "Revocation Indicator",
			"Start"			=> 261,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether this work has been revoked.",
			"SinceRevision"	=> 3,
		]);
		$this->_addField('RevocationReason', [
			"Name"			=> "Revocation Reason",
			"Start"			=> 262,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates the reason of the revocation. The possible values are listed in the Work Revocation Reason Table.",
			"LookupTable"	=> "RevocationReason",
			"SinceRevision"	=> 3,
		]);
		$this->_addField('AnomalousWorkIndicator', [
			"Name"			=> "Anomalous Work Indicator",
			"Start"			=> 265,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether this work should be considered as anomalous.",
			"SinceRevision"	=> 3,
		]);
		$this->_addField('AnomalousWorkReason', [
			"Name"			=> "Anomalous Work Reason",
			"Start"			=> 266,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Indicates the reason why this work is considered as anomalous. The possible values are listed in the Anomalous Work Reason Table.",
			"LookupTable"	=> "AnomalousWorkReason",
			"SinceRevision"	=> 3,
		]);
		$this->_addField('AIIndicator', [
			"Name"			=> "AI Indicator",
			"Start"			=> 269,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates the use of AI in the creation of this work, specifying whether it applies to music, text, or both. The possible values are listed in the AI Indicator table.",
			"LookupTable"	=> "AIIndicator",
			"SinceRevision"	=> 3,
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SUB-RECORD COORDINATION
	 * ==============================================
	 */
	public function countSPURecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['SPURecords']);
	}
	public function createSPURecord()
	{
		$SPU = $this->TransactionGroup->createDetailRecord('SPU', $this);
		$SPU->setTransactionSequenceNumber($this->countSPURecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['SPURecords'][] = $SPU;
		return $SPU;
	}


	public function countOPURecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['OPURecords']);
	}
	public function createOPURecord()
	{
		$OPU = $this->TransactionGroup->createDetailRecord('OPU', $this);
		$OPU->setTransactionSequenceNumber($this->countOPURecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['OPURecords'][] = $OPU;
		return $OPU;
	}


	public function countSWRRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['SWRRecords']);
	}
	public function createSWRRecord()
	{
		$SWR = $this->TransactionGroup->createDetailRecord('SWR', $this);
		$SWR->setTransactionSequenceNumber($this->countSWRRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['SWRRecords'][] = $SWR;
		return $SWR;
	}


	public function countOWRRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['OWRRecords']);
	}
	public function createOWRRecord()
	{
		$OWR = $this->TransactionGroup->createDetailRecord('OWR', $this);
		$OWR->setTransactionSequenceNumber($this->countOWRRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['OWRRecords'][] = $OWR;
		return $OWR;
	}


	public function countALTRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['ALTRecords']);
	}
	public function createALTRecord()
	{
		$ALT = $this->TransactionGroup->createDetailRecord('ALT', $this);
		$ALT->setTransactionSequenceNumber($this->countALTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['ALTRecords'][] = $ALT;
		return $ALT;
	}


	public function createNATRecord()
	{
		$NAT = $this->TransactionGroup->createDetailRecord('NAT', $this);
		//$NAT->setTransactionSequenceNumber($this->countNATRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NATRecord'] = $NAT;
		return $NAT;
	}


	public function createEWTRecord()
	{
		$EWT = $this->TransactionGroup->createDetailRecord('EWT', $this);
		//$EWT->setTransactionSequenceNumber($this->countEWTRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['EWTRecord'] = $EWT;
		return $EWT;
	}


	public function createVERRecord()
	{
		$VER = $this->TransactionGroup->createDetailRecord('VER', $this);
		//$VER->setTransactionSequenceNumber($this->countVERRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['VERRecord'] = $VER;
		return $VER;
	}


	public function countPERRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['PERRecords']);
	}
	public function createPERRecord()
	{
		$PER = $this->TransactionGroup->createDetailRecord('PER', $this);
		$PER->setTransactionSequenceNumber($this->countPERRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['PERRecords'][] = $PER;
		return $PER;
	}


	public function countNPRRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['NPRRecords']);
	}
	public function createNPRRecord()
	{
		$NPR = $this->TransactionGroup->createDetailRecord('NPR', $this);
		$NPR->setTransactionSequenceNumber($this->countNPRRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['NPRRecords'][] = $NPR;
		return $NPR;
	}


	public function countRECRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['RECRecords']);
	}
	public function createRECRecord()
	{
		$REC = $this->TransactionGroup->createDetailRecord('REC', $this);
		$REC->setTransactionSequenceNumber($this->countRECRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['RECRecords'][] = $REC;
		return $REC;
	}


	public function createORNRecord()
	{
		$ORN = $this->TransactionGroup->createDetailRecord('ORN', $this);
		//$ORN->setTransactionSequenceNumber($this->countORNRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['ORNRecord'] = $ORN;
		return $ORN;
	}


	public function countINSRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['INSRecords']);
	}
	public function createINSRecord()
	{
		$INS = $this->TransactionGroup->createDetailRecord('INS', $this);
		$INS->setTransactionSequenceNumber($this->countINSRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['INSRecords'][] = $INS;
		return $INS;
	}


	public function countCOMRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['COMRecords']);
	}
	public function createCOMRecord()
	{
		$COM = $this->TransactionGroup->createDetailRecord('COM', $this);
		$COM->setTransactionSequenceNumber($this->countCOMRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['COMRecords'][] = $COM;
		return $COM;
	}


	public function countARIRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['ARIRecords']);
	}
	public function createARIRecord()
	{
		$ARI = $this->TransactionGroup->createDetailRecord('ARI', $this);
		$ARI->setTransactionSequenceNumber($this->countARIRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['ARIRecords'][] = $ARI;
		return $ARI;
	}


	public function countXRFRecords()
	{
		return sizeof($this->_data[Model::MODEL_TYPE_RECORD]['XRFRecords']);
	}
	public function createXRFRecord()
	{
		$XRF = $this->TransactionGroup->createDetailRecord('XRF', $this);
		$XRF->setTransactionSequenceNumber($this->countXRFRecords() + 1);

		$this->_data[Model::MODEL_TYPE_RECORD]['XRFRecords'][] = $XRF;
		return $XRF;
	}




	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setWorkTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['WorkTitle']->setValue($value);
		return $this;
	}

	public function setLanguageCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}

	public function setSubmitterWorkNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterWorkNumber']->setValue($value);
		return $this;
	}

	public function setISWC($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ISWC']->setValue(IswcFormatter::formatIswc($value));
		return $this;
	}

	public function setCopyrightDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CopyrightDate']->setValue($value);
		return $this;
	}

	public function setCopyrightNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CopyrightNumber']->setValue($value);
		return $this;
	}

	public function setMusicalWorkDistribution($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MusicalWorkDistribution']->setValue($value);
		return $this;
	}

	public function setDuration($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Duration']->setValue($value);
		return $this;
	}

	public function setRecordedIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordedIndicator']->setValue($value);
		return $this;
	}

	public function setTextMusicRelationship($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TextMusicRelationship']->setValue($value);
		return $this;
	}

	public function setCompositeType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CompositeType']->setValue($value);
		return $this;
	}

	public function setVersionType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['VersionType']->setValue($value);
		return $this;
	}

	public function setExcerptType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ExcerptType']->setValue($value);
		return $this;
	}

	public function setMusicArrangement($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MusicArrangement']->setValue($value);
		return $this;
	}

	public function setLyricAdaptation($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LyricAdaptation']->setValue($value);
		return $this;
	}

	public function setContactName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ContactName']->setValue($value);
		return $this;
	}

	public function setContactID($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ContactID']->setValue($value);
		return $this;
	}

	public function setCWRWorkType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CWRWorkType']->setValue($value);
		return $this;
	}

	public function setGrandRightsIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['GrandRightsIndicator']->setValue($value);
		return $this;
	}

	public function setCompositeComponentCount($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CompositeComponentCount']->setValue($value);
		return $this;
	}

	public function setPrintedEditionDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PrintedEditionDate']->setValue($value);
		return $this;
	}

	public function setExceptionalClause($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ExceptionalClause']->setValue($value);
		return $this;
	}

	public function setOpusNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OpusNumber']->setValue($value);
		return $this;
	}

	public function setCatalogueNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['CatalogueNumber']->setValue($value);
		return $this;
	}

	public function setPriorityFlag($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PriorityFlag']->setValue($value);
		return $this;
	}

	/**
	 * Rev3: the submitter revokes this work. Reason from the Revocation Reason table (NE, NM, NC, AN).
	 */
	public function setRevocation(bool $revoked = true, ?string $reason = null)
	{
		$this->setRevocationIndicator($revoked);
		$this->setRevocationReason($reason);
		return $this;
	}

	public function setRevocationIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RevocationIndicator']->setValue($value);
		return $this;
	}

	public function setRevocationReason($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RevocationReason']->setValue($value);
		return $this;
	}

	/**
	 * Rev3: the work is anomalous. Reason from the Anomalous Work Reason table (IPS, UNA).
	 */
	public function setAnomalousWork(bool $anomalous = true, ?string $reason = null)
	{
		$this->setAnomalousWorkIndicator($anomalous);
		$this->setAnomalousWorkReason($reason);
		return $this;
	}

	public function setAnomalousWorkIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AnomalousWorkIndicator']->setValue($value);
		return $this;
	}

	public function setAnomalousWorkReason($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AnomalousWorkReason']->setValue($value);
		return $this;
	}

	/**
	 * Rev3: AI used in the creation of the work, from the AI Indicator table: M (music), T (text), A (all).
	 */
	public function setAIIndicator($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AIIndicator']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getWorkTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['WorkTitle']->getRawValue();
	}
	public function getLanguageCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}
	public function getSubmitterWorkNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterWorkNumber']->getRawValue();
	}
	public function getISWC()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ISWC']->getRawValue();
	}
	public function getCopyrightDate()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CopyrightDate']->getRawValue();
	}
	public function getCopyrightNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CopyrightNumber']->getRawValue();
	}
	public function getMusicalWorkDistribution()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MusicalWorkDistribution']->getRawValue();
	}
	public function getDuration()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Duration']->getRawValue();
	}
	public function getRecordedIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordedIndicator']->getRawValue();
	}
	public function getTextMusicRelationship()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TextMusicRelationship']->getRawValue();
	}
	public function getCompositeType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CompositeType']->getRawValue();
	}
	public function getVersionType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['VersionType']->getRawValue();
	}
	public function getExcerptType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ExcerptType']->getRawValue();
	}
	public function getMusicArrangement()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MusicArrangement']->getRawValue();
	}
	public function getLyricAdaptation()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LyricAdaptation']->getRawValue();
	}
	public function getContactName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ContactName']->getRawValue();
	}
	public function getContactID()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ContactID']->getRawValue();
	}
	public function getCWRWorkType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CWRWorkType']->getRawValue();
	}
	public function getGrandRightsIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['GrandRightsIndicator']->getRawValue();
	}
	public function getCompositeComponentCount()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CompositeComponentCount']->getRawValue();
	}
	public function getPrintedEditionDate()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PrintedEditionDate']->getRawValue();
	}
	public function getExceptionalClause()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ExceptionalClause']->getRawValue();
	}
	public function getOpusNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OpusNumber']->getRawValue();
	}
	public function getCatalogueNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['CatalogueNumber']->getRawValue();
	}
	public function getPriorityFlag()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PriorityFlag']->getRawValue();
	}

	public function getRevocationIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RevocationIndicator']->getRawValue();
	}

	public function getRevocationReason()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RevocationReason']->getRawValue();
	}

	public function getAnomalousWorkIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AnomalousWorkIndicator']->getRawValue();
	}

	public function getAnomalousWorkReason()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AnomalousWorkReason']->getRawValue();
	}

	public function getAIIndicator()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AIIndicator']->getRawValue();
	}

	/**
	 * Whether the submitter controls at least one publisher (SPU) or writer (SWR) on the work.
	 */
	public function hasControlledParty(): bool
	{
		return count($this->getDetailRecordsOfType('SPU', 'SWR')) > 0;
	}



	/**
	 * ==============================================
	 * TRANSACTION HELPERS
	 * ==============================================
	 */

	/**
	 * Detail record types allowed in an NWR/REV/ISW/EXC transaction (Transaction Format table).
	 */
	public const ALLOWED_DETAIL_RECORDS = [
		'SPU', 'NPN', 'SPT', 'OPT', 'OPU', 'SWR', 'NWN', 'SWT', 'PWR', 'OWR', 'OWT',
		'ALT', 'NAT', 'EWT', 'NET', 'NOW', 'VER', 'NVT', 'PER', 'NPR', 'REC', 'ORN',
		'INS', 'IND', 'COM', 'NCT', 'ARI', 'XRF',
	];

	public function isEXC(): bool
	{
		return $this->getRecordType() === 'EXC';
	}

	/**
	 * @return \Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU[]
	 */
	public function getPublishers(): array
	{
		return $this->getDetailRecordsOfType('SPU', 'OPU');
	}

	/**
	 * @return \Cwrphp\Model\CWR22\Record\DetailRecord\SWR_or_OWR[]
	 */
	public function getWriters(): array
	{
		return $this->getDetailRecordsOfType('SWR', 'OWR');
	}

	/**
	 * Publisher chains keyed by Publisher Sequence #, each a list of SPU/OPU records in file order.
	 *
	 * @return array<int, \Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU[]>
	 */
	public function getPublisherChains(): array
	{
		$chains = [];
		foreach ($this->getPublishers() as $publisher) {
			$chains[(int) $publisher->getPublisherSequenceNumber()][] = $publisher;
		}
		return $chains;
	}

	/**
	 * Sum of a share getter over records.
	 */
	private static function total(array $records, string $getter): int
	{
		return Shares::sum($records, $getter);
	}

	/**
	 * Collection shares per country for a given right, summed over the given territory
	 * record owners (publishers and/or writers).
	 *
	 * @param array $parties records exposing getTerritoryRecords()
	 * @return array<int, int> country => share
	 */
	private static function collectionByCountry(array $parties, string $right): array
	{
		$result = [];
		foreach ($parties as $party) {
			foreach (Territories::sharesByCountry($party->getTerritoryRecords()) as $country => $shares) {
				$result[$country] = ($result[$country] ?? 0) + $shares[$right];
			}
		}
		return $result;
	}

	/**
	 * Whether a writer record represents the public domain.
	 */
	private static function isPublicDomainWriter($writer): bool
	{
		return $writer->getPRAffiliationSocietyNumber() === 0
			|| strtoupper(trim((string) $writer->getWriterLastName())) === 'DP';
	}

	private function hasPublisherAffiliatedWith(int $society): bool
	{
		foreach ($this->getPublishers() as $publisher) {
			if ($publisher->isSPU() && in_array($society, [$publisher->getPRAffiliationSocietyNumber(), $publisher->getMRSociety()], true)) {
				return true;
			}
		}
		return false;
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 4.2-4.5 NWR/REV/ISW/EXC Field Level)
	 * ==============================================
	 */
	public function edits(): array
	{
		$notExc = fn(NWR_REV_ISW_EXC $r) => !$r->isEXC(); // mandatory-field edits are bypassed for EXC
		$mod = fn(NWR_REV_ISW_EXC $r) => $r->getVersionType() === 'MOD';

		return [
			Edit::field(1, 'WorkTitle')->tr()
				->describe('Work Title must be entered.')
				->when($notExc)->mustBeEntered(),

			Edit::field(2, 'LanguageCode')->tr()
				->describe('Language Code, if entered, must match an entry in the Language Code Table.')
				->mustMatchLookup(),

			Edit::field(3, 'SubmitterWorkNumber')->tr()
				->describe('Submitter Work Number must be entered and must be unique for the party submitting the file.')
				->when($notExc)->mustBeEntered()
				->check(function (NWR_REV_ISW_EXC $r, $ctx) {
					$transmission = $ctx->getTransmission();
					$mine = trim((string) $r->getSubmitterWorkNumber());
					if (!$transmission || $mine === '') {
						return true;
					}
					foreach ($transmission->__getStructure('Groups') as $group) {
						if (!in_array($group->getTransactionType(), ['NWR', 'REV'], true)) {
							continue;
						}
						foreach ($group->__getStructure('TransactionGroups') as $tg) {
							$other = $tg->getTransaction();
							if ($other !== $r && trim((string) $other->getSubmitterWorkNumber()) === $mine) {
								return sprintf('Submitter Work Number %s is used by more than one work in this file', $mine);
							}
						}
					}
					return true;
				}),

			Edit::field(4, 'ISWC')->fr()->default(null)
				->describe('If ISWC is entered, it must be a valid ISWC.')
				->check(fn(NWR_REV_ISW_EXC $r) => $r->field('ISWC')->isEmpty() || Identifiers::isValidIswc((string) $r->getISWC())),

			Edit::field(5, 'CopyrightDate')->fr()->default(null)
				->describe('Copyright Date must be a valid date.')
				->mustBeValidDate(),

			Edit::field(6, 'MusicalWorkDistribution')->tr()
				->describe('Musical Work Distribution Category must be entered and it must match an entry in the Musical Work Distribution Category table.')
				->when($notExc)->mustBeEntered()->mustMatchLookup(),

			Edit::field(7, 'Duration')->tr()
				->describe('If Musical Work Distribution Category is equal to "SER", Duration must be greater than zero and be a valid combination of hours, minutes and seconds.')
				->when(fn(NWR_REV_ISW_EXC $r) => $r->getMusicalWorkDistribution() === 'SER')
				->check(fn(NWR_REV_ISW_EXC $r) => is_int($r->getDuration()) && $r->getDuration() > 0),

			Edit::field(8, 'Duration')->fr()->default(null)
				->describe('If Music Work Distribution Category is not equal to "SER", and Duration is entered, it must be a valid combination of hours, minutes, and seconds.')
				->when(fn(NWR_REV_ISW_EXC $r) => $r->getMusicalWorkDistribution() !== 'SER')
				->mustBeValidTime(),

			Edit::field(9, 'RecordedIndicator')->fr()->default('U')
				->describe('Recorded Indicator must be equal to "Y", "N", or "U".')
				->when($notExc)->mustBeEntered()->mustBeIn(['Y', 'N', 'U']),

			Edit::field(10, 'TextMusicRelationship')->fr()->default(null)
				->describe('If Text Music Relationship is entered, it must match an entry in the Text Music Relationship table.')
				->mustMatchLookup(),

			Edit::field(11, 'CompositeType')->fr()->default(null)
				->describe('If Composite Type is entered, it must match an entry on the Composite Type table.')
				->mustMatchLookup(),

			Edit::field(12, 'VersionType')->tr()
				->describe('Version Type must be entered and must match an entry on the Version Type table.')
				->when($notExc)->mustBeEntered()->mustMatchLookup(),

			Edit::field(13, 'ExcerptType')->fr()->default(null)
				->describe('If Excerpt Type is entered, it must match an entry on the Excerpt Type table.')
				->mustMatchLookup(),

			Edit::field(14, 'MusicArrangement')->tr()
				->describe('If Version Type is equal to "MOD", Music Arrangement must be entered and must match an entry in the Music Arrangement table.')
				->when($mod)->mustBeEntered()->mustMatchLookup(),

			Edit::field(15, 'LyricAdaptation')->tr()
				->describe('If Version Type is equal to "MOD", Lyric Adaptation must be entered and must match an entry in the Lyric Adaptation table.')
				->when($mod)->mustBeEntered()->mustMatchLookup(),

			Edit::field(16, 'GrandRightsIndicator')->fr()->default(null)
				->describe('If entered, Grand Rights Ind. must be equal to "Y" or "N".')
				->mustBeIn(['Y', 'N']),

			Edit::field(17, 'CWRWorkType')->fr()->default(null)
				->describe('When entered, CWR Work Type must match an entry in the CWR Work Type table.')
				->mustMatchLookup(),

			Edit::field(18, 'CompositeComponentCount')->tr()
				->describe('If Composite Type is entered, Composite Component Count must be entered.')
				->when(fn(NWR_REV_ISW_EXC $r) => !$r->field('CompositeType')->isEmpty())
				->check(fn(NWR_REV_ISW_EXC $r) => is_int($r->getCompositeComponentCount()) && $r->getCompositeComponentCount() > 0),

			Edit::field(19, 'CompositeType')->tr()
				->describe('If Composite Component Count is entered, Composite Type must be entered.')
				->when(fn(NWR_REV_ISW_EXC $r) => is_int($r->getCompositeComponentCount()) && $r->getCompositeComponentCount() > 0)
				->mustBeEntered(),

			Edit::field(20, 'CompositeComponentCount')->tr()
				->describe('If entered, Composite Component Count must be numeric and must be greater than 1.')
				->when(fn(NWR_REV_ISW_EXC $r) => is_int($r->getCompositeComponentCount()) && $r->getCompositeComponentCount() > 0)
				->mustBeBetween(2, 999),

			Edit::field(21, 'Duration')->tr()->societies(Society::BMI)
				->describe('If Musical Work Distribution Category is equal to "JAZ" and BMI is represented on the work, duration must be greater than zero.')
				->when(function (NWR_REV_ISW_EXC $r) {
					if ($r->getMusicalWorkDistribution() !== 'JAZ') {
						return false;
					}
					foreach (array_merge($r->getPublishers(), $r->getWriters()) as $party) {
						if (in_array(Society::BMI, $party->getAffiliations(), true)) {
							return true;
						}
					}
					return false;
				})
				->check(fn(NWR_REV_ISW_EXC $r) => is_int($r->getDuration()) && $r->getDuration() > 0),

			Edit::field(22, 'MusicArrangement')->tr()
				->describe('If entered, Music Arrangement must match an entry in the Music Arrangement table.')
				->mustMatchLookup(),

			Edit::field(23, 'LyricAdaptation')->tr()
				->describe('If entered, Lyric Adaptation must match an entry in the Lyric Adaptation table.')
				->mustMatchLookup(),

			// Removed in Rev3, which allows upper and lower case in titles
			Edit::field(24, 'WorkTitle')->tr()->untilRevision(2)
				->describe("Work Title must contain only valid ASCII characters from within the 'Titles' section of the allowed CIS character set.")
				->check(fn(NWR_REV_ISW_EXC $r) => CharacterSets::isValidTitle(trim($r->field('WorkTitle')->getFormattedValue()))),

			Edit::field(28, 'ISWC')->fr()->default(null)->societies(Society::GEMA)
				->describe('If an ISWC number is entered and is part of the GEMA number block then that number must already be registered by GEMA.')
				->when(fn(NWR_REV_ISW_EXC $r) => !$r->field('ISWC')->isEmpty())
				->external('GEMA work database'),

			// Removed in Rev3; its number is reused by the revocation edit below
			Edit::field(29, 'ISWC')->fr()->default(null)->societies(Society::SACEM)->untilRevision(2)
				->describe('If an ISWC number is entered and is part of the SACEM number block then that number must already be registered by SACEM.')
				->when(fn(NWR_REV_ISW_EXC $r) => !$r->field('ISWC')->isEmpty())
				->external('SACEM work database'),

			// Version 2.2 R3 Edits
			Edit::field(29, 'RevocationReason')->tr()->sinceRevision(3)
				->describe("If Revocation Indicator is 'Y', the Revocation Reason must be entered and match an entry in the Revocation Reason table.")
				->when(fn(NWR_REV_ISW_EXC $r) => $r->getRevocationIndicator() === true)
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(30, 'RevocationIndicator')->tr()->sinceRevision(3)
				->describe("If Revocation Indicator is 'Y', the submitter must be identified as controlling at least one publisher or writer on the work.")
				->when(fn(NWR_REV_ISW_EXC $r) => $r->getRevocationIndicator() === true)
				->check(fn(NWR_REV_ISW_EXC $r) => $r->hasControlledParty()),

			Edit::field(31, 'AnomalousWorkReason')->tr()->sinceRevision(3)
				->describe("If Anomalous Work Indicator is 'Y', the Anomalous Work Reason must be entered and match an entry in the Anomalous Work Reason table.")
				->when(fn(NWR_REV_ISW_EXC $r) => $r->getAnomalousWorkIndicator() === true)
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(32, 'AnomalousWorkIndicator')->tr()->sinceRevision(3)
				->describe("If Anomalous Work Indicator is 'Y', the submitter must be identified as controlling at least one publisher or writer on the work.")
				->when(fn(NWR_REV_ISW_EXC $r) => $r->getAnomalousWorkIndicator() === true)
				->check(fn(NWR_REV_ISW_EXC $r) => $r->hasControlledParty()),

			Edit::field(33, 'AIIndicator')->tr()->sinceRevision(3)
				->describe('If entered, the AI Indicator must match an entry in the AI Indicator table.')
				->mustMatchLookup(),
		];
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 4.2-4.5 Transaction Level)
	 * Subject of each edit is the TransactionGroup.
	 * ==============================================
	 */
	public function transactionEdits(): array
	{
		// the work header these edits were collected from: the transaction header itself, or an NWR/REV/EXC embedded in an ACK
		$header = fn(TransactionGroup $tg) => $this;
		$writersWithRole = fn(TransactionGroup $tg, array $roles) => array_filter($header($tg)->getWriters(), fn($w) => in_array($w->getWriterDesignationCode(), $roles, true));

		// Rev3 removed edit 48 (MusicMark, moved to PWR rule 22) and renumbered 49-53 to 50-54:
		// the same rule carries its Rev2 number up to revision 2 and its Rev3 number from revision 3.
		$renumbered = fn(int $rev2Number, callable $define) => [
			$define(Edit::transaction($rev2Number))->untilRevision(2),
			$define(Edit::transaction($rev2Number + 1))->sinceRevision(3),
		];

		return [
			Edit::transaction(4)->tr()
				->describe('Total Ownership shares across all SPU and OPU records must be less than or equal to 05000 (50%) for PR Shares and must be less than or equal to 10000 (100%) for MR Shares and SR Shares (tolerance 00006).')
				->check(function (TransactionGroup $tg) use ($header) {
					$publishers = $header($tg)->getPublishers();
					$pr = self::total($publishers, 'getPROwnershipShare');
					$mr = self::total($publishers, 'getMROwnershipShare');
					$sr = self::total($publishers, 'getSROwnershipShare');
					if (!Shares::atMostWithinTolerance($pr, Shares::HALF)) {
						return 'Publisher PR ownership totals ' . Shares::percent($pr) . ', maximum is 50.00%';
					}
					if (!Shares::atMostWithinTolerance($mr, Shares::FULL)) {
						return 'Publisher MR ownership totals ' . Shares::percent($mr) . ', maximum is 100.00%';
					}
					if (!Shares::atMostWithinTolerance($sr, Shares::FULL)) {
						return 'Publisher SR ownership totals ' . Shares::percent($sr) . ', maximum is 100.00%';
					}
					return true;
				}),

			Edit::transaction(7)->tr()
				->describe('For each publisher controlled by the submitter that has collection shares, there must be at least one SPT record.')
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getPublishers() as $publisher) {
						if ($publisher->isSPU() && count($publisher->getSPTRecords()) === 0) {
							return sprintf('SPU %s (%s) has no SPT record', $publisher->getInterestedPartyNumber(), $publisher->getPublisherName());
						}
					}
					return true;
				}),

			Edit::transaction(8)->rr()
				->describe('Detail records other than those listed in the Transaction Format table may not be submitted for this transaction.')
				->check(function (TransactionGroup $tg) {
					foreach ($tg->getDetailRecords() as $record) {
						// inside an ACK the transaction also holds the ACK's MSG records and the embedded work header(s)
						if ($record->getRecordType() === 'MSG' || method_exists($record, 'transactionEdits')) {
							continue;
						}
						if (!in_array($record->getRecordType(), self::ALLOWED_DETAIL_RECORDS, true)) {
							return sprintf('Record type %s is not allowed in a work registration', $record->getRecordType());
						}
					}
					return true;
				}),

			Edit::transaction(9)->tr()
				->describe('Total Ownership shares across all SWR and OWR records must be either 00000 (0%) or greater than or equal to 05000 (50%) for performing rights shares and less than or equal to 10000 (100%) for all rights (tolerance 00006).')
				->check(function (TransactionGroup $tg) use ($header) {
					$writers = $header($tg)->getWriters();
					$pr = self::total($writers, 'getPROwnershipShare');
					if (!Shares::zeroOrAtLeast($pr, Shares::HALF)) {
						return 'Writer PR ownership totals ' . Shares::percent($pr) . ', must be 0% or at least 50.00%';
					}
					foreach (['PR' => $pr, 'MR' => self::total($writers, 'getMROwnershipShare'), 'SR' => self::total($writers, 'getSROwnershipShare')] as $right => $sum) {
						if (!Shares::atMostWithinTolerance($sum, Shares::FULL)) {
							return "Writer {$right} ownership totals " . Shares::percent($sum) . ', maximum is 100.00%';
						}
					}
					return true;
				}),

			Edit::transaction(10)->tr()
				->describe('If Version Type is equal to "MOD", at least one SWR or OWR record must contain a Writer Designation Code equal to "AR", "AD", "SR", "SA", or "TR".')
				->when(fn(TransactionGroup $tg) => $header($tg)->getVersionType() === 'MOD')
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, SWR_or_OWR::MODIFIER_ROLES)) > 0),

			Edit::transaction(11)->tr()
				->describe('The total ownership shares for all writers and publishers for each right must total either 10000 (100%) plus or minus 00006 (0.06%) or 00000 (0%).')
				->check(function (TransactionGroup $tg) use ($header) {
					$parties = array_merge($header($tg)->getPublishers(), $header($tg)->getWriters());
					foreach (['PR' => 'getPROwnershipShare', 'MR' => 'getMROwnershipShare', 'SR' => 'getSROwnershipShare'] as $right => $getter) {
						$sum = self::total($parties, $getter);
						if ($sum !== 0 && !Shares::equalsWithinTolerance($sum, Shares::FULL)) {
							return "{$right} ownership totals " . Shares::percent($sum) . ', must be 0% or 100.00%';
						}
					}
					return true;
				}),

			Edit::transaction(12)->tr()
				->describe('A transaction must contain at least one writer record, SWR, or OWR.')
				->when(fn(TransactionGroup $tg) => !$header($tg)->isEXC())
				->check(fn(TransactionGroup $tg) => count($header($tg)->getWriters()) > 0),

			Edit::transaction(13)->tr()
				->describe('If Record Type is "NWR", the work can not previously have been sent and accepted on a CWR transaction.')
				->when(fn(TransactionGroup $tg) => $header($tg)->getRecordType() === 'NWR')
				->external("the receiving society's work database"),

			Edit::transaction(14)->tr()
				->describe('The total of collection shares cannot exceed 100% for a given right for a territory (tolerance 00006).')
				->check(function (TransactionGroup $tg) use ($header) {
					$parties = array_merge($header($tg)->getPublishers(), $header($tg)->getWriters());
					foreach (['PR', 'MR', 'SR'] as $right) {
						foreach (self::collectionByCountry($parties, $right) as $country => $sum) {
							if (!Shares::atMostWithinTolerance($sum, Shares::FULL)) {
								return sprintf('%s collection in territory %s totals %s', $right, $country, Shares::percent($sum));
							}
						}
					}
					return true;
				}),

			Edit::transaction(15)->tr()
				->describe('There must be at least one writer (Writer Designation Code = "CA", "A", "C") in a work.')
				->when(fn(TransactionGroup $tg) => !$header($tg)->isEXC())
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, SWR_or_OWR::CREATOR_ROLES)) > 0),

			Edit::transaction(16)->tr()
				->describe('A non-controlled publisher (OPU) can not appear in a chain started with a controlled original publisher (SPU).')
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getPublisherChains() as $sequence => $chain) {
						if ($chain[0]->isSPU()) {
							foreach ($chain as $publisher) {
								if ($publisher->isOPU()) {
									return sprintf('Publisher chain %d starts with an SPU but contains an OPU', $sequence);
								}
							}
						}
					}
					return true;
				}),

			Edit::transaction(17)->tr()
				->describe('There can only be one original publisher (Publisher Type = "E") in a publisher chain.')
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getPublisherChains() as $sequence => $chain) {
						$originals = count(array_filter($chain, fn($p) => $p->getPublisherType() === 'E'));
						if ($originals > 1) {
							return sprintf('Publisher chain %d has %d original publishers', $sequence, $originals);
						}
					}
					return true;
				}),

			Edit::transaction(20)->tr()
				->describe('For each writer controlled by the submitter that has collection shares, there must be at least one SWT.')
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getWriters() as $writer) {
						if ($writer->isSWR() && count($writer->getTerritoryRecords()) === 0) {
							return sprintf('SWR %s (%s) has no SWT record', $writer->getInterestedPartyNumber(), $writer->getWriterLastName());
						}
					}
					return true;
				}),

			Edit::transaction(23)->tr()
				->describe('If Version Type is equal to "ORI", there cannot be an SWR or OWR record that contains a Writer Designation Code equal to "AR", "AD", "SR", "SA", or "TR".')
				->when(fn(TransactionGroup $tg) => $header($tg)->getVersionType() === 'ORI')
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, SWR_or_OWR::MODIFIER_ROLES)) === 0),

			Edit::transaction(24)->tr()
				->describe('If all writers (SWR/OWR) are in the public domain, then the total ownership shares for performing rights must equal zero.')
				->when(function (TransactionGroup $tg) use ($header) {
					$writers = $header($tg)->getWriters();
					if (!$writers) {
						return false;
					}
					foreach ($writers as $writer) {
						if (!self::isPublicDomainWriter($writer)) {
							return false;
						}
					}
					return true;
				})
				->check(fn(TransactionGroup $tg) => self::total(array_merge($header($tg)->getPublishers(), $header($tg)->getWriters()), 'getPROwnershipShare') === 0),

			Edit::transaction(25)->tr()
				->describe("For each SPU publisher chain (but not OPUs), the sum of at least one of PR Ownership Share, MR Ownership Share, or SR Ownership Share for SPU records with publisher type 'E' and 'AQ' must be greater than zero.")
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getPublisherChains() as $sequence => $chain) {
						if (!$chain[0]->isSPU()) {
							continue;
						}
						$owners = array_filter($chain, fn($p) => in_array($p->getPublisherType(), SPU_or_OPU::OWNING_PUBLISHER_TYPES, true));
						if (self::total($owners, 'getPROwnershipShare') + self::total($owners, 'getMROwnershipShare') + self::total($owners, 'getSROwnershipShare') === 0) {
							return sprintf('Publisher chain %d has no ownership shares on its original publisher/acquirer', $sequence);
						}
					}
					return true;
				}),

			Edit::transaction(26)->tr()
				->describe('If an SPU record with publisher type "AQ" appears in a chain of title then the Ownership shares on the preceding Original publisher must be zero.')
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getPublisherChains() as $sequence => $chain) {
						$original = null;
						foreach ($chain as $publisher) {
							if ($publisher->getPublisherType() === 'E') {
								$original = $publisher;
							}
							if ($publisher->getPublisherType() === 'AQ' && $original && $original->hasOwnershipShares()) {
								return sprintf('Publisher chain %d has an acquirer but its original publisher still holds ownership shares', $sequence);
							}
						}
					}
					return true;
				}),

			Edit::transaction(27)->tr()
				->describe("For performing rights: within each chain of title, the sum of Collection Shares for any group of SPT records within a territory must equal the total of Ownership shares on the preceding Original Publisher and Acquirer SPU records, provided Shares Changed is 'N' and there is no income participant (tolerance 00006).")
				->check(function (TransactionGroup $tg) use ($header) {
					$work = $header($tg);
					foreach (array_merge($work->getPublishers(), $work->getWriters()) as $party) {
						$role = $party instanceof SPU_or_OPU ? $party->getPublisherType() : $party->getWriterDesignationCode();
						if ($role === 'PA') {
							return true; // income participant on the work: edit does not apply
						}
					}
					foreach ($work->getPublisherChains() as $sequence => $chain) {
						if (!$chain[0]->isSPU()) {
							continue;
						}
						foreach ($chain as $publisher) {
							foreach ($publisher->getTerritoryRecords() as $territory) {
								if ($territory->getSharesChange() === true) {
									continue 3; // shares change in this chain: edit does not apply
								}
							}
						}
						$owners = array_filter($chain, fn($p) => in_array($p->getPublisherType(), SPU_or_OPU::OWNING_PUBLISHER_TYPES, true));
						$ownership = self::total($owners, 'getPROwnershipShare');
						foreach (self::collectionByCountry($chain, 'PR') as $country => $collection) {
							if (!Shares::equalsWithinTolerance($collection, $ownership)) {
								return sprintf('Publisher chain %d collects %s PR in territory %s but owns %s', $sequence, Shares::percent($collection), $country, Shares::percent($ownership));
							}
						}
					}
					return true;
				}),

			Edit::transaction(30)->tr()->societies(Society::GEMA)
				->describe('A work transaction must contain at least one SPU with either "PR Affiliation society" or "MR Affiliation society" set to 035 (GEMA), otherwise the work will be rejected with the transaction status set to "NP".')
				->check(fn(TransactionGroup $tg) => $header($tg)->hasPublisherAffiliatedWith(Society::GEMA)),

			Edit::transaction(31)->tr()->societies(Society::GEMA)
				->describe('If all the Writer\'s Last Names are entered as "DP" (Public Domain), then the work will be rejected with Transaction Status "NP".')
				->when(fn(TransactionGroup $tg) => count($header($tg)->getWriters()) > 0)
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getWriters() as $writer) {
						if (strtoupper(trim((string) $writer->getWriterLastName())) !== 'DP') {
							return true;
						}
					}
					return false;
				}),

			Edit::transaction(32)->tr()->societies(Society::HFA)
				->describe('A transaction must contain at least one SWR record.')
				->check(fn(TransactionGroup $tg) => count($tg->getDetailRecordsOfType('SWR')) > 0),

			Edit::transaction(35)->tr()->societies(Society::SGAE)
				->describe('All SPU records for Spanish sub-publishers must include a Society-assigned Agreement Number, or a Specific agreement must already have been notified to SGAE.')
				->external('agreements notified to SGAE'),

			Edit::transaction(36)->tr()->societies(Society::SGAE)
				->describe('For SGAE territories, the total Ownership shares of non-controlled right-owners (OPUs and OWRs) and the Collection shares of controlled right-owners (SPTs and SWTs) must equal 100% for each right (tolerance 00006).')
				->check(function (TransactionGroup $tg) use ($header) {
					$work = $header($tg);
					$controlled = array_merge($tg->getDetailRecordsOfType('SPU'), $tg->getDetailRecordsOfType('SWR'));
					$nonControlled = array_merge($tg->getDetailRecordsOfType('OPU'), $tg->getDetailRecordsOfType('OWR'));
					foreach (['PR' => 'getPROwnershipShare', 'MR' => 'getMROwnershipShare', 'SR' => 'getSROwnershipShare'] as $right => $getter) {
						$total = self::total($nonControlled, $getter) + (self::collectionByCountry($controlled, $right)[Territories::SPAIN] ?? 0);
						if ($total !== 0 && !Shares::equalsWithinTolerance($total, Shares::FULL)) {
							return sprintf('%s shares for Spain total %s', $right, Shares::percent($total));
						}
					}
					return true;
				}),

			Edit::transaction(37)->tr()->societies(Society::SGAE)
				->describe('For SGAE territories, the total of PR Ownership shares of Non-Controlled publishers (OPUs) and the PR Collection shares of controlled publishers (SPTs) must be less or equal to 50% (tolerance 00006).')
				->check(function (TransactionGroup $tg) {
					$total = self::total($tg->getDetailRecordsOfType('OPU'), 'getPROwnershipShare')
						+ (self::collectionByCountry($tg->getDetailRecordsOfType('SPU'), 'PR')[Territories::SPAIN] ?? 0);
					return Shares::atMostWithinTolerance($total, Shares::HALF) ? true : 'Publisher PR shares for Spain total ' . Shares::percent($total);
				}),

			Edit::transaction(38)->tr()->societies(Society::SGAE)
				->describe('If all the Writers are Public Domain, then the work will be rejected.')
				->when(fn(TransactionGroup $tg) => count($header($tg)->getWriters()) > 0)
				->check(function (TransactionGroup $tg) use ($header) {
					foreach ($header($tg)->getWriters() as $writer) {
						if (!self::isPublicDomainWriter($writer)) {
							return true;
						}
					}
					return false;
				}),

			Edit::transaction(39)->tr()
				->describe('If CWR Work Type is equal to "FM", the transaction must include an ORN (Work Origin) record with a Production Title.')
				->when(fn(TransactionGroup $tg) => $header($tg)->getCWRWorkType() === 'FM')
				->check(function (TransactionGroup $tg) {
					foreach ($tg->getDetailRecordsOfType('ORN') as $orn) {
						if (!$orn->field('ProductionTitle')->isEmpty()) {
							return true;
						}
					}
					return false;
				}),

			Edit::transaction(40)->tr()->societies(Society::ABRAMUS, Society::UBC)
				->describe("All SPU records for final Sub-Publisher's collecting shares in the territory of Brazil must include the start date of the sub-publishing agreement in the Society-assigned Agreement Number field (YYYYMMDD, left-justified).")
				->check(function (TransactionGroup $tg) {
					foreach ($tg->getDetailRecordsOfType('SPU') as $publisher) {
						if ($publisher->getPublisherType() !== 'SE' || !Territories::covers($publisher->getTerritoryRecords(), Territories::BRAZIL)) {
							continue;
						}
						$value = trim((string) $publisher->getSocietyassignedAgreementNumber());
						if (!preg_match('/^(\d{4})(\d{2})(\d{2})$/', substr($value, 0, 8), $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
							return sprintf('SPU %s collects in Brazil but its Society-assigned Agreement Number does not start with a valid YYYYMMDD date', $publisher->getInterestedPartyNumber());
						}
					}
					return true;
				}),

			Edit::transaction(41)->tr()->societies(Society::SACEM)
				->describe('A work transaction must contain at least one SPU with either "PR Affiliation society" or "MR Affiliation society" set to 058 (SACEM), otherwise the work will be rejected with the transaction status set to "NP".')
				->check(fn(TransactionGroup $tg) => $header($tg)->hasPublisherAffiliatedWith(Society::SACEM)),

			Edit::transaction(42)->tr()->societies(Society::SIAE)
				->describe('There must be at least one writer designation code of C or CA on a transaction.')
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, ['C', 'CA'])) > 0),

			Edit::transaction(43)->tr()
				->describe('The sequence of records within the transaction must be as follows: NWR/REV/ISW/EXC, SPU, NPN, SPT, OPT, OPU, NPN, OPT, SWR, NWN, SWT, PWR, OWR, NWN, OWT, PWR, ALT, NAT, EWT, NET, NOW, VER, NVT, NOW, PER, NPR, REC, ORN, INS, IND, COM, NCT, NOW, ARI, XRF.')
				->check(function (TransactionGroup $tg) {
					// Blocks in file order; a record may not start a block that precedes the current one.
					$stage = [
						'SPU' => 1, 'SPT' => 1,
						'OPU' => 2,
						'SWR' => 3, 'SWT' => 3,
						'OWR' => 4, 'OWT' => 4,
						'ALT' => 5, 'NAT' => 6, 'EWT' => 7, 'NET' => 7, 'VER' => 8, 'NVT' => 8,
						'PER' => 9, 'NPR' => 10, 'REC' => 11, 'ORN' => 12, 'INS' => 13, 'IND' => 13,
						'COM' => 14, 'NCT' => 14, 'ARI' => 15, 'XRF' => 16,
					];
					// Records that attach to whichever block is current
					$attached = [
						'NPN' => [1, 2], 'OPT' => [1, 2],
						'NWN' => [3, 4], 'PWR' => [3, 4],
						'NOW' => [7, 8, 14],
					];
					$current = 0;
					foreach ($tg->getDetailRecords() as $record) {
						$type = $record->getRecordType();
						$rsn = $record->getRecordSequenceNumber()->getRawValue();
						if (isset($attached[$type])) {
							if (!in_array($current, $attached[$type], true)) {
								return sprintf('%s record #%s does not follow a record it may attach to', $type, $rsn);
							}
							continue;
						}
						if (!isset($stage[$type])) {
							continue; // reported by edit 8
						}
						if ($stage[$type] < $current) {
							return sprintf('%s record #%s is out of sequence', $type, $rsn);
						}
						$current = $stage[$type];
					}
					return true;
				}),

			Edit::transaction(44)->since(2.2)->tr()
				->describe('For any territory and any right type the total controlled collection (SPT/SWT) and non-controlled collection (OPT/OWT) must not be greater than 100 (tolerance 00006).')
				->check(function (TransactionGroup $tg) use ($header) {
					$parties = array_merge($header($tg)->getPublishers(), $header($tg)->getWriters());
					foreach (['PR', 'MR', 'SR'] as $right) {
						foreach (self::collectionByCountry($parties, $right) as $country => $sum) {
							if (!Shares::atMostWithinTolerance($sum, Shares::FULL)) {
								return sprintf('%s controlled and non-controlled collection in territory %s totals %s', $right, $country, Shares::percent($sum));
							}
						}
					}
					return true;
				}),

			Edit::transaction(45)->since(2.2)->tr()
				->describe('If the Text Music Relationship indicator is MUS (music only), then there should be no CA or A or SA or TR role codes among the work creators in SWR and OWR records.')
				->when(fn(TransactionGroup $tg) => $header($tg)->getTextMusicRelationship() === 'MUS')
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, ['CA', 'A', 'SA', 'TR'])) === 0),

			Edit::transaction(46)->since(2.2)->tr()->societies(Society::ICE)
				->describe("If writer designation code AR on work, a different writer's designation code must be C or CA.")
				->when(fn(TransactionGroup $tg) => count($writersWithRole($tg, ['AR'])) > 0)
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, ['C', 'CA'])) > 0),

			Edit::transaction(47)->since(2.2)->tr()->societies(Society::ICE)
				->describe("If writer designation code SA on work, a different writer's designation code must be A or CA.")
				->when(fn(TransactionGroup $tg) => count($writersWithRole($tg, ['SA'])) > 0)
				->check(fn(TransactionGroup $tg) => count($writersWithRole($tg, ['A', 'CA'])) > 0),

			...$renumbered(49, fn(Edit $e) => $e->since(2.2)->tr()->societies(Society::SGAE)
				->describe('Part of the agreements hierarchy missed: there is no agreements link registered (notified) between original publisher and the submitter of the work.')
				->external('agreements notified to SGAE')),

			...$renumbered(50, fn(Edit $e) => $e->since(2.2)->tr()->societies(Society::SGAE)
				->describe('The sub-publisher of the work is not the registered (notified) for the original publisher.')
				->external('agreements notified to SGAE')),

			...$renumbered(51, fn(Edit $e) => $e->since(2.2)->tr()->societies(Society::SGAE)
				->describe('The shares for the sub-publisher are different from the shares registered (notified) in the agreement.')
				->external('agreements notified to SGAE')),

			...$renumbered(52, fn(Edit $e) => $e->since(2.2)->tr()->societies(Society::ASCAP)
				->describe('The sum of collection shares for the performing rights across all writers and publishers for the territory of US must equal 100% (tolerance 00006). If no OPT or OWT is present for the US, collection defaults to ownership.')
				->check(function (TransactionGroup $tg) use ($header) {
					$work = $header($tg);
					$total = 0;
					foreach (array_merge($work->getPublishers(), $work->getWriters()) as $party) {
						$byCountry = Territories::sharesByCountry($party->getTerritoryRecords());
						if (isset($byCountry[Territories::UNITED_STATES])) {
							$total += $byCountry[Territories::UNITED_STATES]['PR'];
						} elseif ($party->getRecordType() === 'OPU' || $party->getRecordType() === 'OWR') {
							$total += Shares::int($party->getPROwnershipShare());
						}
					}
					return Shares::equalsWithinTolerance($total, Shares::FULL) ? true : 'PR collection for the US totals ' . Shares::percent($total);
				})),

			...$renumbered(53, fn(Edit $e) => $e->since(2.2)->tr()
				->describe('If Musical Work Distribution Category is equal to "SER", the transaction must include an INS (Instrumentation Summary) record or an IND (Instrumentation Detail) record.')
				->when(fn(TransactionGroup $tg) => $header($tg)->getMusicalWorkDistribution() === 'SER')
				->check(fn(TransactionGroup $tg) => count($tg->getDetailRecordsOfType('INS', 'IND')) > 0)),

			Edit::transaction('ARI4')->since(2.2)->tr()->societies(Society::GEMA)
				->describe('ARI records with subject code GW are mandatory where the submitter has entered Yes in Exceptional Clause (society 035, right PER, subject GW).')
				->when(fn(TransactionGroup $tg) => $header($tg)->getExceptionalClause() === 'Y')
				->check(function (TransactionGroup $tg) {
					foreach ($tg->getDetailRecordsOfType('ARI') as $ari) {
						if ($ari->field('SocietyNumber')->getRawValue() === Society::GEMA && $ari->field('TypeOfRight')->getRawValue() === 'PER' && $ari->field('SubjectCode')->getRawValue() === 'GW') {
							return true;
						}
					}
					return false;
				}),
		];
	}
}
