<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwr;

class Root
{

	public const CWR_VERSION = 22;
	public const EDI_VERSION = "01.10";


	protected static $_config_defaults = [
	    'CWR_VERSION' => 22,
	    'EDI_VERSION' => "01.10",
	    'defaultContactName' => "",
	    'defaultContactID' => "",
	];
	protected $config;

	private static $instance;

	public function __construct()
	{
		self::$instance =& $this;

		$this->config = static::$_config_defaults;
	}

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

	public static function &get_instance()
	{
		return self::$instance;
	}

}
