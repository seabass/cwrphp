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
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\LookupProcessor;

final class XRF extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('XRF');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;


		// Create DataElements
		$this->addPrefixData();

		$this->_addField('OrganisationCode', [
			"Name"			=> "OrganisationCode",
			"Start"			=> 20,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Number assigned to the Organisation (e.g. Society, publisher, DSP etc...) which generated the Work Code. These values reside in the Transmitter Code Table, or can be “ISW” for ISWC or “ISR” for ISRC. Note: Do not use “000”or “099”.",
		]);
		$this->_addField('Identifier', [
			"Name"			=> "Identifier",
			"Start"			=> 23,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The Society work # that relates to this registration. It may have been found on an unidentified list, or a website etc.",
			"LookupTable"	=> "IdentifierType",
		]);

		$this->_addField('IdentifierType', [
			"Name"			=> "Identifier Type",
			"Start"			=> 37,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates that this information relates to performing rights, mechanical rights, sync. rights or all rights (ALL)",
			"LookupTable"	=> "IdentifierType",
		]);

		$this->_addField('Validity', [
			"Name"			=> "Validity",
			"Start"			=> 38,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_FLAG,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates whether the Identifier is valid or not:“Y” is valid, “U” the link is invalid, “N” the identifier is invalid",
			"LookupTable"	=> "IdentifierValidity",
		]);


		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setOrganisationCode($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['OrganisationCode']->setValue($value);
		return $this;
	}
	public function setIdentifier($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Identifier']->setValue($value);
		return $this;
	}
	public function setIdentifierType($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['IdentifierType']->setValue($value);
		return $this;
	}
	public function setValidity($value = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Validity']->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getOrganisationCode($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['OrganisationCode']->getRawValue();
	}
	public function getIdentifier($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Identifier']->getRawValue();
	}
	public function getIdentifierType($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['IdentifierType']->getRawValue();
	}
	public function getValidity($value = null)
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Validity']->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.31 XRF)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::field(1, 'OrganisationCode')->rr()
				->describe('Organisation Code must be entered and must match an entry in the Transmitter Code Table (a CWR sender code or a CISAC society code).')
				->mustBeEntered()
				->check(function (XRF $r) {
					$code = strtoupper(trim((string) $r->field('OrganisationCode')->getRawValue()));
					if (ctype_digit($code)) {
						return (new \Cwrphp\LookupProcessor('SocietyCode'))->findValue($code) !== false;
					}
					return (new \Cwrphp\LookupProcessor('SenderID'))->customSearch('findByCode', $code) !== false;
				}),

			Edit::field(2, 'IdentifierType')->rr()
				->describe('Identifier Type must be entered and must be equal to W, R, or P.')
				->mustBeEntered()->mustBeIn(['W', 'R', 'P']),

			Edit::field(3, 'Validity')->rr()
				->describe('Validity Indicator must be entered and must be equal to Y, N or U.')
				->mustBeEntered()->mustBeIn(['Y', 'N', 'U']),
		];
	}
}
