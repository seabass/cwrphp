<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

/**
 * OPT: Publisher Non-Controlled Collection (CWR 2.2 Rev2, 5.8). Follows an SPU or OPU.
 */
final class OPT extends \Cwrphp\Model\CWR22\Record\DetailRecord\SPT_or_OPT
{
	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU &$Publisher,
	) {
		parent::__construct('OPT', $TransactionGroup, $Publisher);
	}
}
