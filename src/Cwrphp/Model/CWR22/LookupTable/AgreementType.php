<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class AgreementType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([

			"OS" => [
				"name" => "Original Specific",
				"description" => "Agreement between the songwriter and original publisher covering a list of specific work(s)",
			],

			"PS" => [
				"name" => "Subpublishing Specific",
				"description" => "Agreement between two publishers covering a list of specific work(s)",
			],

			"PG" => [
				"name" => "Subpublishing General",
				"description" => "Agreement between two publishers covering all works in a catalogue",
			],

			"OG" => [
				"name" => "Original General",
				"description" => "Agreement between the songwriter and original publisher covering all works in a catalogue",
			],

		]);
	}
}
