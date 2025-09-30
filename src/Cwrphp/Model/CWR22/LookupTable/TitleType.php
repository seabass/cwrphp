<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class TitleType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			"AT" => [
				"name" => "Alternative Title",
				"description" => "An alternative to an original title.",
			],

			"TE" => [
				"name" => "First Line of Text",
				"description" => "The beginning of a text.",
			],

			"FT" => [
				"name" => "Formal Title",
				"description" => "A standardised title in which the elements are arranged in a pre-determined order. Normally created for classical works.",
			],

			"IT" => [
				"name" => "Incorrect Title",
				"description" => "A spurious or unacceptable title sometimes mistakenly used for identification.",
			],

			"OT" => [
				"name" => "Original Title",
				"description" => "A title given to the work by its creator(s) shown in its original language.",
			],

			"TT" => [
				"name" => "Original Title Translated",
				"description" => "An original title translated into a different language.",
			],

			"PT" => [
				"name" => "Part Title",
				"description" => "A section of a work which is not recognized as an excerpt in its own right and does not have its own ISWC.",
			],

			"RT" => [
				"name" => "Restricted Title",
				"description" => "A title from which all initial articles and punctuation have been removed.",
			],

			"ET" => [
				"name" => "Extra Search Title",
				"description" => "An alternate title created to aid database searching (e.g. where special characters, puns, or slang have been replaced by standardized elements).",
			],

			"OL" => [
				"name" => "Original Title with National Characters",
				"description" => "The Original title of the Work in it’s original language, using ‘accented’ National characters",
			],

			"AL" => [
				"name" => "Alternative Title with National Characters",
				"description" => "An alternatice work title in it’s original language, using ‘accented ‘ National characters.",
			],


		]);
	}
}
