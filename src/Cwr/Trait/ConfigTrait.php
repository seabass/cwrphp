<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwr\Trait;

use Cwr;

trait ConfigTrait
{
	// Goes into the model
	//protected static $_config_defaults = [];


	protected $config;


	public function setConfig($config)
	{
		$this->config = array_replace_recursive(
			self::$_config_defaults,
			$config
		);
		//var_dump($this->config);
		return $this->config;
	}

	public function getConfig($key)
	{
		//var_dump($this->config);exit;
		if (!isset($this->config[$key])) {
			throw new Exception("Invalid configuration key [{$key}]");
		}

		return $this->config[$key];
	}
}
