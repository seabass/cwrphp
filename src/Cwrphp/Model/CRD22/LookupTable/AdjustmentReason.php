<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Adjustment Reason (CRD 2.2 Rev0 appendix 10.1, taken from CTR11-0787). Keyed by the
 * numeric code without leading zero (ADJ-16 is a 2-digit numeric field).
 */
class AdjustmentReason extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'1' => 'Previously unpaid usage',
			'2' => 'Incorrect/revised documentation',
			'3' => 'Resolved dispute/conflict',
			'4' => 'Revised calculation of royalty rate/point value',
			'5' => 'Misidentified work',
			'6' => 'Incorrect reporting by a record company or other licensee',
		]);
	}
}
