<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use \Cwrphp\Model;
use \Cwrphp\Model\Record;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;
use \Cwrphp\Data\RequiredData;

use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

class NPN extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $SPU;

	public function __construct(
		\Cwrphp\Model\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\DetailRecord\SPU $SPU)
	{
		parent::__construct('NPN');

		$this->TransactionGroup = $TransactionGroup;
		$this->SPU = $SPU;
		

		// Create DataElements
		$this->addPrefixData();

		$this->_addContentDataElement('PublisherSequenceNumber', [
			"Name"			=> "Publisher Sequence #",
			"Start"			=> 20,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "A sequential number assigned to the original publishers on this work.",
		]);

		$this->_addContentDataElement('InterestedPartyNumber', [
			"Name"			=> "Interested Party #",
			"Start"			=> 22,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Submitting publisher’s unique identifier for this publisher.",
		]);

		$this->_addContentDataElement('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 31,
			"Size"			=> 480,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The name of this publishing company in non-roman alphabet.",
		]);
		$this->_addContentDataElement('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 511,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the name – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPublisherSequenceNumber($value = null)
	{
		$this->_data['Content']['PublisherSequenceNumber']->setValue($value);
		return $this;
	}
	public function setInterestedPartyNumber($value = null)
	{
		$this->_data['Content']['InterestedPartyNumber']->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->_data['Content']['PublisherName']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data['Content']['LanguageCode']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getPublisherSequenceNumber($value = null)
	{
		return $this->_data['Content']['PublisherSequenceNumber']->getRawValue();
	}
	public function getInterestedPartyNumber($value = null)
	{
		return $this->_data['Content']['InterestedPartyNumber']->getRawValue();
	}
	public function getPublisherName($value = null)
	{
		return $this->_data['Content']['PublisherName']->getRawValue();
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data['Content']['LanguageCode']->getRawValue();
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



	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}