<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

class TextFormatter
{
	public function __construct() {}

	public static function formatNumber($n, $field_length)
	{
		if ($field_length) {
			return (string) $this->zerofill($n, $field_length);
		} else {
			return (string) $n;
		}
	}

	public static function zerofill(string $string = null, int $length = null, $pad_type = STR_PAD_LEFT)
	{
		return (string) str_pad($string, $length, "0", $pad_type);
	}

	public static function padWhitespace(string $string = null, int $length = null, $pad_type = STR_PAD_RIGHT)
	{
		return (string) str_pad($string, $length, " ", STR_PAD_RIGHT);
	}


	public static function whitespacefill(int $length = null)
	{
		return (string) str_pad("", $length, " ", STR_PAD_RIGHT);
	}

	public static function truncate(string $string = null, int $length = null)
	{
		return (string) substr($string, 0, $length);
	}
}
