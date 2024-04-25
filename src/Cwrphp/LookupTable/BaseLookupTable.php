<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use \Cwrphp\Root;

abstract class BaseLookupTable extends Root
{
	private $_data;

	public function __construct()
	{
		parent::__construct();
		$this->_data = [];
	}

	protected function setData($data)
	{
		$this->_data = $data;
	}

	protected function getData()
	{
		return $this->_data;
	}

	public function findValue($key = null)
	{
		if(!$key) return false;

		// keyed array
		if(array_key_exists($key, $this->_data)) {
			return $this->_data[$key];
		}

		// flat array
		if(in_array($key, $this->_data)) {
			return $key;
		}
		return false;
	}
}