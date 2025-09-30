<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class IntendedPurpose extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			"COM" => [
				"name" => "Commercial, Jingle, Trailer",
				"description" => "A short piece of music created for an advertisement, to introduce a programme, or to act as punctuation. ",
			],

			"FIL" => [
				"name" => "Film",
				"description" => "A work originally composed for use in a film production.",
			],

			"GEN" => [
				"name" => "General Usage",
				"description" => "A work originally composed for general usage",
			],

			"LIB" => [
				"name" => "Library Work",
				"description" => "A work recorded for use primarily in audio-visual productions or broadcasts.  ",
			],

			"MUL" => [
				"name" => "Multimedia",
				"description" => "A work originally composed for use within a multimedia production not intended for broadcast. Examples: CDI, CD-ROM.",
			],

			"RAD" => [
				"name" => "Radio",
				"description" => "A work specifically created for use in a radio production.  ",
			],

			"TEL" => [
				"name" => "Television",
				"description" => "A work specifically created for use in a television production.  ",
			],

			"THR" => [
				"name" => "Theatre",
				"description" => "A work specifically created for use in a theatrical production.  ",
			],

			"VID" => [
				"name" => "Video",
				"description" => "A work specifically created for use in a video production.  ",
			],


		]);
	}
}
