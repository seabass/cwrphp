<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp;

//require(__DIR__ . '/../../vendor/autoload.php');

use Cwrphp\Traits\ConfigTrait;
use League\CLImate\CLImate;

//use Brick\DateTime\Instant;

class Root
{
	use ConfigTrait;

	public static $debug;

	public const APPLICATION_NAME = "CWRPHP";
	public const APPLICATION_VERSION = "0.1";

	public const DATE_FORMAT = "Ymd"; //YYYYMMDD.
	public const TIME_FORMAT = "His";

	//protected static $instance;
	protected static $_config_defaults = [
		'CWR_VERSION' => 2.2,
		'EDI_VERSION' => "01.10",
		'CWR_REVISION' => 1, // CWR 2.2 Rev2 spec, HDR edit 16: "the current value must be 1"

		'CreationDate' => null,
		'TransmissionDate' => null,

		'defaultContactName' => "",
		'defaultContactID' => "",
	];

	public function __construct()
	{
		//self::$instance = & $this;
		$this->initConfig();
	}

	public function init()
	{
		$phpdate = date_create();

		self::setConfig([
			'CreationDate' => $phpdate,
			'TransmissionDate' => $phpdate,
		]);
	}

	public function enableDebugger()
	{
		$this::$debug = true;
	}

	public function disableDebugger()
	{
		$this::$debug = false;
	}

	// Version Adapter
	public function getCwrVersionNamespace()
	{
		$CWR_VERSION = $this->getConfig('CWR_VERSION');
		return 'CWR' . str_replace('.', '', $CWR_VERSION);
	}


	// Todo: adapter/config, better handling/logging
	public function debug_printer(string $text)
	{
		if ($this::$debug == true) {
			$climate = new \League\CLImate\CLImate();
			$climate->inline($text);
		}
	}

	/*
		public static function &get_instance()
		{
			return self::$instance;
		}*/

}
