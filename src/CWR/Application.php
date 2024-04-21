<?php

/**
 * This file is part of the CWRPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace CWR;

use CWR\Models\Transmission;


class Application
{
	public const CWR_VERSION = 22;

	public $Transmission;
	//protected $Application;
	//protected $File = new CWR\File;

	public function __construct()
	{
		$this->Transmission = new Models\Transmission\Transmission();
	}


	public function createRecord($type)
	{

		if(!$type) {
			throw new Exception('addRecord requires a type');
		}
		$type = strtoupper(trim((string) $type));
		$supported_records = [
			//'HDR',
			'NWR',
		];
		if(!in_array($type, $supported_records)) {
			throw new Exception('unsupported type "' . $type . '" provided for addRecord');
		}

		return new CWR\Record($type);

	}

}