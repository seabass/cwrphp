<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use \Cwrphp\Root;
use \Cwrphp\LookupTable;

class TextMusicRelationship extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'MUS',
			'MTX',
			'TXT',
		]);
	}
}