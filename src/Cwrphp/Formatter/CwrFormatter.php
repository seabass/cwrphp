<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

use \Cwrphp\Formatter\TextFormatter;

class CwrFormatter
{
	public function __construct() {}

	// v is float like 2.1
	public static function formatCWRVersionForGRH($v = "")
	{
		if(!$v) {
			throw new Exception("CWR version missing");
		}
		$chunks = explode('.', trim((string) $v));
			
		if(sizeof($chunks) !=2) {
			throw new Exception("Invalid CWR version format provided");
		}

		return ""
			. TextFormatter::zerofill($chunks[0], 2, STR_PAD_LEFT)
			. "."
			. TextFormatter::zerofill($chunks[1], 2, STR_PAD_RIGHT)
			;


	}
	// v is float like 2.1
	public static function formatCWRVersionForHDR($v = "")
	{
		if(!$v) {
			throw new Exception("CWR version missing");
		}
		$chunks = explode('.', trim((string) $v));
			
		if(sizeof($chunks) !=2) {
			throw new Exception("Invalid CWR version format provided");
		}

		return ""
			. TextFormatter::zerofill($chunks[0], 1, STR_PAD_LEFT)
			. "."
			. TextFormatter::zerofill($chunks[1], 1, STR_PAD_RIGHT)
			;


	}
}