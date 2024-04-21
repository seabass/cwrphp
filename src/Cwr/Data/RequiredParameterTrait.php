<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwr\Data;

use Cwr;

trait RequiredParameterTrait
{
	/**
	 * M	Mandatory
	 * C	Conditional
	 * O	Optional
	 */


	public $Required;
	public function setRequired(string $value = '')
	{
		// TODO: catch bad data

		switch (strtoupper((string) $value)) {
			case true:
			case 1:
			case 'M':
				$this->Required = "M";
				break;

			case 'C':
				$this->Required = "C";
				break;
			
			// false, 0, defaults
			default:
				$this->Required = 'O';
				break;
		}
	}

	public function getRequired()
	{
		return $this->Required;
	}
}
