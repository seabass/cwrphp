<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

/**
 * AI Indicator (CWR 2.2 Rev3, NWR/REV/ISW/EXC field 269). Source: CWR08-3615R2 (2026-06-17).
 */
class AIIndicator extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			// The music only has been generated using AI
			'M' => 'Music',
			// The text only has been generated using AI
			'T' => 'Text',
			// Both music and text have been generated using AI
			'A' => 'All',
		]);
	}
}
