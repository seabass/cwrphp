<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Structure\TransactionGroup;

/**
 * Edits that concern the shape of the file rather than a single record's content:
 * the record prefix sequence numbers (spec 2.1 "Record Prefixes") and the file level
 * validation of section 3.4. Control record counts live in GRH/GRT/TRL::edits().
 */
final class StructuralEdits
{
	/**
	 * Record prefix edits, evaluated per transaction (subject = TransactionGroup).
	 * Ids are PFX-F2 .. PFX-F8.
	 *
	 * @return Edit[]
	 */
	public static function transactionEdits(): array
	{
		return array_map(fn(Edit $e) => $e->forRecordType('PFX'), [
			Edit::transaction(2)->er()
				->describe('If this is the first transaction header in the group, Transaction Sequence # must be equal to 0.')
				->when(fn(TransactionGroup $tg) => self::indexInGroup($tg) === 0)
				->check(fn(TransactionGroup $tg) => self::prefix($tg->getTransaction(), 'TransactionSequenceNumber') === 0),

			Edit::transaction(3)->tr()
				->describe("If this is a transaction header that is not the first transaction header in the group, the Transaction Sequence # must be equal to the previous transaction's Transaction Sequence # incremented by 1.")
				->when(fn(TransactionGroup $tg) => self::indexInGroup($tg) > 0)
				->check(function (TransactionGroup $tg) {
					$previous = self::previousInGroup($tg);
					return $previous === null
						|| self::prefix($tg->getTransaction(), 'TransactionSequenceNumber') === self::prefix($previous->getTransaction(), 'TransactionSequenceNumber') + 1;
				}),

			Edit::transaction(4)->tr()
				->describe("If this is a detail record, the Transaction Sequence # must be equal to the previous record's Transaction Sequence #.")
				->check(function (TransactionGroup $tg) {
					$expected = self::prefix($tg->getTransaction(), 'TransactionSequenceNumber');
					foreach ($tg->getDetailRecords() as $record) {
						if (self::prefix($record, 'TransactionSequenceNumber') !== $expected) {
							return sprintf('Detail record %s #%s carries Transaction Sequence # %s, transaction header has %s', $record->getRecordType(), self::prefix($record, 'RecordSequenceNumber'), self::prefix($record, 'TransactionSequenceNumber'), $expected);
						}
					}
					return true;
				}),

			Edit::transaction(5)->er()
				->describe('If this is a transaction header record, the Record Sequence # must be equal to zero.')
				->check(fn(TransactionGroup $tg) => self::prefix($tg->getTransaction(), 'RecordSequenceNumber') === 0),

			Edit::transaction(6)->er()
				->describe("If this is a detail record, the Record Sequence # must be equal to the previous record's Record Sequence # incremented by 1.")
				->check(function (TransactionGroup $tg) {
					$expected = 1;
					foreach ($tg->getDetailRecords() as $record) {
						$actual = self::prefix($record, 'RecordSequenceNumber');
						if ($actual !== $expected) {
							return sprintf('%s record has Record Sequence # %s, expected %d', $record->getRecordType(), $actual, $expected);
						}
						$expected++;
					}
					return true;
				}),
		]);
	}

	/**
	 * File level edits (spec 3.4), subject = Transmission. Ids are FILE-E*.
	 *
	 * @return Edit[]
	 */
	public static function fileEdits(): array
	{
		return array_map(fn(Edit $e) => $e->forRecordType('FILE'), [
			Edit::file(3)->er()
				->describe('If the second record on the file is not record type GRH, the entire file will be rejected.')
				->check(fn($t) => count($t->__getStructure('Groups')) > 0),

			Edit::file(6)->er()
				->describe('If record type GRH is not followed by a transaction header record type, the entire file will be rejected.')
				->check(function ($t) {
					foreach ($t->__getStructure('Groups') as $group) {
						if (count($group->__getStructure('TransactionGroups')) === 0) {
							return sprintf('Group %s (%s) contains no transactions', $group->getGroupID(), $group->getTransactionType());
						}
					}
					return true;
				}),

			Edit::file(9)->er()
				->describe('If the header (HDR) contains an invalid version number, the entire file will be rejected.')
				->when(fn($t) => !$t->__getRecord('HDR')->field('Version')->isEmpty())
				->check(fn($t) => (string) $t->__getRecord('HDR')->field('Version')->getRawValue() === '2.2'),
		]);
	}

	// --- helpers

	public static function prefix($record, string $key)
	{
		if (!$record) {
			return null;
		}
		$field = $record->field($key);
		return $field ? $field->getRawValue() : null;
	}

	public static function indexInGroup(TransactionGroup $tg): int
	{
		$i = 0;
		foreach ($tg->getGroup()->__getStructure('TransactionGroups') as $other) {
			if ($other === $tg) {
				return $i;
			}
			$i++;
		}
		return -1;
	}

	public static function previousInGroup(TransactionGroup $tg): ?TransactionGroup
	{
		$previous = null;
		foreach ($tg->getGroup()->__getStructure('TransactionGroups') as $other) {
			if ($other === $tg) {
				return $previous;
			}
			$previous = $other;
		}
		return null;
	}
}
