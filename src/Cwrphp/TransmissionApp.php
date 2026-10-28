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
use Cwrphp\Exception\ConfigurationException;

class TransmissionApp extends Root
{
	private static $ImplementedCwrVersions = [2.1, 2.2];

	public $Transmission;

	public static function getImplementedCwrVersions(): array
	{
		return self::$ImplementedCwrVersions;
	}

	public static function isCwrVersionImplemented(?float $CwrVersion): bool
	{
		return $CwrVersion !== null && in_array($CwrVersion, self::$ImplementedCwrVersions);
	}

	public static function getLatestImplementedCwrVersion(): float
	{
		return (float) max(self::$ImplementedCwrVersions);
	}

	public function __construct(?float $CwrVersion = null)
	{
		parent::__construct();

		if ($CwrVersion) {
			if (in_array($CwrVersion, self::$ImplementedCwrVersions)) {
				$this->setConfig(['CWR_VERSION' => $CwrVersion]);
			} else {
				throw new ConfigurationException('CWR version ' . $CwrVersion . ' is not implemented; available: ' . implode(', ', self::$ImplementedCwrVersions));
			}
		}

		$fqcn = 'Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\Structure\\Transmission';

		if (class_exists($fqcn)) {
			$this->Transmission = new $fqcn($this);
		} else {
			throw new ConfigurationException('Transmission class ' . $fqcn . ' not found');
		}

	}

}
