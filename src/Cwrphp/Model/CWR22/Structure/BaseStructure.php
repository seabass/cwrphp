<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Structure;

use \Cwrphp\Model;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Trait\PrefixHeader;
use \Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use \Respect\Validation\Exceptions\NestedValidationException;

class BaseStructure extends \Cwrphp\Model\BaseStructure
{
	public function __construct()
	{
		parent::__construct(Model::MODEL_TYPE_STRUCTURE);
	}

}
