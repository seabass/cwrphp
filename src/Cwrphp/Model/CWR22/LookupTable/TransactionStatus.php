<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class TransactionStatus extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'AC',
			'AS',
			'CO',
			'DU',
			'NP',
			'RA',
			'RC',
			'RJ',
		]);
	}
}
