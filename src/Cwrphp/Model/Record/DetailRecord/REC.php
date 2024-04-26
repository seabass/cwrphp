<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Formatter\IsrcFormatter;
use \Cwrphp\Formatter\EanFormatter;
use \Cwrphp\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;

class REC extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR)
	{
		parent::__construct('REC');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = REC (Recording Detail)",
			"Value"			=> "REC",
		]);
		
		$this->_addPrefixDataElement('TransactionSequenceNumber', [
			"Name"			=> "Transaction Sequence #",
			"Start"			=> 4,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "If this is the first transaction within a group, the Transaction Sequence # must be equal to 00000000. Otherwise, for transaction headers, the Transaction Sequence # must be equal to the previous transaction header’s Transaction Sequence # incremented by 1. For detail records, the Transaction Sequence # must be equal to the Transaction Sequence # of the previous transaction header.",
			"DynamicValue"	=> function()
			{
				return $this->TransactionGroup->TransactionSequenceNumber;
			},
		]);
		$this->_addPrefixDataElement('RecordSequenceNumber', [
			"Name"			=> "Record Sequence #",
			"Start"			=> 12,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "For transaction headers, always set to 00000000. For detail records, set this field to the Record Sequence # of the previous record written to the file incremented by 1.",
			//"Value"			=> "0",
		]);


		$this->_addContentDataElement('RecordPrefix', [
			"Name"			=> "Record Prefix",
			"Start"			=> 1,
			"Size"			=> 19,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = REC (Recording Detail)",
		]);
		$this->_addContentDataElement('ReleaseDate', [
			"Name"			=> "Release Date",
			"Start"			=> 20,
			"Size"		 	=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_DATE,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Date the work was or will be released for public consumption. This date can be a past, present, or future date.",
		]);

		$this->_addContentDataElement('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 28,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with blanks.",
		]);

		$this->_addContentDataElement('ReleaseDuration', [
			"Name"			=> "Release Duration",
			"Start"			=> 88,
			"Size"		 	=> 6,
			"Format"		=> FormatData::FORMAT_TYPE_TIME,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Duration of the release of the work.",
		]);

		$this->_addContentDataElement('Constant', [
			"Name"			=> "Constant",
			"Start"			=> 94,
			"Size"		 	=> 5,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Fill with blanks.",
		]);

		$this->_addContentDataElement('AlbumTitle', [
			"Name"			=> "Album Title",
			"Start"			=> 99,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The name of the album in which the work was included if the work was released as part of an album.",
		]);

		$this->_addContentDataElement('AlbumLabel', [
			"Name"			=> "Album Label",
			"Start"			=> 159,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the organization that produced and released the album in which the release of the work was included.",
		]);

		$this->_addContentDataElement('ReleaseCatalogNumber', [
			"Name"			=> "Release Catalog #",
			"Start"			=> 219,
			"Size"		 	=> 18,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number assigned by the organization releasing the album for internal purposes such as sales and distribution tracking.",
		]);

		$this->_addContentDataElement('EAN', [
			"Name"			=> "EAN",
			"Start"			=> 237,
			"Size"		 	=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "European Article Number of release (EAN-13)",
			"LookupTable"	=> "EAN", // TODO
		]);

		$this->_addContentDataElement('ISRC', [
			"Name"			=> "ISRC",
			"Start"			=> 250,
			"Size"		 	=> 12,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Recording Code of the recording of the work on the release (according to ISO 3901).",
			"LookupTable"	=> "ISRC", // TODO
		]);

		$this->_addContentDataElement('RecordingFormat', [
			"Name"			=> "Recording Format",
			"Start"			=> 262,
			"Size"		 	=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Code that identifies the content of the recording: “A” (audio), “V” (video).",
			"LookupTable"	=> "RecordingFormat",
		]);

		$this->_addContentDataElement('RecordingTechnique', [
			"Name"			=> "Recording Technique",
			"Start"			=> 263,
			"Size"		 	=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Identifies the recording procedure: “A” (Analogue), “D” (Digital), “U” (Unknown).",
			"LookupTable"	=> "RecordingTechnique",
		]);


		// Version 2.1
		$this->_addContentDataElement('MediaType', [
			"Name"			=> "Media Type",
			"Start"			=> 264,
			"Size"		 	=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "BIEM/CISAC code for media type.",
			"LookupTable"	=> "MediaType",
		]);


		// Version 2.2
		$this->_addContentDataElement('RecordingTitle', [
			"Name"			=> "Recording Title",
			"Start"			=> 267,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title of the Sound Recording",
		]);

		$this->_addContentDataElement('VersionTitle', [
			"Name"			=> "Version Title",
			"Start"			=> 327,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Title given to the version of the Sound Recording (for example: “remixed by”)",
		]);

		$this->_addContentDataElement('DisplayArtist', [
			"Name"			=> "Display Artist",
			"Start"			=> 387,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the artist of the Sound Recording",
		]);

		$this->_addContentDataElement('RecordLabel', [
			"Name"			=> "Record Label",
			"Start"			=> 447,
			"Size"		 	=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Name of the organisation that produced the Sound Recording of the work",
		]);

		$this->_addContentDataElement('ISRCValidity', [
			"Name"			=> "ISRC Validity",
			"Start"			=> 507,
			"Size"		 	=> 20,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "If an ISRC is supplied, Indicates that the validity of the ISRC:“Y” is valid, “U” the link is invalid, “N” the ISRC is invalid",
			"LookupTable"	=> "ISRCValidity",
		]);

		$this->_addContentDataElement('SubmitterRecordingIdentifier', [
			"Name"			=> "Submitter Recording Identifier",
			"Start"			=> 527,
			"Size"		 	=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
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
		$this->_data['Content']['ReleaseDate']->setValue($value);
		return $this;
	}
	public function setReleaseDuration($value = null)
	{
		$this->_data['Content']['ReleaseDuration']->setValue($value);
		return $this;
	}
	public function setAlbumTitle($value = null)
	{
		$this->_data['Content']['AlbumTitle']->setValue($value);
		return $this;
	}
	public function setAlbumLabel($value = null)
	{
		$this->_data['Content']['AlbumLabel']->setValue($value);
		return $this;
	}
	public function setReleaseCatalogNumber($value = null)
	{
		$this->_data['Content']['ReleaseCatalogNumber']->setValue($value);
		return $this;
	}
	public function setEAN($value = null)
	{
		$EanFormatter = new EanFormatter;
		$this->_data['Content']['EAN']->setValue($EanFormatter->formatEan($value));
		return $this;
	}
	public function setISRC($value = null)
	{
		$IsrcFormatter = new IsrcFormatter;
		$this->_data['Content']['ISRC']->setValue($IsrcFormatter->formatIsrc($value));
		return $this;
	}
	public function setRecordingFormat($value = null)
	{
		$this->_data['Content']['RecordingFormat']->setValue($value);
		return $this;
	}
	public function setRecordingTechnique($value = null)
	{
		$this->_data['Content']['RecordingTechnique']->setValue($value);
		return $this;
	}
	public function setMediaType($value = null)
	{
		$this->_data['Content']['MediaType']->setValue($value);
		return $this;
	}
	public function setRecordingTitle($value = null)
	{
		$this->_data['Content']['RecordingTitle']->setValue($value);
		return $this;
	}
	public function setVersionTitle($value = null)
	{
		$this->_data['Content']['VersionTitle']->setValue($value);
		return $this;
	}
	public function setDisplayArtist($value = null)
	{
		$this->_data['Content']['DisplayArtist']->setValue($value);
		return $this;
	}
	public function setRecordLabel($value = null)
	{
		$this->_data['Content']['RecordLabel']->setValue($value);
		return $this;
	}
	public function setISRCValidity($value = null)
	{
		$this->_data['Content']['ISRCValidity']->setValue($value);
		return $this;
	}
	public function setSubmitterRecordingIdentifier($value = null)
	{
		$this->_data['Content']['SubmitterRecordingIdentifier']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getReleaseDate()
	{
		return $this->_data['Content']['ReleaseDate']->getRawValue();
	}
	public function getReleaseDuration()
	{
		return $this->_data['Content']['ReleaseDuration']->getRawValue();
	}
	public function getAlbumTitle()
	{
		return $this->_data['Content']['AlbumTitle']->getRawValue();
	}
	public function getAlbumLabel()
	{
		return $this->_data['Content']['AlbumLabel']->getRawValue();
	}
	public function getReleaseCatalogNumber()
	{
		return $this->_data['Content']['ReleaseCatalogNumber']->getRawValue();
	}
	public function getEAN()
	{
		return $this->_data['Content']['EAN']->getRawValue();
	}
	public function getISRC()
	{
		return $this->_data['Content']['ISRC']->getRawValue();
	}
	public function getRecordingFormat()
	{
		return $this->_data['Content']['RecordingFormat']->getRawValue();
	}
	public function getRecordingTechnique()
	{
		return $this->_data['Content']['RecordingTechnique']->getRawValue();
	}
	public function getMediaType()
	{
		return $this->_data['Content']['MediaType']->getRawValue();
	}
	public function getRecordingTitle()
	{
		return $this->_data['Content']['RecordingTitle']->getRawValue();
	}
	public function getVersionTitle()
	{
		return $this->_data['Content']['VersionTitle']->getRawValue();
	}
	public function getDisplayArtist()
	{
		return $this->_data['Content']['DisplayArtist']->getRawValue();
	}
	public function getRecordLabel()
	{
		return $this->_data['Content']['RecordLabel']->getRawValue();
	}
	public function getISRCValidity()
	{
		return $this->_data['Content']['ISRCValidity']->getRawValue();
	}
	public function getSubmitterRecordingIdentifier()
	{
		return $this->_data['Content']['SubmitterRecordingIdentifier']->getRawValue();
	}

	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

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





		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}