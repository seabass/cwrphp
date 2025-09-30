<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class WriterDesignationCode extends \Cwrphp\Model\BaseLookupTable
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
