<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\SDN;

/**
 * TDI: Territory-Specific Distribution Information Detail Record (CRD 3.0 Rev5, 4.5). Belongs to an SDN transaction.
 */
final class TDI extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, SDN $Header)
	{
		parent::__construct('TDI', $TransactionGroup, $Header);

		$this->_addField('AttributeName', [
			"Name"			=> "Attribute name",
			"Start"			=> 20,
			"Size"			=> 24,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Name of the attribute, as agreed between the exchanging parties.",
		]);
		$this->_addField('AttributeValue', [
			"Name"			=> "Attribute value",
			"Start"			=> 44,
			"Size"			=> 468,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Value of the named attribute. Rev5 reduced the usable size to 200 characters.",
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
	public function setAttributeName($value = null)
	{
		$this->field('AttributeName')->setValue($value);
		return $this;
	}
	public function setAttributeValue($value = null)
	{
		$this->field('AttributeValue')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getAttributeName()
	{
		return $this->field('AttributeName')->getRawValue();
	}
	public function getAttributeValue()
	{
		return $this->field('AttributeValue')->getRawValue();
	}
}
