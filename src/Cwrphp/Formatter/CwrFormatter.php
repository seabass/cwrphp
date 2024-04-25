<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

//use TextFormatter;

class CwrFormatter
{
	public function __construct() {}

	// v is float like 2.1
	public function formatCWRVersionForGRH($v = "")
	{
		$TextFormatter = new TextFormatter();

		if(!$v) {
			throw new Exception("CWR version missing");
		}
		$chunks = explode('.', trim((string) $v));
			
		if(sizeof($chunks) !=2) {
			throw new Exception("Invalid CWR version format provided");
		}

		return ""
			. $TextFormatter->zerofill($chunks[0], 2, STR_PAD_LEFT)
			. "."
			. $TextFormatter->zerofill($chunks[1], 2, STR_PAD_RIGHT)
			;


	}
}