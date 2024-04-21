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

use Cwr\Root;
use Cwr\Model\Transmission;


class TransmissionApp extends Root
{


	public $Transmission;
	//protected $Application;
	//protected $File = new Cwr\File;

	public function __construct()
	{
		parent::__construct();
		$this->createTransmission();
	}

	public function createTransmission()
	{
		$this->Transmission = new Transmission($this);

		return $this->Transmission;
	}

	public function createRecord($type)
	{

		if(!$type)
		{
			throw new Exception('addRecord requires a type');
		}
		$type = strtoupper(trim((string) $type));
		$supported_records = [
			//'HDR',
			'NWR',
		];
		if(!in_array($type, $supported_records))
		{
			throw new Exception('unsupported type "' . $type . '" provided for addRecord');
		}

		return new Cwr\Record($type);

	}

}