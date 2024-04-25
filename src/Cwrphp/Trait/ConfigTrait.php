<?php

/**
 * This file is part of the Cwrphp package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Trait;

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
		return $this->config;
	}

	public function getConfig($key)
	{
		if (!isset($this->config[$key])) {
			throw new Exception("Invalid configuration key [{$key}]");
		}

		return $this->config[$key];
	}
}
