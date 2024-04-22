<?php

declare(strict_types=1);

namespace Cwr\Formatter;

//use NumberFormatter;

class CwrFormatter
{
	public function __construct() {}

	// v is float like 2.1
	public function formatCWRVersionForGRH($v = "")
	{
		$NumberFormatter = new NumberFormatter();

		if(!$v) {
			throw new Exception("CWR version missing");
		}
		$chunks = explode('.', trim((string) $v));
			
		if(sizeof($chunks) !=2) {
			throw new Exception("Invalid CWR version format provided");
		}

		return ""
			. $NumberFormatter->zerofill($chunks[0], 2, STR_PAD_LEFT)
			. "."
			. $NumberFormatter->zerofill($chunks[1], 2, STR_PAD_RIGHT)
			;


	}
}