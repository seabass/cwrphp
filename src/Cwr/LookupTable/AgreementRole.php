<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class AgreementRole extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'AC',
			'AS',
		]);
	}
}