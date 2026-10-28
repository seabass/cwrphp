<?php

declare(strict_types=1);

namespace Cwrphp\Model;

/**
 * Ordered list of models (groups, transactions, detail records) shared by every format.
 */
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
