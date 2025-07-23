<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

class TextFormatter
{
	public static function formatNumber($n, $field_length)
	{
		if ($field_length) {
			return (string) static::zerofill($n, $field_length);
		} else {
			return (string) $n;
		}
	}

	public static function zerofill(?string $string = null, ?int $length = null, $pad_type = STR_PAD_LEFT)
	{
		return str_pad($string, $length, "0", $pad_type);
	}

	public static function padWhitespace(?string $string = null, ?int $length = null, $pad_type = STR_PAD_RIGHT)
	{
		return str_pad($string, $length, " ", STR_PAD_RIGHT);
	}


	public static function whitespacefill(?int $length = null)
	{
		return str_pad("", $length, " ", STR_PAD_RIGHT);
	}

	public static function truncate(?string $string = null, ?int $length = null)
	{
		return substr($string, 0, $length);
	}
}
