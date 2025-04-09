<?php

declare(strict_types=1);

namespace Cwrphp;

use Cwrphp\Root;

//use Cwrphp\LookupTable;

class LookupProcessor extends Root
{
	private $LookupTable;

	public function __construct($table)
	{
		parent::__construct();

		try {
			$fqcn = 'Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\LookupTable\\' . $table;
			$this->LookupTable = new $fqcn($this);
		} catch (Exception $e) {
			throw new Exception("Bad Lookup table for table [{$table}]");
		}
		return $this;
	}

	public function findValue($LookupKey)
	{
		return $this->LookupTable->findValue($LookupKey);
	}

	public function customSearch($method_name, $query)
	{
		if (method_exists($this->LookupTable, $method_name)) {
			return call_user_func([$this->LookupTable, $method_name], $query);
		} else {
			throw new Exception("Bad customSearch called on LookupProcessor, method [{$method_name}]");
		}
	}

	public function getDataKeys()
	{
		return $this->LookupTable->getDataKeys();
	}

}
