<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class SubjectCode extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'DL' => [
				"name" => "Direct Licensing",
				"description" => "Instructions for Direct Licensing",
			],

			'SC' => [
				"name" => "Share Change",
				"description" => "Writer added/deleted, share increase or decreased",
			],

			'DW' => [
				"name" => "Different Work",
				"description" => "This is not the same work as XXX",
			],

			'IQ' => [
				"name" => "Inquiry List",
				"description" => "Work contained in Inquiry List of society ",
			],

			'RQ' => [
				"name" => "Requested Work",
				"description" => "Work for which a notification was requested by society",
			],

			// CWR08-3615R2 (2026-06-17)
			'GW' => [
				"name" => "GEMA",
				"description" => "Structured note for shares agreed by authors for performing rights",
			],

			'EW' => [
				"name" => "SACEM",
				"description" => "The Sacem submitter is controlling the entire work",
			],

		]);
	}
}
