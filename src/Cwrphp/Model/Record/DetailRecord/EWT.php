<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;

class EWT extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\Record\TransactionHeaderRecord\NWR $NWR)
	{
		parent::__construct('EWT');

		$this->TransactionGroup = $TransactionGroup;
		$this->NWR = $NWR;
		

		// Create DataElements
		$this->_addPrefixDataElement('RecordType', [
			"Name"			=> "Record Type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Set Record Type = EWT (Entire Work Title for Excerpts)",
			"Value"			=> "EWT",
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
			"Description"	=> "Set Record Type = EWT (Entire Work Title for Excerpts)",
		]);
		$this->_addContentDataElement('WorkTitle', [
			"Name"			=> "Work Title",
			"Start"			=> 20,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The title of the entire work from which this excerpt has been derived.",
		]);
		$this->_addContentDataElement('ISWC', [
			"Name"			=> "ISWC",
			"Start"			=> 80,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The International Standard Work Code assigned to the work from which this excerpt has been derived.",
		]);
		$this->_addContentDataElement('LanguageCode', [
			"Name"			=> "Language Code",
			"Start"			=> 91,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The code defining the language in which the entire was originally written. These values reside in the Language Code Table.",
			"LookupTable"	=> "Language",
		]);
		$this->_addContentDataElement('Writer1LastName', [
			"Name"			=> "Writer 1 Last Name",
			"Start"			=> 91,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of the original writer/composer of the work from which this excerpt has been taken. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addContentDataElement('Writer1FirstName', [
			"Name"			=> "Writer 1 First Name",
			"Start"			=> 138,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "A description of the source from which the work was obtained.",
		]);
		$this->_addContentDataElement('Source', [
			"Name"			=> "Source",
			"Start"			=> 168,
			"Size"			=> 60,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # assigned to the first writer of the entire work.",
		]);
		$this->_addContentDataElement('Writer1IPINameNumber', [
			"Name"			=> "Writer 1 IPI Name #",
			"Start"			=> 228,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # assigned to this writer",
			"LookupTable"	=> "WriterIpi",
		]);
		$this->_addContentDataElement('Writer1IPIBaseNumber', [
			"Name"			=> "Writer 1 IPI Base Number",
			"Start"			=> 239,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addContentDataElement('Writer2LastName', [
			"Name"			=> "Writer 2 Last Name",
			"Start"			=> 252,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Last name of the second writer of this component. Note that if the submitter does not have the ability to split first and last names, the entire name should be entered in this field in the format “Last Name, First Name” including the comma after the last name.",
		]);
		$this->_addContentDataElement('Writer2FirstName', [
			"Name"			=> "Writer 2 First Name",
			"Start"			=> 297,
			"Size"			=> 30,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "First name of the second writer of this component.",
		]);
		$this->_addContentDataElement('Writer2IPINameNumber', [
			"Name"			=> "Writer 2 IPI Name #",
			"Start"			=> 327,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI Name # assigned to the second writer of the entire work.",
			"LookupTable"	=> "WriterIpi",
		]);
		$this->_addContentDataElement('Writer2IPIBaseNumber', [
			"Name"			=> "Writer 2 IPI Base Number",
			"Start"			=> 140,
			"Size"			=> 13,
			"Format"		=> FormatData::FORMAT_TYPE_LOOKUP,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The IPI base number assigned to this writer. These values reside in the IPI database.",
			"LookupTable"	=> "WriterIPIBaseNumber",
		]);
		$this->_addContentDataElement('SubmitterWorkNumber', [
			"Name"			=> "Submitter Work #",
			"Start"			=> 351,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> FormatData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Number assigned to the work by the party submitting the file. This number must be unique for the submitter.",
		]);

		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setWorkTitle($value = null)
	{
		$this->_data['Content']['WorkTitle']->setValue($value);
		return $this;
	}
	public function setISWC($value = null)
	{
		$IswcFormatter = new IswcFormatter;
		$this->_data['Content']['ISWC']->setValue($IswcFormatter->formatIswc($value));
		return $this;
	}
	public function setLanguageCode($value = null)
	{
		$this->_data['Content']['LanguageCode']->setValue($value);
		return $this;
	}
	public function setWriter1LastName($value = null)
	{
		$this->_data['Content']['Writer1LastName']->setValue($value);
		return $this;
	}
	public function setWriter1FirstName($value = null)
	{
		$this->_data['Content']['Writer1FirstName']->setValue($value);
		return $this;
	}
	public function setSource($value = null)
	{
		$this->_data['Content']['Source']->setValue($value);
		return $this;
	}
	public function setWriter1IPINameNumber($value = null)
	{
		$this->_data['Content']['Writer1IPINameNumber']->setValue($value);
		return $this;
	}
	public function setWriter1IPIBaseNumber($value = null)
	{
		$this->_data['Content']['Writer1IPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setWriter2LastName($value = null)
	{
		$this->_data['Content']['Writer2LastName']->setValue($value);
		return $this;
	}
	public function setWriter2FirstName($value = null)
	{
		$this->_data['Content']['Writer2FirstName']->setValue($value);
		return $this;
	}
	public function setWriter2IPINameNumber($value = null)
	{
		$this->_data['Content']['Writer2IPINameNumber']->setValue($value);
		return $this;
	}
	public function setWriter2IPIBaseNumber($value = null)
	{
		$this->_data['Content']['Writer2IPIBaseNumber']->setValue($value);
		return $this;
	}
	public function setSubmitterWorkNumber($value = null)
	{
		$this->_data['Content']['SubmitterWorkNumber']->setValue($value);
		return $this;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getWorkTitle($value = null)
	{
		return $this->_data['Content']['WorkTitle']->getRawValue($value);
	}
	public function getISWC($value = null)
	{
		return $this->_data['Content']['ISWC']->getRawValue($value);
	}
	public function getLanguageCode($value = null)
	{
		return $this->_data['Content']['LanguageCode']->getRawValue($value);
	}
	public function getWriter1LastName($value = null)
	{
		return $this->_data['Content']['Writer1LastName']->getRawValue($value);
	}
	public function getWriter1FirstName($value = null)
	{
		return $this->_data['Content']['Writer1FirstName']->getRawValue($value);
	}
	public function getSource($value = null)
	{
		return $this->_data['Content']['Source']->getRawValue($value);
	}
	public function getWriter1IPINameNumber($value = null)
	{
		return $this->_data['Content']['Writer1IPINameNumber']->getRawValue($value);
	}
	public function getWriter1IPIBaseNumber($value = null)
	{
		return $this->_data['Content']['Writer1IPIBaseNumber']->getRawValue($value);
	}
	public function getWriter2LastName($value = null)
	{
		return $this->_data['Content']['Writer2LastName']->getRawValue($value);
	}
	public function getWriter2FirstName($value = null)
	{
		return $this->_data['Content']['Writer2FirstName']->getRawValue($value);
	}
	public function getWriter2IPINameNumber($value = null)
	{
		return $this->_data['Content']['Writer2IPINameNumber']->getRawValue($value);
	}
	public function getWriter2IPIBaseNumber($value = null)
	{
		return $this->_data['Content']['Writer2IPIBaseNumber']->getRawValue($value);
	}
	public function getSubmitterWorkNumber($value = null)
	{
		return $this->_data['Content']['SubmitterWorkNumber']->getRawValue($value);
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */
	
}