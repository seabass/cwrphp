<?php

declare(strict_types=1);

namespace Cwr\Formatter;

class NumberFormatter
{

	public function __construct() {}

	public function formatNumber($n, $field_length)
	{
		if($field_length) {
			return (string) $this->zerofill($n, $field_length);
		} else {
			return (string) $n;
		}
	}

	public function zerofill($string = null, $length = null, $pad_type = STR_PAD_LEFT)
	{
		return str_pad((string) $string, $length, "0", $pad_type);
	}


	public function whitespacefill($length = null)
	{
		return str_pad((string) "", $length, " ", STR_PAD_RIGHT);
	}

	public function truncate($string = null, $length = null)
	{
		return substr((string) $string, 0, $length);
	}
}