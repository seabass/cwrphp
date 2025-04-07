<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Formatter\IsrcFormatter;
use Cwrphp\Formatter\EanFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class REC extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR $NWR,
	) {
		parent::__construct('REC');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('ReleaseDate', [
			"Name"			=> "Release Date",
			"Start"			=> 20,
			"Size"		 	=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date the work was or will be released for public consumption. This date can be a past, present, or future date.",
		]);

		$this->_addField('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 28,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with blanks.",
		]);

		$this->_addField('ReleaseDuration', [
			"Name"			=> "Release Duration",
			"Start"			=> 88,
			"Size"		 	=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Duration of the release of the work.",
		]);

		$this->_addField('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 94,
			"Size"		 	=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with blanks.",
		]);

		$this->_addField('AlbumTitle', [
			"Name"			=> "Album Title",
			"Start"			=> 99,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The name of the album in which the work was included if the work was released as part of an album.",
		]);

		$this->_addField('AlbumLabel', [
			"Name"			=> "Album Label",
			"Start"			=> 159,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the organization that produced and released the album in which the release of the work was included.",
		]);

		$this->_addField('ReleaseCatalogNumber', [
			"Name"			=> "Release Catalog #",
			"Start"			=> 219,
			"Size"		 	=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number assigned by the organization releasing the album for internal purposes such as sales and distribution tracking.",
		]);

		$this->_addField('EAN', [
			"Name"			=> "EAN",
			"Start"			=> 237,
			"Size"		 	=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "European Article Number of release (EAN-13)",
			"LookupTable"	=> "EAN", // TODO
		]);

		$this->_addField('ISRC', [
			"Name"			=> "ISRC",
			"Start"			=> 250,
			"Size"		 	=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Recording Code of the recording of the work on the release (according to ISO 3901).",
			"LookupTable"	=> "ISRC", // TODO
		]);

		$this->_addField('RecordingFormat', [
			"Name"			=> "Recording Format",
			"Start"			=> 262,
			"Size"		 	=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code that identifies the content of the recording: “A” (audio), “V” (video).",
			"LookupTable"	=> "RecordingFormat",
		]);

		$this->_addField('RecordingTechnique', [
			"Name"			=> "Recording Technique",
			"Start"			=> 263,
			"Size"		 	=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Identifies the recording procedure: “A” (Analogue), “D” (Digital), “U” (Unknown).",
			"LookupTable"	=> "RecordingTechnique",
		]);


		// Version 2.1
		$this->_addField('MediaType', [
			"Name"			=> "Media Type",
			"Start"			=> 264,
			"Size"		 	=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "BIEM/CISAC code for media type.",
			"LookupTable"	=> "MediaType",
		]);


		// Version 2.2
		$this->_addField('RecordingTitle', [
			"Name"			=> "Recording Title",
			"Start"			=> 267,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title of the Sound Recording",
		]);

		$this->_addField('VersionTitle', [
			"Name"			=> "Version Title",
			"Start"			=> 327,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title given to the version of the Sound Recording (for example: “remixed by”)",
		]);

		$this->_addField('DisplayArtist', [
			"Name"			=> "Display Artist",
			"Start"			=> 387,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the artist of the Sound Recording",
		]);

		$this->_addField('RecordLabel', [
			"Name"			=> "Record Label",
			"Start"			=> 447,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the organisation that produced the Sound Recording of the work",
		]);

		$this->_addField('ISRCValidity', [
			"Name"			=> "ISRC Validity",
			"Start"			=> 507,
			"Size"		 	=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If an ISRC is supplied, Indicates that the validity of the ISRC:“Y” is valid, “U” the link is invalid, “N” the ISRC is invalid",
			"LookupTable"	=> "IdentifierValidity",
		]);

		$this->_addField('SubmitterRecordingIdentifier', [
			"Name"			=> "Submitter Recording Identifier",
			"Start"			=> 527,
			"Size"		 	=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The submitter’s unique identifier for this recording.",
		]);



		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setReleaseDate($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ReleaseDate']->setValue($value);
		return $this;
	}
	public function setReleaseDuration($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ReleaseDuration']->setValue($value);
		return $this;
	}
	public function setAlbumTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AlbumTitle']->setValue($value);
		return $this;
	}
	public function setAlbumLabel($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['AlbumLabel']->setValue($value);
		return $this;
	}
	public function setReleaseCatalogNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ReleaseCatalogNumber']->setValue($value);
		return $this;
	}
	public function setEAN($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['EAN']->setValue(EanFormatter::formatEan($value));
		return $this;
	}
	public function setISRC($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ISRC']->setValue(IsrcFormatter::formatIsrc($value));
		return $this;
	}
	public function setRecordingFormat($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordingFormat']->setValue($value);
		return $this;
	}
	public function setRecordingTechnique($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordingTechnique']->setValue($value);
		return $this;
	}
	public function setMediaType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['MediaType']->setValue($value);
		return $this;
	}
	public function setRecordingTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordingTitle']->setValue($value);
		return $this;
	}
	public function setVersionTitle($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['VersionTitle']->setValue($value);
		return $this;
	}
	public function setDisplayArtist($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['DisplayArtist']->setValue($value);
		return $this;
	}
	public function setRecordLabel($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['RecordLabel']->setValue($value);
		return $this;
	}
	public function setISRCValidity($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['ISRCValidity']->setValue($value);
		return $this;
	}
	public function setSubmitterRecordingIdentifier($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['SubmitterRecordingIdentifier']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getReleaseDate()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ReleaseDate']->getRawValue();
	}
	public function getReleaseDuration()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ReleaseDuration']->getRawValue();
	}
	public function getAlbumTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AlbumTitle']->getRawValue();
	}
	public function getAlbumLabel()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['AlbumLabel']->getRawValue();
	}
	public function getReleaseCatalogNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ReleaseCatalogNumber']->getRawValue();
	}
	public function getEAN()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['EAN']->getRawValue();
	}
	public function getISRC()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ISRC']->getRawValue();
	}
	public function getRecordingFormat()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordingFormat']->getRawValue();
	}
	public function getRecordingTechnique()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordingTechnique']->getRawValue();
	}
	public function getMediaType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['MediaType']->getRawValue();
	}
	public function getRecordingTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordingTitle']->getRawValue();
	}
	public function getVersionTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['VersionTitle']->getRawValue();
	}
	public function getDisplayArtist()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['DisplayArtist']->getRawValue();
	}
	public function getRecordLabel()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['RecordLabel']->getRawValue();
	}
	public function getISRCValidity()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['ISRCValidity']->getRawValue();
	}
	public function getSubmitterRecordingIdentifier()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['SubmitterRecordingIdentifier']->getRawValue();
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


		/**
		 * 1. At least one of the optional fields must be entered. (RR)
		 */


		/**
		 * 2. If entered, Release Date must be a valid date. (FR - default to zeros)
		 */


		/**
		 * 3. If entered, Release Duration must be a valid combination of hours, minutes, and seconds. (FR - default to zeros)
		 */


		/**
		 * 4. Edit has been removed.
		 */


		/**
		 * 5. Edit has been removed.
		 */


		/**
		 * 6. Edit has been removed.
		 */


		/**
		 * 7. Edit has been removed.
		 */


		/**
		 * 8. Edit has been removed.
		 */


		/**
		 * 9. If entered, EAN must be a valid European Article Number of release. (FR- default to spaces)
		 */


		/**
		 * 10. If entered, ISRC must be a valid International Standard Recording Code. (FR- default to spaces)
		 */


		/**
		 * 11. If entered, Recording Format must be “A” for Audio or “V” for video. (FR - default to 'A')
		 */


		/**
		 * 12. If entered, Recording Technique must be “A” for analogue, “D” for digital or “U” for unknown. (FR - default to “U”)
		 */


		/**
		 * 13. For registration to SESAC only - If the work registration contains a SESAC interest, then Recording Format, Recording Technique, EP Cassette EP CD Flag, Album CD Album Cassette Flag, Single Flag, and Twelve Inch Single Flag must be entered. (TR – SESAC only)
		 */


		/**
		 * 14. If entered, the Media type must match an entry from the BIEM/CISAC list of Media Types. (FR)
		 */


		/**
		 * 15. If entered, the First Album Title must contain only valid ASCII characters from within the ‘Titles’ section of the allowed CIS character set. (FR)
		 */


		/**
		 * 16. If entered, Recording Title must contain only valid ASCII characters from within the ‘Titles’ section of the allowed CIS character set. (TR)
		 */


		/**
		 * 17. If entered, Version Title must contain only valid ASCII characters from within the ‘Titles’ section of the allowed CIS character set. (TR)
		 */


		/**
		 * 18. If an ISRC is supplied, ISRC Validity must be Y, N, or U. (RR)
		 */


		/**
		 * 19. If entered, the Submitter Recording Identifier must uniquely identify the recording.(RR)
		 */






	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
