<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

class IswcFormatter
{
	public function __construct() {}

	public static function formatIswc($iswc)
	{
		// "T-345246800-1" -> "T3452468001"
		if (!$iswc) {
			return null;
		}
		$iswc = strtoupper(trim((string) $iswc));
		// TODO: check checkdigit
		return str_replace(['-', '.'], ['', ''], $iswc);
	}
}
