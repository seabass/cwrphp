<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

use Cwrphp\Model;
use Cwrphp\Validation\Crd\CrdFileEdits;

/**
 * Runs every applicable CWR edit against a Transmission (or part of one) and
 * returns a ValidationReport.
 *
 * Edits come from three places:
 *  - each record's edits() (field and record level, as numbered in the spec);
 *  - each transaction header's transactionEdits() (transaction level, subject = TransactionGroup);
 *  - the structural edits of the record prefix and control records (sequence numbers,
 *    group ids, counts), which are built in here.
 */
final class TransmissionValidator
{
	/**
	 * Validate a whole transmission.
	 */
	public function validate($transmission, ?ValidationContext $ctx = null): ValidationReport
	{
		$ctx = $ctx ?? ValidationContext::forTransmission($transmission);
		if ($ctx->getTransmission() === null) {
			$ctx->setTransmission($transmission);
		}
		$report = new ValidationReport();

		$this->validateRecord($transmission->__getRecord('HDR'), $ctx, $report);

		$groups = $transmission->__getStructure('Groups');
		foreach ($groups as $group) {
			$this->validateRecord($group->__getRecord('GRH'), $ctx, $report);
			foreach ($group->__getStructure('TransactionGroups') as $transactionGroup) {
				$this->validateTransaction($transactionGroup, $ctx, $report);
			}
			$this->validateRecord($group->__getRecord('GRT'), $ctx, $report);
		}

		$this->validateRecord($transmission->__getRecord('TRL'), $ctx, $report);

		$this->runEdits(StructuralEdits::fileEdits(), $transmission, $ctx, $report);
		if ($transmission instanceof \Cwrphp\Model\Crd\Structure\Transmission) {
			$this->runEdits(CrdFileEdits::fileEdits(), $transmission, $ctx, $report);
		}
		$this->runEdits($this->profileFileEdits($ctx), $transmission, $ctx, $report);
		$this->runEdits($this->bind($ctx->getExtraEdits('FILE'), 'FILE'), $transmission, $ctx, $report);

		return $report;
	}

	/**
	 * Validate one transaction: its header, its detail records, and the transaction-level edits.
	 */
	public function validateTransaction($transactionGroup, ?ValidationContext $ctx = null, ?ValidationReport $report = null): ValidationReport
	{
		$ctx = $ctx ?? new ValidationContext();
		$report = $report ?? new ValidationReport();

		$header = $transactionGroup->getTransaction();
		$this->validateRecord($header, $ctx, $report);

		foreach ($transactionGroup->getDetailRecords() as $record) {
			$this->validateRecord($record, $ctx, $report);
			// AGR/NWR/REV/EXC embedded in an ACK carry their own transaction edits
			if ($record instanceof \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord) {
				$this->runEdits($this->bind($record->transactionEdits(), $record->getRecordType()), $transactionGroup, $ctx, $report);
			}
		}

		$this->runEdits($this->bind($header->transactionEdits(), $header->getRecordType()), $transactionGroup, $ctx, $report);
		$this->runEdits(StructuralEdits::transactionEdits(), $transactionGroup, $ctx, $report);

		return $report;
	}

	/**
	 * Validate the field and record level edits of a single record.
	 */
	public function validateRecord($record, ?ValidationContext $ctx = null, ?ValidationReport $report = null): ValidationReport
	{
		$ctx = $ctx ?? new ValidationContext();
		$report = $report ?? new ValidationReport();
		if (!$record) {
			return $report;
		}
		$this->runEdits($this->editsFor($record, $ctx), $record, $ctx, $report);
		return $report;
	}

	/**
	 * File level edits contributed by the society profiles in force: accepted versions.
	 *
	 * @return Edit[]
	 */
	private function profileFileEdits(ValidationContext $ctx): array
	{
		$edits = [];
		foreach ($ctx->getProfiles() as $profile) {
			if (!$profile->getAcceptedVersions()) {
				continue;
			}
			$edits[] = Edit::file(1)->er()
				->describe(sprintf('%s accepts %s.', $profile->getName(), implode(', ', array_map('strval', $profile->getAcceptedVersions()))))
				->check(fn($t, ValidationContext $c) => $profile->accepts($c->getFormatVersion()) ? true : sprintf('%s does not accept %s', $profile->getName(), $c->getFormatVersion()))
				->source($profile->getName())
				->forRecordType('FILE');
		}
		return $edits;
	}

	/**
	 * All field/record edits for a record, bound to its record type, plus user-added edits.
	 *
	 * @return Edit[]
	 */
	public function editsFor($record, ?ValidationContext $ctx = null): array
	{
		$type = $record->getRecordType();
		$edits = $this->bind(method_exists($record, 'edits') ? $record->edits() : [], $type);
		if ($ctx) {
			$edits = array_merge($edits, $this->bind($ctx->getExtraEdits($type), $type));
			foreach ($edits as $i => $edit) {
				$override = $edit->getSource() === null ? $ctx->getDefaultOverride($edit->getSpecId()) : null;
				if ($override !== null) {
					$edits[$i] = $edit->withDefault($override[0]);
				}
			}
		}
		return $edits;
	}

	/**
	 * Apply the spec defaults for FR violations that define one. Returns the number of fields changed.
	 */
	public function applyDefaults(ValidationReport $report): int
	{
		$n = 0;
		foreach ($report->getFieldRejections() as $violation) {
			$edit = $violation->getEdit();
			$record = $violation->getRecord();
			if ($record && $edit->hasDefault() && $edit->getFieldKey() && $record->field($edit->getFieldKey())) {
				$record->field($edit->getFieldKey())->setValue($edit->getDefault());
				$n++;
			}
		}
		return $n;
	}

	/** @param Edit[] $edits */
	private function runEdits(array $edits, $subject, ValidationContext $ctx, ValidationReport $report): void
	{
		foreach ($edits as $edit) {
			if ($ctx->isSuppressed($edit)) {
				continue;
			}
			if (!$edit->appliesTo($subject, $ctx)) {
				continue;
			}
			$report->countEvaluated();
			$violation = $edit->evaluate($subject, $ctx);
			if ($violation) {
				$report->add($violation);
			}
		}
	}

	/** @param Edit[] $edits */
	private function bind(array $edits, string $recordType): array
	{
		return array_map(fn(Edit $e) => $e->forRecordType($recordType), $edits);
	}
}
