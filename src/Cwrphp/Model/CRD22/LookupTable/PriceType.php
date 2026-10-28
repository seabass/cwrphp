<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Price Type (CRD 2.2 Rev0 appendix 10.7), WER-14 base price type.
 */
class PriceType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'A' => 'ARP = Actual Realised Price (actual sale price)',
			'B' => 'BTP = BTP Turnover',
			'P' => 'PPD = Published Price to Dealer',
			'R' => 'RRP = Recommended Retail Price (RSP = Recommended Selling Price)',
		]);
	}
}
