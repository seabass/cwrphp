<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\SDN;

/**
 * RPI: Recorded Product Information Detail Record (CRD 3.0 Rev5, 4.9). Belongs to an SDN transaction.
 */
final class RPI extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SDN $Header)
	{
		parent::__construct('RPI', $TransactionGroup, $Header);

		$this->_addField('RecordedProductIdentifier', [
			"Name"			=> "Recorded product identifier",
			"Start"			=> 20,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the recorded product by the society; may be identical to either the EAN/UPC code or manufacturer's catalogue number.",
		]);
		$this->_addField('EANUPCCode', [
			"Name"			=> "EAN/UPC code",
			"Start"			=> 40,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Bar code value of product's European Article Number or Universal Product Code.",
		]);
		$this->_addField('ProductCatalogueNumber', [
			"Name"			=> "Product catalogue number",
			"Start"			=> 53,
			"Size"			=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Catalogue number assigned to the product by the manufacturer.",
		]);
		$this->_addField('SoundCarrierType', [
			"Name"			=> "Sound carrier type",
			"Start"			=> 71,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "BIEM standard sound carrier type code.",
		]);
		$this->_addField('SoundCarrierTitle', [
			"Name"			=> "Sound carrier title",
			"Start"			=> 74,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Title of the sound carrier which includes this work.",
		]);
		$this->_addField('SoundCarrierCountryOfOriginTerritoryCode', [
			"Name"			=> "Sound carrier country of origin territory code",
			"Start"			=> 134,
			"Size"			=> 4,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "TIS code of the country in which the sound carrier was compiled/recorded.",
			"LookupTable"	=> "CRD30\\Tis",
			"LookupNumeric"	=> true,
		]);
		$this->_addField('SoundCarrierCountryOfOriginTerritoryCodeValidFromDate', [
			"Name"			=> "Sound carrier country of origin territory code valid from date",
			"Start"			=> 138,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Valid from date of the sound carrier country of origin territory code.",
		]);
		$this->_addField('SoundCarrierCountryOfOriginTerritoryAbbreviatedName', [
			"Name"			=> "Sound carrier country of origin territory abbreviated name",
			"Start"			=> 146,
			"Size"			=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "TIS abbreviated name of the sound carrier country of origin territory code.",
		]);
		$this->_addField('SoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate', [
			"Name"			=> "Sound carrier country of origin territory abbreviated name valid from date",
			"Start"			=> 166,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "Valid from date of the sound carrier country of origin territory abbreviated name.",
		]);
		$this->_addField('Filler', [
			"Name"			=> "Filler",
			"Start"			=> 174,
			"Size"			=> 40,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Filler (previously contained track information).",
		]);
		$this->_addField('ProductTracks', [
			"Name"			=> "Product tracks",
			"Start"			=> 214,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total number of tracks in the product.",
		]);
		$this->_addField('PackQuantity', [
			"Name"			=> "Pack quantity",
			"Start"			=> 220,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number of items/sides in a multi-item set (e.g. CDs, sides, cassettes).",
		]);
		$this->_addField('ItemTracks', [
			"Name"			=> "Item tracks",
			"Start"			=> 226,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number of tracks in the item/side containing the reported works.",
		]);
		$this->_addField('TrackProrateBasis', [
			"Name"			=> "Track prorate basis",
			"Start"			=> 232,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Encoded basis of prorating royalties: \"T\" = by track, \"D\" = by duration, \"S\" = by item/side.",
		]);
		$this->_addField('ProductTotalDuration', [
			"Name"			=> "Product total duration",
			"Start"			=> 233,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total duration of the product, including musical and non-musical works, expressed in hours, minutes and seconds.",
		]);
		$this->_addField('ProductMusicDuration', [
			"Name"			=> "Product music duration",
			"Start"			=> 239,
			"Size"			=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Total duration of the musical works in the product expressed in hours, minutes and seconds.",
		]);
		$this->_addField('ReleaseDate', [
			"Name"			=> "Release date",
			"Start"			=> 245,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date when the product was released for sale.",
		]);
		$this->_addField('SoundCarrierArtist', [
			"Name"			=> "Sound carrier artist",
			"Start"			=> 253,
			"Size"			=> 80,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the artist, band or orchestra of the sound recording (ensemble/conductor/soloist(s) for classical repertoire).",
		]);

		return $this;
	}

	public function getSDN(): SDN
	{
		return $this->Header;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setRecordedProductIdentifier($value = null)
	{
		$this->field('RecordedProductIdentifier')->setValue($value);
		return $this;
	}
	public function setEANUPCCode($value = null)
	{
		$this->field('EANUPCCode')->setValue($value);
		return $this;
	}
	public function setProductCatalogueNumber($value = null)
	{
		$this->field('ProductCatalogueNumber')->setValue($value);
		return $this;
	}
	public function setSoundCarrierType($value = null)
	{
		$this->field('SoundCarrierType')->setValue($value);
		return $this;
	}
	public function setSoundCarrierTitle($value = null)
	{
		$this->field('SoundCarrierTitle')->setValue($value);
		return $this;
	}
	public function setSoundCarrierCountryOfOriginTerritoryCode($value = null)
	{
		$this->field('SoundCarrierCountryOfOriginTerritoryCode')->setValue($value);
		return $this;
	}
	public function setSoundCarrierCountryOfOriginTerritoryCodeValidFromDate($value = null)
	{
		$this->field('SoundCarrierCountryOfOriginTerritoryCodeValidFromDate')->setValue($value);
		return $this;
	}
	public function setSoundCarrierCountryOfOriginTerritoryAbbreviatedName($value = null)
	{
		$this->field('SoundCarrierCountryOfOriginTerritoryAbbreviatedName')->setValue($value);
		return $this;
	}
	public function setSoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate($value = null)
	{
		$this->field('SoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate')->setValue($value);
		return $this;
	}
	public function setFiller($value = null)
	{
		$this->field('Filler')->setValue($value);
		return $this;
	}
	public function setProductTracks($value = null)
	{
		$this->field('ProductTracks')->setValue($value);
		return $this;
	}
	public function setPackQuantity($value = null)
	{
		$this->field('PackQuantity')->setValue($value);
		return $this;
	}
	public function setItemTracks($value = null)
	{
		$this->field('ItemTracks')->setValue($value);
		return $this;
	}
	public function setTrackProrateBasis($value = null)
	{
		$this->field('TrackProrateBasis')->setValue($value);
		return $this;
	}
	public function setProductTotalDuration($value = null)
	{
		$this->field('ProductTotalDuration')->setValue($value);
		return $this;
	}
	public function setProductMusicDuration($value = null)
	{
		$this->field('ProductMusicDuration')->setValue($value);
		return $this;
	}
	public function setReleaseDate($value = null)
	{
		$this->field('ReleaseDate')->setValue($value);
		return $this;
	}
	public function setSoundCarrierArtist($value = null)
	{
		$this->field('SoundCarrierArtist')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getRecordedProductIdentifier()
	{
		return $this->field('RecordedProductIdentifier')->getRawValue();
	}
	public function getEANUPCCode()
	{
		return $this->field('EANUPCCode')->getRawValue();
	}
	public function getProductCatalogueNumber()
	{
		return $this->field('ProductCatalogueNumber')->getRawValue();
	}
	public function getSoundCarrierType()
	{
		return $this->field('SoundCarrierType')->getRawValue();
	}
	public function getSoundCarrierTitle()
	{
		return $this->field('SoundCarrierTitle')->getRawValue();
	}
	public function getSoundCarrierCountryOfOriginTerritoryCode()
	{
		return $this->field('SoundCarrierCountryOfOriginTerritoryCode')->getRawValue();
	}
	public function getSoundCarrierCountryOfOriginTerritoryCodeValidFromDate()
	{
		return $this->field('SoundCarrierCountryOfOriginTerritoryCodeValidFromDate')->getRawValue();
	}
	public function getSoundCarrierCountryOfOriginTerritoryAbbreviatedName()
	{
		return $this->field('SoundCarrierCountryOfOriginTerritoryAbbreviatedName')->getRawValue();
	}
	public function getSoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate()
	{
		return $this->field('SoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate')->getRawValue();
	}
	public function getFiller()
	{
		return $this->field('Filler')->getRawValue();
	}
	public function getProductTracks()
	{
		return $this->field('ProductTracks')->getRawValue();
	}
	public function getPackQuantity()
	{
		return $this->field('PackQuantity')->getRawValue();
	}
	public function getItemTracks()
	{
		return $this->field('ItemTracks')->getRawValue();
	}
	public function getTrackProrateBasis()
	{
		return $this->field('TrackProrateBasis')->getRawValue();
	}
	public function getProductTotalDuration()
	{
		return $this->field('ProductTotalDuration')->getRawValue();
	}
	public function getProductMusicDuration()
	{
		return $this->field('ProductMusicDuration')->getRawValue();
	}
	public function getReleaseDate()
	{
		return $this->field('ReleaseDate')->getRawValue();
	}
	public function getSoundCarrierArtist()
	{
		return $this->field('SoundCarrierArtist')->getRawValue();
	}
}
