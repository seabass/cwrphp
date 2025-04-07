<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class CompositeType extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'COS',
			'MED',
			'POT',
			'UCO',
		]);
	}
}
