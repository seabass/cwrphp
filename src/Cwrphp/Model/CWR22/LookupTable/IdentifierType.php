<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class IdentifierType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		//The type of identifier (“W” for Work, “R” for Recording, “P” for Product, “V“ for Video)
		$this->setData([
			"W" => "Work",
			"R" => "Recording",
			"P" => "Product",
			"V" => "Video",
		]);
	}
}
