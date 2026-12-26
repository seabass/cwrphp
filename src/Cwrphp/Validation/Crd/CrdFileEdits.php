<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Cwrphp\Validation\Edit;
use Cwrphp\Validation\ValidationContext;

/**
 * File level edits of a CRD file (subject = Transmission), ids FILE-E9 and up; FILE-E1 to
 * FILE-E8 are the CIS file level rules shared with CWR (StructuralEdits::fileEdits()).
 *
 * CRD 2.2 Rev0 §2.2 and §7/§8, CRD 3.0 Rev5 §2.3 and §7/§8.
 */
final class CrdFileEdits
{
	/**
	 * @return Edit[]
	 */
	public static function fileEdits(): array
	{
		return array_map(fn(Edit $e) => $e->forRecordType('FILE'), [
			Edit::file(9)->er()
				->describe('A CRD file containing acknowledgement records must not contain any other types of transactions.')
				->check(function ($t) {
					$types = array_map(fn($g) => $g->getTransactionType(), $t->getGroups());
					return !in_array('ACK', $types, true) || count(array_unique($types)) === 1;
				}),

			Edit::file(10)->er()
				->describe('Metadata may not follow exploitation: the Society Distribution Notification must precede the Musical Work Notification transactions.')
				->check(function ($t) {
					$sdnAt = $mwnAt = null;
					foreach ($t->getGroups() as $i => $g) {
						if ($g->getTransactionType() === 'SDN' && $sdnAt === null) {
							$sdnAt = $i;
						}
						if ($g->getTransactionType() === 'MWN' && $mwnAt === null) {
							$mwnAt = $i;
						}
					}
					return $sdnAt === null || $mwnAt === null || $sdnAt < $mwnAt;
				}),

			Edit::file(11)->er()
				->describe('Transaction groups appear in the order SDN, MWN, AHP, SIN, RGT (the RGT group last, immediately before the TRL).')
				->check(function ($t) {
					$order = array_flip(\Cwrphp\Model\Crd\Structure\Transmission::TRANSACTION_TYPES);
					$last = -1;
					foreach ($t->getGroups() as $g) {
						$rank = $order[$g->getTransactionType()] ?? 99;
						if ($rank < $last) {
							return sprintf('Group %s follows a %s group', $g->getTransactionType(), array_search($last, $order, true));
						}
						$last = $rank;
					}
					return true;
				}),

			Edit::file(12)->er()
				->describe('A distribution file must contain exactly one SDN group holding one SDN record.')
				->when(fn($t) => $t->getGroup('ACK') === null)
				->check(function ($t) {
					$sdnGroups = array_filter($t->getGroups(), fn($g) => $g->getTransactionType() === 'SDN');
					if (count($sdnGroups) !== 1) {
						return sprintf('%d SDN groups found', count($sdnGroups));
					}
					$n = reset($sdnGroups)->countTransactions();
					return $n === 1 ? true : sprintf('The SDN group holds %d transactions', $n);
				}),

			Edit::file(13)->er()->since(3.0)
				->describe('The Royalty Grand Totals transaction is mandatory from CRD 3.0: one RGT group per file.')
				->when(fn($t) => $t->getGroup('ACK') === null)
				->check(fn($t) => count(array_filter($t->getGroups(), fn($g) => $g->getTransactionType() === 'RGT')) === 1),

			Edit::file(14)->er()
				->describe('Zero or one Royalty Grand Totals group per file.')
				->check(fn($t) => count(array_filter($t->getGroups(), fn($g) => $g->getTransactionType() === 'RGT')) <= 1),

			Edit::file(15)->er()
				->describe('There must be a single Society Specific Information Notification transaction group, which appears as the last transaction group before the grand totals.')
				->check(fn($t) => count(array_filter($t->getGroups(), fn($g) => $g->getTransactionType() === 'SIN')) <= 1),

			Edit::file(16)->er()
				->describe('Each group transaction type can only be used once per file.')
				->check(function ($t) {
					$types = array_map(fn($g) => $g->getTransactionType(), $t->getGroups());
					$dupes = array_filter(array_count_values($types), fn($n) => $n > 1);
					return $dupes ? 'Repeated groups: ' . implode(', ', array_keys($dupes)) : true;
				}),

			Edit::file(17)->er()
				->describe('The SDN version number must match the version and revision the file is being validated as.')
				->check(function ($t, ValidationContext $ctx) {
					$sdn = $t->getSDN();
					if (!$sdn || $ctx->getFileVersion() === null) {
						return true;
					}
					$expected = $t->getVersionNumber();
					$actual = trim((string) $sdn->getVersionNumber());
					return $actual === '' || $actual === $expected ? true : sprintf('SDN version number "%s" does not match %s (%s)', $actual, (string) $ctx->getFormatVersion(), $expected);
				}),
		]);
	}
}
