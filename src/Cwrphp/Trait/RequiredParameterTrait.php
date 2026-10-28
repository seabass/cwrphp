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

use Cwrphp\Data\RequiredData;
use Cwrphp\Exception\InvalidArgumentException;

trait RequiredParameterTrait
{
	/**
	 * M	Mandatory
	 * C	Conditional
	 * O	Optional
	 */


	public $Required;
	public function setRequired(mixed $value = '')
	{
		// Catch bools
		if (is_bool($value) && $value === true) {
			$this->Required = RequiredData::REQUIRED_TYPE_MANDATORY;
			return;
		} elseif (is_bool($value) && $value === false) {
			$this->Required = RequiredData::REQUIRED_TYPE_OPTIONAL;
			return;
		} else {

			switch ($value) {
				case RequiredData::REQUIRED_TYPE_MANDATORY:
					$this->Required = RequiredData::REQUIRED_TYPE_MANDATORY;
					break;

				case RequiredData::REQUIRED_TYPE_CONDITIONAL:
					$this->Required = RequiredData::REQUIRED_TYPE_CONDITIONAL;
					break;

				case RequiredData::REQUIRED_TYPE_OPTIONAL:
					$this->Required = RequiredData::REQUIRED_TYPE_OPTIONAL;
					break;

				default:
					throw new InvalidArgumentException("Invalid Required code [{$value}]; expected M, C or O");
			}
		}
	}

	public function getRequired()
	{
		return $this->Required;
	}
}
