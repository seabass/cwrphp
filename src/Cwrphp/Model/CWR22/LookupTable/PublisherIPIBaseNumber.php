<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class PublisherIPIBaseNumber extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();
	}

	// Dummy lookup
	public function findValue($key = null)
	{
		return true;
	}
}
