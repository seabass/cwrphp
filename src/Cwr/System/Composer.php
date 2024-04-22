<?php

declare(strict_types=1);

namespace Cwr\System;
use \Cwr\Trait\ConfigTrait;
use \Cwr\System\Textadapter;

class Composer extends \Cwr\Root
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


	public function loadTransmission(\Cwr\Model\Transmission $Transmission)
	{
		$this->Transmission = $Transmission;
	}


	public function toString()
	{
		//var_dump(!$this->Transmission instanceof \Cwr\Model\Transmission);exit;
		if(!$this->Transmission instanceof \Cwr\Model\Transmission) {
			throw new Exception("Invalid Transmission loaded");
		}

		$Textadapter = new Textadapter;
		$Textadapter->collectDataFomTransmission($this->Transmission);
		

		//var_dump($Textadapter->getLines());
		

		return join(
			$this->getConfig('LINE_ENDING'),
			$Textadapter->getLines(),
		);

	}


}