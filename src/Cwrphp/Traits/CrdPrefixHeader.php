<?php

declare(strict_types=1);

namespace Cwrphp\Traits;

use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;

/**
 * The three-column prefix of every CRD transaction and detail record
 * (CRD 2.2 Rev0, section 3 "Sequence Numbers").
 */
trait CrdPrefixHeader
{
	private function addPrefixData()
	{
		$this->_addField('RecordType', [
			"Name"			=> "Record type",
			"Start"			=> 1,
			"Size"			=> 3,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> 'Constant = "' . $this->RecordType . '"',
			"Value"			=> $this->RecordType,
		]);

		$this->_addField('TransactionSequenceNumber', [
			"Name"			=> "Transaction sequence",
			"Start"			=> 4,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Validation rule A. Transaction sequence numbers are relative to their transaction group. The first transaction in a group has sequence number zero; each subsequent transaction increments by one. Detail records carry the sequence number of their transaction.",
			"DynamicValue"	=> fn() => $this->TransactionGroup->TransactionSequenceNumber,
		]);
		$this->_addField('RecordSequenceNumber', [
			"Name"			=> "Record sequence",
			"Start"			=> 12,
			"Size"			=> 8,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Validation rule B. Zero in a transaction record; the first detail record following a transaction record has record sequence one, and each following detail record increments by one regardless of record type.",
			"DefaultValue"	=> "0",
		]);
	}
}
