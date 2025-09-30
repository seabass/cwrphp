<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class WorkType extends \Cwrphp\Model\BaseLookupTable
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
