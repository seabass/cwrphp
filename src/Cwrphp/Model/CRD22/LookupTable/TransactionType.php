<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * CRD 2.2 Rev0 transaction types (GRH Transaction Type), in the order groups must appear:
 * metadata (SDN) before works (MWN) before exploitation-independent payments (AHP),
 * society-specific information (SIN) and totals (RGT). ACK files contain only ACK groups.
 */
class TransactionType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'SDN' => 'Society Distribution Notification',
			'MWN' => 'Musical Work Notification',
			'AHP' => 'Ad Hoc Payment',
			'SIN' => 'Society-specific Information Notification',
			'RGT' => 'Royalty Grand Totals',
			'ACK' => 'CRD Acknowledgement',
		]);
	}
}
