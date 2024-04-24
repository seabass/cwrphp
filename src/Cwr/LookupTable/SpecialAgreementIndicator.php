<?php

declare(strict_types=1);

namespace Cwr\LookupTable;

use Cwr\Root;
use Cwr\LookupTable;

class SpecialAgreementIndicator extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'B',
			'L',
			'N',
			'R',
			'U',
			'Y',
		]);
	}
}