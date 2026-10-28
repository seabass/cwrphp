<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Returned Royalty Reason / Fees in Error reason codes (CRD 2.2 Rev0 appendix 10.8), FEO-6.
 */
class ReturnedRoyaltyReason extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'1' => 'Rights expired - Royalties sent for an IP whose contract has expired or who has lost rights in the work',
			'2' => 'Incorrect IP - Royalties sent for an incorrect IP with a similar name',
			'3' => 'Incorrect Title - Royalties sent for a work with a similar title',
			'4' => 'Incorrect Share - The share reported exceeds the actual share of the IP',
			'5' => 'Non Member - Royalties sent for an IP who is a non-member',
			'6' => 'Incorrect Society - Royalties sent for the correct IP but incorrect society. Used when an IP transfers societies',
			'7' => 'Work not licensed by the Receiving society in the territory of the Original society',
		]);
	}
}
