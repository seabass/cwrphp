<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\TransactionHeaderRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\CRD22\Structure\TransactionGroup;

/**
 * MWN: Musical Work Notification Transaction Header (CRD 2.2 Rev0, 5.1)
 */
final class MWN extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/**
	 * Detail record types this transaction may contain, in no particular order.
	 */
	public const DETAIL_RECORD_TYPES = ['OIP', 'MDS', 'MDR', 'MDT', 'MIP', 'ICC', 'ADJ', 'FEO', 'WEP', 'WEA', 'WER', 'WBI', 'WUI'];

	public function __construct(TransactionGroup $TransactionGroup)
	{
		parent::__construct('MWN');

		$this->TransactionGroup = $TransactionGroup;

		$this->addPrefixData();

		$this->_addField('SocietyWorkIdentifier', [
			"Name"			=> "Society work identifier",
			"Start"			=> 20,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the work by the remitting society.",
		]);
		$this->_addField('OriginalWorkTitle', [
			"Name"			=> "Original work title",
			"Start"			=> 34,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Title of the work as registered by the creator.",
		]);
		$this->_addField('LocalWorkTitle', [
			"Name"			=> "Local work title",
			"Start"			=> 94,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title of a local version of the work if the local version has been used, otherwise blank.",
		]);
		$this->_addField('ISWC', [
			"Name"			=> "ISWC",
			"Start"			=> 154,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Work Code assigned to the work.",
		]);
		$this->_addField('CompositeWorkIndicator', [
			"Name"			=> "Composite work indicator",
			"Start"			=> 165,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates a single (= 1) or composite (= 2) work that is part of another work containing multiple works but not as samples; \"Single\" is assumed if absent.",
		]);
		$this->_addField('CompositeWorkIdentifier', [
			"Name"			=> "Composite work identifier",
			"Start"			=> 166,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Unique identifier of the composite work.",
		]);
		$this->_addField('CompositeWorkTitle', [
			"Name"			=> "Composite work title",
			"Start"			=> 180,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Title of the composite work.",
		]);
		$this->_addField('WorkPercentageOfComposite', [
			"Name"			=> "Work percentage of composite",
			"Start"			=> 240,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Should be provided where possible if composite work indicator is 2; percentage by duration of the work within the composite work.",
			"Decimals"		=> self::DECIMALS_PERCENTAGE,
		]);
		$this->_addField('InstrumentalOrVocalUse', [
			"Name"			=> "Instrumental or vocal use",
			"Start"			=> 248,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code indicating whether the performed version is instrumental or vocal: I = instrumental, V = vocal, U = unknown.",
		]);
		$this->_addField('MusicalWorkDistributionCategory', [
			"Name"			=> "Musical work distribution category (genre)",
			"Start"			=> 249,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Musical work distribution category (genre) of the work.",
			"LookupTable"	=> "CRD22\\MusicWorkDistributionCategory",
		]);
		$this->_addField('OpusNumber', [
			"Name"			=> "Opus number",
			"Start"			=> 252,
			"Size"			=> 25,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Opus number of the work.",
		]);
		$this->_addField('SongCodeOfPublisher', [
			"Name"			=> "Song code of publisher",
			"Start"			=> 277,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Publisher song code submitted when registered; meaningful only when the recipient is the registering publisher.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */

	public function createOIPRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\OIP
	{
		return $this->createDetail('OIP');
	}

	public function createMDSRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\MDS
	{
		return $this->createDetail('MDS');
	}

	public function createMDRRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\MDR
	{
		return $this->createDetail('MDR');
	}

	public function createMDTRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\MDT
	{
		return $this->createDetail('MDT');
	}

	public function createMIPRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\MIP
	{
		return $this->createDetail('MIP');
	}

	public function createICCRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\ICC
	{
		return $this->createDetail('ICC');
	}

	public function createADJRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\ADJ
	{
		return $this->createDetail('ADJ');
	}

	public function createFEORecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\FEO
	{
		return $this->createDetail('FEO');
	}

	public function createWEPRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\WEP
	{
		return $this->createDetail('WEP');
	}

	public function createWEARecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\WEA
	{
		return $this->createDetail('WEA');
	}

	public function createWERRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\WER
	{
		return $this->createDetail('WER');
	}

	public function createWBIRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\WBI
	{
		return $this->createDetail('WBI');
	}

	public function createWUIRecord(): \Cwrphp\Model\CRD22\Record\DetailRecord\WUI
	{
		return $this->createDetail('WUI');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\OIP[]
	 */
	public function getOIPRecords(): array
	{
		return $this->getDetailRecordsOfType('OIP');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\MDS[]
	 */
	public function getMDSRecords(): array
	{
		return $this->getDetailRecordsOfType('MDS');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\MDR[]
	 */
	public function getMDRRecords(): array
	{
		return $this->getDetailRecordsOfType('MDR');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\MDT[]
	 */
	public function getMDTRecords(): array
	{
		return $this->getDetailRecordsOfType('MDT');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\MIP[]
	 */
	public function getMIPRecords(): array
	{
		return $this->getDetailRecordsOfType('MIP');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\ICC[]
	 */
	public function getICCRecords(): array
	{
		return $this->getDetailRecordsOfType('ICC');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\ADJ[]
	 */
	public function getADJRecords(): array
	{
		return $this->getDetailRecordsOfType('ADJ');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\FEO[]
	 */
	public function getFEORecords(): array
	{
		return $this->getDetailRecordsOfType('FEO');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\WEP[]
	 */
	public function getWEPRecords(): array
	{
		return $this->getDetailRecordsOfType('WEP');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\WEA[]
	 */
	public function getWEARecords(): array
	{
		return $this->getDetailRecordsOfType('WEA');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\WER[]
	 */
	public function getWERRecords(): array
	{
		return $this->getDetailRecordsOfType('WER');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\WBI[]
	 */
	public function getWBIRecords(): array
	{
		return $this->getDetailRecordsOfType('WBI');
	}

	/**
	 * @return \Cwrphp\Model\CRD22\Record\DetailRecord\WUI[]
	 */
	public function getWUIRecords(): array
	{
		return $this->getDetailRecordsOfType('WUI');
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setSocietyWorkIdentifier($value = null)
	{
		$this->field('SocietyWorkIdentifier')->setValue($value);
		return $this;
	}
	public function setOriginalWorkTitle($value = null)
	{
		$this->field('OriginalWorkTitle')->setValue($value);
		return $this;
	}
	public function setLocalWorkTitle($value = null)
	{
		$this->field('LocalWorkTitle')->setValue($value);
		return $this;
	}
	public function setISWC($value = null)
	{
		$this->field('ISWC')->setValue($value);
		return $this;
	}
	public function setCompositeWorkIndicator($value = null)
	{
		$this->field('CompositeWorkIndicator')->setValue($value);
		return $this;
	}
	public function setCompositeWorkIdentifier($value = null)
	{
		$this->field('CompositeWorkIdentifier')->setValue($value);
		return $this;
	}
	public function setCompositeWorkTitle($value = null)
	{
		$this->field('CompositeWorkTitle')->setValue($value);
		return $this;
	}
	public function setWorkPercentageOfComposite($value = null)
	{
		$this->field('WorkPercentageOfComposite')->setValue($value);
		return $this;
	}
	public function setInstrumentalOrVocalUse($value = null)
	{
		$this->field('InstrumentalOrVocalUse')->setValue($value);
		return $this;
	}
	public function setMusicalWorkDistributionCategory($value = null)
	{
		$this->field('MusicalWorkDistributionCategory')->setValue($value);
		return $this;
	}
	public function setOpusNumber($value = null)
	{
		$this->field('OpusNumber')->setValue($value);
		return $this;
	}
	public function setSongCodeOfPublisher($value = null)
	{
		$this->field('SongCodeOfPublisher')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getSocietyWorkIdentifier()
	{
		return $this->field('SocietyWorkIdentifier')->getRawValue();
	}
	public function getOriginalWorkTitle()
	{
		return $this->field('OriginalWorkTitle')->getRawValue();
	}
	public function getLocalWorkTitle()
	{
		return $this->field('LocalWorkTitle')->getRawValue();
	}
	public function getISWC()
	{
		return $this->field('ISWC')->getRawValue();
	}
	public function getCompositeWorkIndicator()
	{
		return $this->field('CompositeWorkIndicator')->getRawValue();
	}
	public function getCompositeWorkIdentifier()
	{
		return $this->field('CompositeWorkIdentifier')->getRawValue();
	}
	public function getCompositeWorkTitle()
	{
		return $this->field('CompositeWorkTitle')->getRawValue();
	}
	public function getWorkPercentageOfComposite()
	{
		return $this->field('WorkPercentageOfComposite')->getRawValue();
	}
	public function getInstrumentalOrVocalUse()
	{
		return $this->field('InstrumentalOrVocalUse')->getRawValue();
	}
	public function getMusicalWorkDistributionCategory()
	{
		return $this->field('MusicalWorkDistributionCategory')->getRawValue();
	}
	public function getOpusNumber()
	{
		return $this->field('OpusNumber')->getRawValue();
	}
	public function getSongCodeOfPublisher()
	{
		return $this->field('SongCodeOfPublisher')->getRawValue();
	}
}
