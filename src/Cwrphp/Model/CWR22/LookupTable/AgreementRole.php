<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class AgreementRole extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			"AS" => [
				"name" => "Assignor",
				"The entitled party who is assigning the rights to a musical work within an agreement.",
			],

			"AC" => [
				"name" => "Acquirer",
				"The entitled party who is acquiring the rights to a musical work within an agreement.",
			],

		]);
	}
}
