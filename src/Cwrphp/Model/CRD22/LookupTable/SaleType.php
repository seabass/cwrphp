<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Sale Type (CRD 2.2 Rev0 appendix 10.9), WER-15. Codes keep their leading zero (alpha field).
 */
class SaleType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'01' => 'Normal sale',
			'02' => 'Liquidation sell-off',
			'03' => 'Club sale',
			'04' => 'Free goods',
			'05' => 'TV advertised product',
			'06' => 'Exports',
			'07' => 'Budget',
			'08' => 'Budget liquidation sell-off',
			'09' => 'Special product',
			'10' => 'Return (negative "sale")',
			'11' => 'Cover mount',
			'12' => 'Mail order',
			'13' => 'Promotion',
			'14' => 'Premium',
		]);
	}
}
