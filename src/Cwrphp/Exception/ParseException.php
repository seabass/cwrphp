<?php

declare(strict_types=1);

namespace Cwrphp\Exception;

/**
 * Thrown while parsing a CWR file when a line cannot be placed into the structure.
 */
class ParseException extends \Cwrphp\Exception
{
	private int $lineNumber = 0;

	public function setLineNumber(int $lineNumber): self
	{
		$this->lineNumber = $lineNumber;
		return $this;
	}

	public function getLineNumber(): int
	{
		return $this->lineNumber;
	}
}
