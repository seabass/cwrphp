<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

/**
 * Rejection levels used by the CWR specification for every edit.
 */
final class Level
{
	/**
	 * Entire File is rejected
	 */
	public const ER = 'ER';
	/**
	 * Entire Group is rejected
	 */
	public const GR = 'GR';
	/**
	 * Entire Transaction is rejected
	 */
	public const TR = 'TR';
	/**
	 * Entire Record is rejected
	 */
	public const RR = 'RR';
	/**
	 * Field is rejected and a default value is applied
	 */
	public const FR = 'FR';

	public const ALL = [self::ER, self::GR, self::TR, self::RR, self::FR];

	/**
	 * Levels that make the submission (or part of it) fail; FR only replaces a value.
	 */
	public const REJECTING = [self::ER, self::GR, self::TR, self::RR];

	public static function label(string $level): string
	{
		return [
			self::ER => 'Entire file rejected',
			self::GR => 'Entire group rejected',
			self::TR => 'Entire transaction rejected',
			self::RR => 'Entire record rejected',
			self::FR => 'Field rejected, default applied',
		][$level] ?? $level;
	}

	/**
	 * Severity order: higher is worse.
	 */
	public static function severity(string $level): int
	{
		return [self::FR => 1, self::RR => 2, self::TR => 3, self::GR => 4, self::ER => 5][$level] ?? 0;
	}
}
