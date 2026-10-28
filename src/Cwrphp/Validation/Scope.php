<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

/**
 * What an edit looks at. Mirrors the "Field Level / Record Level / Transaction Level"
 * headings of the specification; group and file level edits come from the control records.
 */
final class Scope
{
	public const FIELD = 'F';
	public const RECORD = 'R';
	public const TRANSACTION = 'T';
	public const GROUP = 'G';
	public const FILE = 'E';

	public static function label(string $scope): string
	{
		return [
			self::FIELD => 'Field level',
			self::RECORD => 'Record level',
			self::TRANSACTION => 'Transaction level',
			self::GROUP => 'Group level',
			self::FILE => 'File level',
		][$scope] ?? $scope;
	}
}
