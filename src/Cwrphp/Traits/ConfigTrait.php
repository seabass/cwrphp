<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Traits;

use Cwrphp\Exception\ConfigurationException;

trait ConfigTrait
{
	// Goes into the model
	//protected static $_config_defaults = [];

	protected static $config = [];

	public function setConfig($config)
	{
		//self::$config = array_replace_recursive(
		self::$config = array_replace(
			self::$config,
			$config,
		);
		return self::$config;
	}

	public function initConfig()
	{
		if (!self::$config) {
			self::$config = array_replace_recursive(
				self::$config,
				self::$_config_defaults,
			);
			return self::$config;
		}
	}

	public function getConfig($key)
	{
		if (!array_key_exists($key, $this::$config)) {
			throw new ConfigurationException("Invalid configuration key [{$key}]");
		}

		return $this::$config[$key];
	}
}
