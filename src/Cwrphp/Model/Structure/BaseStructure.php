<?php

declare(strict_types=1);

namespace Cwrphp\Model\Structure;

use \Cwrphp\Model;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;


class BaseStructure extends Model
{
	public function __construct()
	{
		parent::__construct();
		$this->ModelType = Model::MODEL_TYPE_STRUCTURE;
	}

}