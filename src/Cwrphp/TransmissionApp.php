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

use Cwrphp\Root;
use Cwrphp\Model\Transmission;
use Cwrphp\System\Textadapter;


class TransmissionApp extends Root
{


	public $Transmission;
	//protected $Application;
	//protected $File = new Cwrphp\File;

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

}