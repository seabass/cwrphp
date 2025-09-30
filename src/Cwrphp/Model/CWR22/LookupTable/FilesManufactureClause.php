<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class FilesManufactureClause extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'M' => [
				'text' => "Manufacture Clause",
				'description' => "A stipulation which lays down that the acquiring party has acquired rights for products manufactured in the territories in agreement irrespective of the country of sale. This field is mandatory for specific agreements i.e. if Agreement Type = OS or PS.",
			],

			'S' => [
				'text' => "Sales Clause",
				'description' => "A stipulation which lays down that the acquiring party has acquired rights for products sold in the territories in agreement irrespective of the country of manufacture.",
			],
		]);
	}
}
