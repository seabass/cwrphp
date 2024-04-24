<?php

declare(strict_types=1);

namespace Cwr;

use Cwr\Root;
use Cwr\LookupTable;

class LookupProcessor extends Root
{
	private $LookupTable;

	public function __construct($table)
	{
		parent::__construct();

		try {
			$fqcn = '\Cwr\LookupTable\\' . $table;
			$this->LookupTable = new $fqcn($this);
		} catch (Exception $e) {
			throw new Exception("Bad Lookup table for table [{$table}]");
		}
	}

	public function findValue($LookupKey)
	{
		return $this->LookupTable->findValue($LookupKey);
	}
}