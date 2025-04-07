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

final class NWR extends \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	public function __construct(\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup)
	{
		parent::__construct('NWR');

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
			"Description"	=> "Name/Title of the work.",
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
