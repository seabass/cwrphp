<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class WorkType extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'AC',
			'AL',
			'AM',
			'AR',
			'BD',
			'BG',
			'BL',
			'CC',
			'CD',
			'CL',
			'CT',
			'DN',
			'FK',
			'FM',
			'JG',
			'JZ',
			'LA',
			'LN',
			'NA',
			'OP',
			'PK',
			'PP',
			'RB',
			'RK',
			'RP',
			'SD',
			'SG',
			'SY',
			'TA',
		]);
	}
}