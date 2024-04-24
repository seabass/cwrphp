<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class WriterDesignationCode extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'A ',
			'AD',
			'AR',
			'C',
			'CA',
			'PA',
			'SA',
			'SR',
			'TR',
		]);
	}
}