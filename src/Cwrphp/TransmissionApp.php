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
use Cwrphp\Model\Structure\Transmission;
use Cwrphp\System\Textadapter;
use Cwrphp\System\FileInterface;

class TransmissionApp extends Root
{
	public $Transmission;
	//protected $Application;
	//protected $File = new Cwrphp\File;

	public function __construct()
	{
		parent::__construct();

		$fqcn = 'Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\Structure\\Transmission';
		$this->Transmission = new $fqcn($this);
	}

}
