<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class TransactionType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		/**
		 * Valid Transaction Types:
		 *
		 * ACK: Acknowledgment of Transaction
		 * AGR: Agreement supporting Work Registration
		 * EXC: Existing work which is in conflict with a work registration
		 * ISW: Notification of ISWC assigned to a work
		 * NWR: New Works Registration
		 * REV: Revised Registration
		 */

		$this->setData([
			'ACK',
			'AGR',
			'EXC',
			'ISW',
			'NWR',
			'REV',

			//'COP',
		]);
	}
}
