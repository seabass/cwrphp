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

use \Cwrphp\Trait\ConfigTrait;

//use Brick\DateTime\Instant;

class Root
{
	use ConfigTrait;

	public const APPLICATION_NAME = "CWRPHP";
	public const APPLICATION_VERSION = "0.1";

	public const DATE_FORMAT = "Ymd"; //YYYYMMDD.
	public const TIME_FORMAT = "His"; //HHMMSS, 24-hour time

	protected static $_config_defaults = [
		'CWR_VERSION' => 2.2,
		'EDI_VERSION' => "01.10",

		'CreationDate' => null,
		'TransmissionDate' => null,

		'defaultContactName' => "",
		'defaultContactID' => "",
	];

	private static $instance;

	public function __construct()
	{
		self::$instance =& $this;

		$this->config = static::$_config_defaults;

		//$now = Instant::now();
		$phpdate = date_create();

		
		$this->setConfig(['TransmissionDate' => $phpdate]);
		$this->setConfig(['CreationDate' => $phpdate]);

	}

	public static function &get_instance()
	{
		return self::$instance;
	}

}
