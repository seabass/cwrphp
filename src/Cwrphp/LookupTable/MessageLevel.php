<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class MessageLevel extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'E',
			'F',
			'G',
			'R',
			'T',
		]);
	}
}