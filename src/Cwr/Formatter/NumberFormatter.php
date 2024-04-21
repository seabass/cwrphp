<?php

declare(strict_types=1);

namespace Cwr\Formatter;

class NumberFormatter extends Cwr
{

	public function formatNumber($n, $field_length)
	{
		if($field_length) {
			return (string) $this->zerofill($n, $field_length)
		} else {
			return (string) $n;
		}
	}

	private function zerofill($string = null, $length = null, $pad_type = STR_PAD_LEFT)
	{
		return str_pad((string) $string, $length, "0", $pad_type);
	}
}