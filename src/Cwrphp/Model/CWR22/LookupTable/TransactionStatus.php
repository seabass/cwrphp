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
			'DI', // In Dispute (CWR08-3615R2, 2026-06-17)
			'DU',
			'NP',
			'RA',
			'RC',
			'RJ',
		]);
	}
}
