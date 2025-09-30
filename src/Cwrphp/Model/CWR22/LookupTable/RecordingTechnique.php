<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class RecordingTechnique extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			"A" => "Analogue",
			"D" => "Digital",
			"U" => "Unknown",
		]);
	}
}
