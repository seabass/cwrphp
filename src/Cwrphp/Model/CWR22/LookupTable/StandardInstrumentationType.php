<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class StandardInstrumentationType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'AUD',
			'BBA',
			'BCH',
			'BND',
			'BQN',
			'BQU',
			'BRC',
			'BTR',
			'BXT',
			'CAO',
			'CBA',
			'CCH',
			'CEN',
			'CHO',
			'CLC',
			'COR',
			'CQN',
			'DCH',
			'FLC',
			'GML',
			'GQT',
			'HNC',
			'JZE',
			'MCH',
			'MXC',
			'OQU',
			'ORC',
			'PCE',
			'PDU',
			'PFH',
			'PQN',
			'PQU',
			'PTR',
			'SBA',
			'SGT',
			'SOC',
			'SOR',
			'SQN',
			'SQT',
			'SQU',
			'TBC',
			'TCH',
			'TPC',
			'TUC',
			'UCH',
			'WCH',
			'WEN',
			'WQN',
			'WQR',
			'YCH',
		]);
	}
}
