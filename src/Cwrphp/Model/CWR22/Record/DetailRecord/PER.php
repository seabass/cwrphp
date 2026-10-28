<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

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

final class PER extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('PER');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		$this->addPrefixData();

		$this->_addField('PerformingArtistLastName', [
			"Name"			=> "Performing Artist Last Name",
			"Start"			=> 20,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Last name of a person or full name of a group that has performed the work on a recording or in public. Note that if the performer is known by a single name, it should be entered in this field.",
		]);
		$this->_addField('PerformingArtistFirstName', [
			"Name"			=> "Performing Artist First Name",
			"Start"			=> 65,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of a person or full name of a group that has performed the work on a recording or in public. Note that if the performer is known by a single name, it should be entered in this field.",
		]);
		$this->_addField('PerformingArtistIPI', [
			"Name"			=> "Performing Artist IPI",
			"Start"			=> 95,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # corresponding to this performing artist. Values reside in the IPI database.",
			"LookupTable"	=> "WriterIpi",
			"LookupNumeric"	=> true,
		]);

		// V 2.0
		$this->_addField('PerformingArtistIPIBaseNumber', [
			"Name"			=> "Performing Artist IPI Base Number",
			"Start"			=> 106,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this performing artist.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPerformingArtistLastName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistLastName']->setValue($value);
		return $this;
	}
	public function setPerformingArtistFirstName($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistFirstName']->setValue($value);
		return $this;
	}
	public function setPerformingArtistIPI($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPI']->setValue($value);
		return $this;
	}
	public function setPerformingArtistIPIBaseNumber($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPIBaseNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPerformingArtistLastName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistLastName']->getRawValue();
	}
	public function getPerformingArtistFirstName()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistFirstName']->getRawValue();
	}
	public function getPerformingArtistIPI()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPI']->getRawValue();
	}
	public function getPerformingArtistIPIBaseNumber()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['PerformingArtistIPIBaseNumber']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function applyStandardFieldLevelValidationRules()
	{

		/**
		 * 1. Performing Artist Last Name must be entered. (RR)
		 */
		$this->addFieldLevelValidationRule(1, [
			"FieldName"		=> "PerformingArtistLastName",
			"ErrorLevel"	=> "TR",
			"Description"	=> "Performing Artist Last Name must be entered. (RR)",
			"Rules"			=> new Rules\AllOf(
				new Rules\NotBlank(),
			),
		]);


		/**
		 * 2. If Performing Artist IPI Name # is entered, it must match an entry on the IPI database. (FR - default to spaces)
		 */


		/**
		 * 3. If Performing Artist IPI Base Number is entered, it must match an entry in the IPI database. (FR - default to spaces)
		 */


		/**
		 * 4. Performing Artist Last Name must contain only valid ASCII characters from within the ‘Names’ section of the allowed CIS character set (RR)
		 */


		/**
		 * 5. If entered, Performing Artist First Name must contain only valid ASCII characters from within the ‘Names’ section of the allowed CIS character set (RR)
		 */




	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}
