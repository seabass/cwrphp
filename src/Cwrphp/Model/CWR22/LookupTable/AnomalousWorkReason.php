<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

/**
 * Anomalous Work Reason (CWR 2.2 Rev3, NWR/REV/ISW/EXC field 266). Source: CWR08-3615R2 (2026-06-17).
 */
class AnomalousWorkReason extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			// The work was registered with inaccurate interested parties
			'IPS' => 'Inaccurate IPs',
			// The work is an unauthorised cover version, adaptation or arrangement of another work
			'UNA' => 'Unauthorised Version',
		]);
	}
}
