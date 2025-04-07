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

use Cwrphp\Trait\ConfigTrait;

//use Brick\DateTime\Instant;

class Root
{
	use ConfigTrait;

	public const APPLICATION_NAME = "CWRPHP";
	public const APPLICATION_VERSION = "0.1";

	public const DATE_FORMAT = "Ymd"; //YYYYMMDD.
	public const TIME_FORMAT = "His"; //HHMMSS, 24-hour time

	private const SUPPORTED_CWR_VERSIONS = [2.1, 2.2];

	//private static $instance;
	private static $_config_defaults = [
		'CWR_VERSION' => 2.2,
		'EDI_VERSION' => "01.10",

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


	// Version Adapter
	public function getCwrVersionNamespace()
	{
		$CWR_VERSION = $this->getConfig('CWR_VERSION');
		return 'CWR' . str_replace('.', '', $CWR_VERSION);
	}

/*
	public static function &get_instance()
	{
		return self::$instance;
	}*/

}
