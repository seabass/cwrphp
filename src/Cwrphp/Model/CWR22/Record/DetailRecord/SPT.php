<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

/**
 * SPT: Publisher Territory of Control (CWR 2.2 Rev2, 5.7). Follows an SPU.
 */
final class SPT extends \Cwrphp\Model\CWR22\Record\DetailRecord\SPT_or_OPT
{
	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU &$Publisher,
	) {
		parent::__construct('SPT', $TransactionGroup, $Publisher);
	}
}
