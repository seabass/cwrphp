<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

class IsrcFormatter
{
	public static function formatIsrc($isrc)
	{
		if (!$isrc) {
			return null;
		}
		$isrc = strtoupper(trim((string) $isrc));
		return str_replace('-', '', $isrc);
	}
}
