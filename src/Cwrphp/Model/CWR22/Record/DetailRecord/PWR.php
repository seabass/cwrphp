<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;

/**
 * PWR: Publisher For Writer (CWR 2.2 Rev2, 5.14)
 *
 * Links the writer of the preceding SWR/OWR to the original publisher (or income
 * participant) that represents the writer, by Publisher Sequence #.
 */
final class PWR extends \Cwrphp\Model\CWR22\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;

	/**
	 * The SWR or OWR this PWR follows
	 */
	private $Writer;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SWR_or_OWR &$Writer
	) {
		parent::__construct('PWR');

		$this->TransactionGroup = $TransactionGroup;
		$this->Writer = $Writer;

		// Create DataElements
		$this->addPrefixData();

		$this->_addField('PublisherIPNumber', [
			"Name"			=> "Publisher IP #",
			"Start"			=> 20,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The publisher interested party number pointing back to the SPU/OPU record for the original publisher/income participant representing this writer.",
		]);
		$this->_addField('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 29,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The name of the publisher indicated by the Interested Party # field.",
		]);

		// 2.0
		$this->_addField('SubmitterAgreementNumber', [
			"Name"			=> "Submitter Agreement Number",
			"Start"			=> 74,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The unique number assigned to this agreement by the submitter.",
		]);
		$this->_addField('SocietyAssignedAgreementNumber', [
			"Name"			=> "Society-Assigned Agreement Number",
			"Start"			=> 88,
			"Size"			=> 14,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "The unique number assigned to this agreement by the society.",
		]);

		// 2.1
		$this->_addField('WriterIPNumber', [
			"Name"			=> "Writer IP #",
			"Start"			=> 102,
			"Size"			=> 9,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_CONDITIONAL,
			"Description"	=> "The writer interested party number pointing back to the SWR/OWR record in an explicit link.",
			"DynamicValue"	=> fn() => $this->Writer->getInterestedPartyNumber(),
		]);

		// 2.2
		$this->_addField('PublisherSequenceNumber', [
			"Name"			=> "Publisher Sequence #",
			"Start"			=> 111,
			"Size"			=> 2,
			"Format"		=> FormatData::FORMAT_TYPE_NUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "Reference to publisher chain this link relates to. This allows the specific original publisher/income participant entry for this relationship to be identified.",
		]);

		// Version 2.2R3 Fields: written only to files that declare revision 3 or later
		$this->_addField('RelinquishmentIndicator', [
			"Name"			=> "Relinquishment Indicator",
			"Start"			=> 113,
			"Size"			=> 1,
			"Format"		=> FormatData::FORMAT_TYPE_BOOLEAN,
			"Required"		=> RequiredData::REQUIRED_TYPE_OPTIONAL,
			"Description"	=> "Indicates whether the publisher has relinquished his rights.",
			"SinceRevision"	=> 3,
		]);

		return $this;
	}

	public function getWriter(): SWR_or_OWR
	{
		return $this->Writer;
	}

	public function followsControlledWriter(): bool
	{
		return $this->Writer->getRecordType() === 'SWR';
	}

	/**
	 * The original publisher / income participant (chain start) this PWR points at via Publisher Sequence #.
	 */
	public function getReferencedPublisher(): ?SPU_or_OPU
	{
		if (!$this->TransactionGroup) {
			return null;
		}
		$sequence = $this->getPublisherSequenceNumber();
		foreach ($this->TransactionGroup->getDetailRecordsOfType('SPU', 'OPU') as $publisher) {
			if ($publisher->getPublisherSequenceNumber() === $sequence) {
				return $publisher; // first record of the chain
			}
		}
		return null;
	}

	/**
	 * Point this PWR at a publisher record: copies its IP #, name and sequence number.
	 */
	public function setPublisher(SPU_or_OPU $publisher): self
	{
		$this->setPublisherIPNumber($publisher->getInterestedPartyNumber());
		$this->setPublisherName($publisher->getPublisherName());
		$this->setPublisherSequenceNumber($publisher->getPublisherSequenceNumber());
		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setPublisherIPNumber($value = null)
	{
		$this->field('PublisherIPNumber')->setValue($value);
		return $this;
	}
	public function setPublisherName($value = null)
	{
		$this->field('PublisherName')->setValue($value);
		return $this;
	}
	public function setSubmitterAgreementNumber($value = null)
	{
		$this->field('SubmitterAgreementNumber')->setValue($value);
		return $this;
	}
	public function setSocietyAssignedAgreementNumber($value = null)
	{
		$this->field('SocietyAssignedAgreementNumber')->setValue($value);
		return $this;
	}
	public function setWriterIPNumber($value = null)
	{
		$this->field('WriterIPNumber')->setValue($value);
		return $this;
	}
	public function setPublisherSequenceNumber($value = null)
	{
		$this->field('PublisherSequenceNumber')->setValue($value);
		return $this;
	}
	/**
	 * Rev3: whether the publisher has relinquished its rights for this writer.
	 */
	public function setRelinquishmentIndicator($value = null)
	{
		$this->field('RelinquishmentIndicator')->setValue($value);
		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getPublisherIPNumber()
	{
		return $this->field('PublisherIPNumber')->getRawValue();
	}
	public function getPublisherName()
	{
		return $this->field('PublisherName')->getRawValue();
	}
	public function getSubmitterAgreementNumber()
	{
		return $this->field('SubmitterAgreementNumber')->getRawValue();
	}
	public function getSocietyAssignedAgreementNumber()
	{
		return $this->field('SocietyAssignedAgreementNumber')->getRawValue();
	}
	public function getWriterIPNumber()
	{
		return $this->field('WriterIPNumber')->getRawValue();
	}
	public function getPublisherSequenceNumber()
	{
		return $this->field('PublisherSequenceNumber')->getRawValue();
	}
	public function getRelinquishmentIndicator()
	{
		return $this->field('RelinquishmentIndicator')->getRawValue();
	}


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.2 Rev2, 5.14 PWR)
	 * ==============================================
	 */
	public function edits(): array
	{
		$controlled = fn(PWR $r) => $r->followsControlledWriter();
		$usPros = [Society::ASCAP, Society::BMI, Society::SESAC];

		return [
			Edit::field(3, 'SubmitterAgreementNumber')->fr()->default(null)
				->describe('If Submitter Agreement Number is entered, it must match the identifier for an original agreement on file with the society of the original publisher or it must match an identifier in the AGR transaction with agreement type of "OS" or "OG".')
				->when(fn(PWR $r) => !$r->field('SubmitterAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(4, 'SocietyAssignedAgreementNumber')->fr()->default(null)
				->describe('If Society-Assigned Agreement Number is entered, it must match the identifier for an original agreement on file with the society of the original publisher.')
				->when(fn(PWR $r) => !$r->field('SocietyAssignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::record(6)->since(2.2)->tr()->societies(Society::MUSICMARK)
				->describe('If SWR is BMI then any related publisher must be BMI or non-US PRO. If SWR is ASCAP then any related publisher must be ASCAP or non-US PRO.')
				->when(fn(PWR $r) => $r->followsControlledWriter() && in_array($r->Writer->getPRAffiliationSocietyNumber(), [Society::ASCAP, Society::BMI], true) && $r->getReferencedPublisher() !== null)
				->check(function (PWR $r) use ($usPros) {
					$publisherSociety = $r->getReferencedPublisher()->getPRAffiliationSocietyNumber();
					if (!in_array($publisherSociety, $usPros, true)) {
						return true; // non-US PRO
					}
					return $publisherSociety === $r->Writer->getPRAffiliationSocietyNumber();
				}),

			Edit::field(7, 'PublisherSequenceNumber')->since(2.2)->tr()
				->describe('Publisher Sequence # must be entered and it must match the Publisher Sequence # of the relating Original SPU/OPU record.')
				->mustBeEntered()
				->check(fn(PWR $r) => $r->getReferencedPublisher() !== null),

			Edit::field(8, 'WriterIPNumber')->since(2.2)->tr()
				->describe('For controlled chains (where the PWR follows an SWR) writer IP # must be entered.')
				->when($controlled)->mustBeEntered(),

			Edit::field(9, 'PublisherIPNumber')->since(2.2)->tr()
				->describe('For controlled chains (where the PWR follows an SWR) the Publisher IP # must be entered.')
				->when($controlled)->mustBeEntered(),

			Edit::field(10, 'PublisherName')->since(2.2)->tr()
				->describe('For controlled chains (where the PWR follows an SWR) the Publisher Name must be entered.')
				->when($controlled)->mustBeEntered(),

			Edit::field(11, 'WriterIPNumber')->since(2.2)->tr()
				->describe('Writer IP # must match the Interested Party # entered on the preceding SWR/OWR record. Note this can be blank on an OWR record.')
				->when(fn(PWR $r) => !$r->field('WriterIPNumber')->isEmpty())
				->mustEqual(fn(PWR $r) => $r->Writer->getInterestedPartyNumber()),

			Edit::field(12, 'PublisherIPNumber')->since(2.2)->tr()
				->describe('Publisher IP # must match the Interested Party # for the original publisher/income participant referenced by the publisher sequence # field. Note this can be blank on an OWR record.')
				->when(fn(PWR $r) => !$r->field('PublisherIPNumber')->isEmpty() && $r->getReferencedPublisher() !== null)
				->mustEqual(fn(PWR $r) => $r->getReferencedPublisher()->getInterestedPartyNumber()),

			Edit::field(13, 'PublisherName')->since(2.2)->fr()
				->describe('Publisher Name must match the name of the original publisher/income participant referenced by the publisher sequence # field.')
				->when(fn(PWR $r) => !$r->field('PublisherName')->isEmpty() && $r->getReferencedPublisher() !== null)
				->check(fn(PWR $r) => strtoupper(trim((string) $r->getPublisherName())) === strtoupper(trim((string) $r->getReferencedPublisher()->getPublisherName()))),

			Edit::field(14, 'SubmitterAgreementNumber')->since(2.2)->tr()->societies(Society::ICE)
				->describe('Agreement number missing on PWR.')
				->check(fn(PWR $r) => !$r->field('SubmitterAgreementNumber')->isEmpty() || !$r->field('SocietyAssignedAgreementNumber')->isEmpty()),

			Edit::record(15)->since(2.2)->tr()->societies(Society::ICE)
				->describe('Agreement not found in ICE on quoted combination of Submitter, Assignor and Agreement number on PWR on transaction.')
				->external('ICE agreement database'),

			Edit::record(16)->since(2.2)->tr()->societies(Society::ICE)
				->describe('Agreement is terminated.')
				->external('ICE agreement database'),

			Edit::record(17)->since(2.2)->tr()->societies(Society::ICE)
				->describe('Agreement number on PWR does not exist in ICE.')
				->external('ICE agreement database'),

			Edit::record(18)->since(2.2)->tr()->societies(Society::ICE)
				->describe("Claimed territory on transaction is not included on publisher's agreement in ICE.")
				->external('ICE agreement database'),

			Edit::record(19)->since(2.2)->tr()->societies(Society::ICE)
				->describe('Original publisher on transaction does not own the quoted agreement number.')
				->external('ICE agreement database'),

			// Version 2.2R3 Edits (the spec gives no rejection level; TR as for the other PWR edits)
			Edit::field(20, 'RelinquishmentIndicator')->tr()->sinceRevision(3)
				->describe('If entered, the Relinquishment Indicator must be equal to "Y" or "N".')
				->check(function (PWR $r) {
					$v = $r->getRelinquishmentIndicator();
					return $v === null || $v === '' || is_bool($v);
				}),
		];
	}
}
