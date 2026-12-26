<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Cwrphp\Validation\Edit;

/**
 * PWR: Publisher For Writer (CWR 2.1 Rev8, 5.12)
 *
 * Links the writer of the preceding SWR to the original publisher (or income participant)
 * that represents the writer. In 2.1 the link is made by Publisher IP # only; the Publisher
 * Sequence # field (111-112) was added in CWR 2.2, so the record ends at 110.
 */
final class PWR extends \Cwrphp\Model\CWR21\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;

	/**
	 * The SWR (or, invalidly, OWR) this PWR follows
	 */
	private $Writer;

	public function __construct(
		\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR21\Record\DetailRecord\SWR_or_OWR &$Writer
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
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The publisher interested party number pointing back to the SPU record for the original publisher/income participant representing this writer.",
		]);
		$this->_addField('PublisherName', [
			"Name"			=> "Publisher Name",
			"Start"			=> 29,
			"Size"			=> 45,
			"Format"		=> FormatData::FORMAT_TYPE_ALPHANUMERIC,
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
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
			"Required"		=> RequiredData::REQUIRED_TYPE_MANDATORY,
			"Description"	=> "The writer interested party number pointing back to the SWR record in an explicit link.",
			"DynamicValue"	=> fn() => $this->Writer->getInterestedPartyNumber(),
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
	 * The original publisher / income participant this PWR points at via Publisher IP #: the
	 * first SPU/OPU of the transaction with that Interested Party # that starts a chain
	 * (Publisher Type E or PA), or, failing that, any publisher with that number.
	 */
	public function getReferencedPublisher(): ?SPU_or_OPU
	{
		if (!$this->TransactionGroup) {
			return null;
		}
		$ip = trim((string) $this->getPublisherIPNumber());
		if ($ip === '') {
			return null;
		}
		$fallback = null;
		foreach ($this->TransactionGroup->getDetailRecordsOfType('SPU', 'OPU') as $publisher) {
			if (trim((string) $publisher->getInterestedPartyNumber()) !== $ip) {
				continue;
			}
			if (in_array($publisher->getPublisherType(), SPU_or_OPU::CHAIN_START_TYPES, true)) {
				return $publisher;
			}
			$fallback = $fallback ?? $publisher;
		}
		return $fallback;
	}

	/**
	 * Point this PWR at a publisher record: copies its IP # and name.
	 */
	public function setPublisher(SPU_or_OPU $publisher): self
	{
		$this->setPublisherIPNumber($publisher->getInterestedPartyNumber());
		$this->setPublisherName($publisher->getPublisherName());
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


	/**
	 * ==============================================
	 * VALIDATION (CWR 2.1 Rev8, 5.12 PWR)
	 * ==============================================
	 */
	public function edits(): array
	{
		return [
			// ---------------- Record level
			Edit::record(1)->rr()
				->describe('PWR may not follow an OWR.')
				->check(fn(PWR $r) => $r->followsControlledWriter()),

			Edit::record(2)->rr()
				->describe('PWR must immediately follow an SWR or an SWT or another PWR record within the order of NWR Transaction Level Validation 18.')
				->check(function (PWR $r) {
					$previous = $r->getPreviousRecord();
					return $previous && in_array($previous->getRecordType(), ['SWR', 'SWT', 'PWR'], true);
				}),

			// ---------------- Field level
			Edit::field(1, 'PublisherIPNumber')->tr()
				->describe('Publisher IP # must be entered and it must match an Interested Party # entered on a preceding SPU record indicating an original publisher or income participant.')
				->mustBeEntered()
				->check(function (PWR $r) {
					$publisher = $r->getReferencedPublisher();
					if ($publisher === null) {
						return 'No SPU with Interested Party # ' . trim((string) $r->getPublisherIPNumber()) . ' precedes this PWR';
					}
					if (!$publisher->isSPU()) {
						return 'Publisher IP # ' . trim((string) $r->getPublisherIPNumber()) . ' refers to an OPU, not an SPU';
					}
					return in_array($publisher->getPublisherType(), SPU_or_OPU::CHAIN_START_TYPES, true)
						? true
						: sprintf('Publisher %s is a %s, not an original publisher or income participant', trim((string) $r->getPublisherIPNumber()), $publisher->getPublisherType());
				}),

			Edit::field(2, 'PublisherName')->fr()
				->describe('Publisher Name must match the name of the publisher referenced by the Interested Party # field (default: the proper name referred to by the Interested Party #).')
				->when(fn(PWR $r) => $r->getReferencedPublisher() !== null)
				->check(fn(PWR $r) => strtoupper(trim((string) $r->getPublisherName())) === strtoupper(trim((string) $r->getReferencedPublisher()->getPublisherName()))),

			Edit::field(3, 'SubmitterAgreementNumber')->fr()->default(null)
				->describe('If Submitter Agreement Number is entered, it must match the identifier for an original agreement on file with the society of the original publisher or it must match an identifier in the AGR transaction with agreement type of "OS" or "OG".')
				->when(fn(PWR $r) => !$r->field('SubmitterAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(4, 'SocietyAssignedAgreementNumber')->fr()->default(null)
				->describe('If Society-Assigned Agreement Number is entered, it must match the identifier for an original agreement on file with the society of the original publisher.')
				->when(fn(PWR $r) => !$r->field('SocietyAssignedAgreementNumber')->isEmpty())
				->external('agreements on file at the society'),

			Edit::field(5, 'WriterIPNumber')->rr()
				->describe('Writer IP # must be entered and it must match the Interested Party # entered on the preceding SWR record.')
				->mustBeEntered()
				->mustEqual(fn(PWR $r) => $r->Writer->getInterestedPartyNumber()),
		];
	}
}
