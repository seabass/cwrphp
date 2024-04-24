<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class TitleType extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'AL',
			'AT',
			'ET',
			'FT',
			'IT',
			'OL',
			'OT',
			'PT',
			'RT',
			'TE',
			'TT',
		]);
	}
}