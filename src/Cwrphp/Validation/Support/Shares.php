<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Support;

/**
 * Share arithmetic. CWR shares are integers with two implied decimals: 10000 = 100.00%.
 * The specification allows a tolerance of +/- 00006 (0.06%) on totals.
 */
final class Shares
{
	public const FULL = 10000;
	public const HALF = 5000;
	public const TOLERANCE = 6;

	public static function int($value): int
	{
		return is_int($value) ? $value : (ctype_digit((string) $value) ? (int) $value : 0);
	}

	/** Whether $actual equals $expected within the spec tolerance. */
	public static function equalsWithinTolerance(int $actual, int $expected, int $tolerance = self::TOLERANCE): bool
	{
		return abs($actual - $expected) <= $tolerance;
	}

	/** Whether $actual is at most $max, allowing the spec tolerance above it. */
	public static function atMostWithinTolerance(int $actual, int $max, int $tolerance = self::TOLERANCE): bool
	{
		return $actual <= $max + $tolerance;
	}

	/** Whether $actual is zero, or at least $min (within tolerance). */
	public static function zeroOrAtLeast(int $actual, int $min, int $tolerance = self::TOLERANCE): bool
	{
		return $actual === 0 || $actual >= $min - $tolerance;
	}

	/**
	 * Sum of a share field across records.
	 *
	 * @param iterable $records
	 * @param string $getter e.g. 'getPROwnershipShare'
	 */
	public static function sum(iterable $records, string $getter): int
	{
		$total = 0;
		foreach ($records as $record) {
			$total += self::int($record->$getter());
		}
		return $total;
	}

	/** Format an integer share as a percentage string for messages ("50.00%"). */
	public static function percent(int $share): string
	{
		return sprintf('%.2f%%', $share / 100);
	}
}
