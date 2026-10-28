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

use Cwrphp\Data\FormatData;
use Cwrphp\Exception\InvalidArgumentException;

trait FormatParameterTrait
{
	public $Format;
	public function setFormat(mixed $value = '')
	{
		$value = strtoupper((string) $value);

		if (in_array($value, [
			FormatData::FORMAT_TYPE_ALPHANUMERIC,
			FormatData::FORMAT_TYPE_BOOLEAN,
			FormatData::FORMAT_TYPE_FLAG,
			FormatData::FORMAT_TYPE_DATE,
			FormatData::FORMAT_TYPE_NUMERIC,
			FormatData::FORMAT_TYPE_TIME,
			FormatData::FORMAT_TYPE_LOOKUP,
		])) {
			$this->Format = $value;

		} else {
			throw new InvalidArgumentException("Invalid field format [{$value}]; expected one of A, B, F, D, N, T, L");
		}
	}

	public function getFormat()
	{
		return $this->Format;
	}
}
