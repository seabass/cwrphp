<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

/**
 * Revocation Reason (CWR 2.2 Rev3, NWR/REV/ISW/EXC field 262). Source: CWR08-3615R2 (2026-06-17).
 */
class RevocationReason extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			// The work does not exist
			'NE' => 'Non-Existing Work',
			// A work that exists but is not classified as a musical work
			'NM' => 'Non-Musical Work',
			// A work that exists but for which the sender does not hold any recognised rights
			'NC' => 'Existing Work not claimed by Sender',
			// The work is an anomalous work
			'AN' => 'Anomalous Work',
		]);
	}
}
