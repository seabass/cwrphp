<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class SenderType extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'PB',
			'SO',
			'AA',
			'WR',
		]);
	}
}
