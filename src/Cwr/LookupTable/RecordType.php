<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class RecordType extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'GRH',
			'GRT',
			'HDR',
			'TRL',
			'ACK',
			'AGR',
			'EXC',
			'NWR',
			'ISW',
			'REV',
			'ALT',
			'ARI',
			'COM',
			'EWT',
			'IPA',
			'IND',
			'INS',
			'MSG',
			'NAT',
			'NCT',
			'NET',
			'NOW',
			'NPN',
			'NVT',
			'NWN',
			'OPU',
			'ORN',
			'OWR',
			'PER',
			'PWR',
			'REC',
			'SPT',
			'SPU',
			'SWR',
			'SWT',
			'TER',
			'VER',
		]);
	}
}