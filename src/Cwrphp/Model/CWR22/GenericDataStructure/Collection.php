<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Model\CWR22\GenericDataStructure;

use Cwrphp\Root;

class Collection extends \ArrayObject
{
	public function first()
	{
		return $this->offsetExists(0) ? $this->offsetGet(0) : null;
	}

	public function last()
	{
		$last = $this->count() - 1;

		return $this->offsetExists($last) ? $this->offsetGet($last) : null;
	}
}
