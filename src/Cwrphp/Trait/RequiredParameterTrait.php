<?php

/**
 * This file is part of the Cwrphp package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Trait;

use \Cwrphp\Data\FormatData;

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
			case FormatData::REQUIRED_TYPE_MANDATORY:
				$this->Required = FormatData::REQUIRED_TYPE_MANDATORY;
				break;

			case FormatData::REQUIRED_TYPE_CONDITIONAL:
				$this->Required = FormatData::REQUIRED_TYPE_CONDITIONAL;
				break;
			
			// false, 0, defaults
			default:
				$this->Required = FormatData::REQUIRED_TYPE_OPTIONAL;
				break;
		}
	}

	public function getRequired()
	{
		return $this->Required;
	}
}
