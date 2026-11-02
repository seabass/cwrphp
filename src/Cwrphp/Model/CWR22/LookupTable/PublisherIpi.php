<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class PublisherIpi extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();
	}

	// Dummy lookup: there is no IPI data to check against, but 0 is never an IPI Name #
	public function findValue($key = null)
	{
		return $key !== 0;
	}
}
