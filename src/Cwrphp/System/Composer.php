<?php

declare(strict_types=1);

namespace Cwrphp\System;
use \Cwrphp\Trait\ConfigTrait;
use \Cwrphp\System\Textadapter;

class Composer extends \Cwrphp\Root
{
	use ConfigTrait;

	protected static $_config_defaults = [
		'CWR_VERSION' => 2.2,
		'EDI_VERSION' => "01.10",

		'LINE_ENDING' => "\n", // \n\r ?

		'SUPPRESSED_WARNINGS' => [

		],
		'SUPPRESSED_ERRORS' => [
			
		],
	];

	private $Transmission;


	public function __construct()
	{
		parent::__construct();

		$this->config = static::$_config_defaults;
	}

	public function init(array $config = [])
	{
		if($config) {
			$this->setConfig($config);
		}

		// Other bootstrapper
	}


	public function loadTransmission(\Cwrphp\Model\Structure\Transmission $Transmission)
	{
		$this->Transmission = $Transmission;
	}


	public function toString()
	{
		if(!$this->Transmission instanceof \Cwrphp\Model\Structure\Transmission) {
			throw new Exception("Invalid Transmission loaded");
		}

		$Textadapter = new Textadapter;
		$Textadapter->collectDataFomTransmission($this->Transmission);
		
		print_r($Textadapter->getLines());
		exit;
		
		return join(
			$this->getConfig('LINE_ENDING'),
			$Textadapter->getLines(),
		);

	}


}