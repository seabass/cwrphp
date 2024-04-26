<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

class EanFormatter
{

	public function __construct() {}
	
	public static function formatEan($Ean)
	{
		if(!$Ean) {
			return null;
		}
		// TODO: verify check-digit
		$Ean = preg_replace("/[^0-9]/", "", (string) $Ean);
		return substr(str_pad((string) $Ean, 13, "0", STR_PAD_LEFT), -13);
	}
}