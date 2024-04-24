<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class MusicWorkDistributionCategory extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'JAZ',
			'POP',
			'SER',
			'UNC',
		]);
	}
}