<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Basis of Rate Calculation (CRD 2.2 Rev0 appendix 10.3).
 */
class BasisOfRateCalculation extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'B' => 'Blocks of seconds',
			'S' => 'Per song (performance)',
			'W' => 'Work value',
			'U' => 'Unknown or not applicable',
		]);
	}
}
