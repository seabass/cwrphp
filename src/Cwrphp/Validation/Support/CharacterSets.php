<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Support;

/**
 * Allowed characters per the CIS Character Set (SR06-1311aR10) as referenced by the
 * CWR edits: the "Titles" section for work titles and the "Names" section for party names.
 */
final class CharacterSets
{
	/**
	 * Titles: printable ASCII except lower case; typographic extras are not allowed.
	 */
	public const TITLES = "/^[ !\"#$%&'()*+,\\-.\\/0-9:;<=>?@A-Z\\[\\\\\\]^_`{}~]*$/";

	/**
	 * Names: letters, digits and a small set of punctuation.
	 */
	public const NAMES = "/^[ !#$%&'()+,\\-.\\/0-9?@A-Z`]*$/";

	public static function isValidTitle(?string $text): bool
	{
		return $text === null || $text === '' || preg_match(self::TITLES, strtoupper($text)) === 1;
	}

	public static function isValidName(?string $text): bool
	{
		return $text === null || $text === '' || preg_match(self::NAMES, strtoupper($text)) === 1;
	}
}
