<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Record\DetailRecord;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Model\CRD30\Structure\TransactionGroup;
use Cwrphp\Model\CRD30\Record\TransactionHeaderRecord\ACK;

/**
 * SPW: Successful Process (Work) Detail Record (CRD 3.0 Rev5, 9.2). Belongs to an ACK transaction.
 */
final class SPW extends BaseDetailRecord
{
	public function __construct(TransactionGroup $TransactionGroup, ACK $Header)
	{
		parent::__construct('SPW', $TransactionGroup, $Header);

		$this->_addField('SocietyWorkIdentifier', [
			"Name"			=> "Society work identifier",
			"Start"			=> 20,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Unique identifier assigned to the work by the remitting society (MWN-4).",
		]);
		$this->_addField('ISWC', [
			"Name"			=> "ISWC",
			"Start"			=> 34,
			"Size"			=> 11,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "International Standard Work Code allocated to the work by the recipient.",
		]);

		return $this;
	}

	public function getACK(): ACK
	{
		return $this->Header;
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
	public function setISWC($value = null)
	{
		$this->field('ISWC')->setValue($value);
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
	public function getISWC()
	{
		return $this->field('ISWC')->getRawValue();
	}
}
