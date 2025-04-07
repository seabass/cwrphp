<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;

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
	public function getDataKeys()
	{
		return array_is_list($this->_data) ? $this->_data : array_keys($this->_data);
	}

	public function findValue($key = null)
	{
		if (!$key) {
			return false;
		}

		// keyed array
		if (array_key_exists($key, $this->_data)) {
			return $this->_data[$key];
		}

		// flat array
		if (in_array($key, $this->_data)) {
			return $key;
		}
		return false;
	}
}

// This should move to a version helper
if (!function_exists('array_is_list')) {
	function array_is_list(array $arr)
	{
		if ($arr === []) {
			return true;
		}
		return array_keys($arr) === range(0, count($arr) - 1);
	}
}
