<?php

declare(strict_types=1);

namespace Cwrphp\Model;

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

	public function getData()
	{
		return $this->_data;
	}

	public function getDataKeys()
	{
		return array_is_list($this->_data) ? $this->_data : array_keys($this->_data);
	}

	/**
	 * Returns the table row (keyed tables) or the key itself (flat lists) when the key exists,
	 * false otherwise. Note that "0" is a valid key (e.g. society code 0 = public domain).
	 */
	public function findValue($key = null)
	{
		if ($key === null || $key === '' || $key === false) {
			return false;
		}
		if (is_int($key)) {
			$key = (string) $key;
		}
		if (!is_string($key)) {
			return false;
		}

		// keyed array
		if (array_key_exists($key, $this->_data)) {
			return $this->_data[$key];
		}

		// flat array
		if (in_array($key, $this->_data, true) || in_array(trim($key), $this->_data, true)) {
			return trim($key);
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
