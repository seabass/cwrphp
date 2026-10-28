<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Aggregation Period (CRD 2.2 Rev0 appendix 10.2).
 */
class AggregationPeriod extends \Cwrphp\Model\BaseLookupTable
{
	public const INSTANCE = 'I';

	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'I' => 'Instance - entry in a detailed list of values that has not been aggregated',
			'D' => 'Day - a 24-hour period',
			'W' => 'Week - a 7-day period commencing on the exploitation date',
			'M' => 'Month - a calendar month commencing on the exploitation date',
			'Q' => 'Quarter - a three-month period commencing on the exploitation date',
			'H' => 'Half-year - a six-month period commencing on the exploitation date',
			'Y' => 'Year - a calendar year commencing on the exploitation date',
		]);
	}
}
