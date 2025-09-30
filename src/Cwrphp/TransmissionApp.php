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
use Cwrphp\System\Textadapter;
use Cwrphp\System\FileInterface;

class TransmissionApp extends Root
{
	static private $ImplementedCwrVersions = [2.2];

	public $Transmission;
	
	public function __construct(?float $CwrVersion = null)
	{
		parent::__construct();

		if($CwrVersion)
		{
			if(in_array($CwrVersion, self::$ImplementedCwrVersions))
			{
				$this->setConfig(['CWR_VERSION' => $CwrVersion]);
			} else {
				die('CWR Version ' . $CwrVersion . ' not implemented.');
			}
		}

		$fqcn = 'Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\Structure\\Transmission';

		if(class_exists($fqcn))
		{
			$this->Transmission = new $fqcn($this);
		} else {
			die('ERROR: Class ' . $fqcn . ' not found.');
		}

	}

}
