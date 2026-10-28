<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Error Type (CRD 2.2 Rev0 appendix 10.5), used in UPA-11. "Vnn" (failed validation rule
 * number nn) is accepted by findValue() in addition to the fixed codes.
 */
class ErrorType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'INF' => 'Identifier not found. A unique identifier from an external database (for example IPI, TIS) does not find a matching entry.',
			'REQ' => 'Mandatory data is not present.',
			'SYN' => 'Syntax. The entity does not conform to its CRD data type (for example, non-numeric characters in a numeric field).',
			'UND' => 'Undeclared. The entity is a "national identifier" and was not previously declared in the SDN or MWN transaction.',
		]);
	}

	public function findValue($key = null)
	{
		if (is_string($key) && preg_match('/^V\d{2}$/', strtoupper(trim($key)))) {
			return 'The entity failed to conform to validation rule number ' . substr(trim($key), 1);
		}
		return parent::findValue($key);
	}
}
