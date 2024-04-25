<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class PublisherIPIBaseNumber extends BaseLookupTable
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