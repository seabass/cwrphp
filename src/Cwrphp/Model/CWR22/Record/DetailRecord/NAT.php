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
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\LookupProcessor;

final class NAT extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR
	) {
		parent::__construct('NAT');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;

		// Create DataElements
		$this->addPrefixData();

		$this->_addField('Title', [
			"Name"			=> "Title",
			"Start"			=> 20,
			"Size"			=> 640,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The work title in non-Roman alphabet",
		]);
		$this->_addField('TitleType', [
			"Name"			=> "Title Type",
			"Start"			=> 660,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Indicates the type of title presented on this record (original, alternate etc.). These values reside in the Title Type Table.",
			"LookupTable"	=> "TitleType",
		]);
		$this->_addField('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 662,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The Language code of the title – must be a valid code from the Language Code Table.",
			"LookupTable"	=> "Language",
		]);

		return $this;
	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setTitle($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['Title']->setValue($value);
		return $this;
	}
	public function setTitleType($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['TitleType']->setValue($value);
		return $this;
	}
	public function setLanguageCode($value  = null)
	{
		$this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->setValue($value);
		return $this;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function geTitle()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['Title']->getRawValue();
	}
	public function getTitleType()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['TitleType']->getRawValue();
	}
	public function getLanguageCode()
	{
		return $this->_data[Model::MODEL_TYPE_FIELD]['LanguageCode']->getRawValue();
	}



	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.16 NAT)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			Edit::record(1)->rr()
				->describe('Only one instance of this record per work can contain the title type of original title.')
				->when(fn(NAT $r) => $r->getTitleType() === 'OT' && $r->getTransactionGroup() !== null)
				->check(function (NAT $r) {
					foreach ($r->getTransactionGroup()->getDetailRecordsOfType('NAT') as $other) {
						if ($other === $r) {
							break;
						}
						if ($other->getTitleType() === 'OT') {
							return false;
						}
					}
					return true;
				}),

			Edit::field(1, 'Title')->rr()
				->describe('Title must be entered.')
				->mustBeEntered(),

			Edit::field(2, 'TitleType')->fr()->default('AT')
				->describe('Title Type must be entered and must match an entry in the Title Type table.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(3, 'LanguageCode')->rr()
				->describe('If Language Code is entered, it must match an entry in the Language Code Table.')
				->mustMatchLookup(),
		];
	}
}
