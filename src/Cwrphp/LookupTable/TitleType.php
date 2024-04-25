<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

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