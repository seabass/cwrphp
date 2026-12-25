<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Entity;

use Cwrphp\Model;
use Cwrphp\Model\CWR21\Entity;
use Cwrphp\Data\DataElement;
use Cwrphp\Traits\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

class ReceivingEntity extends BaseEntity
{
	public function __construct()
	{
		parent::__construct();
	}
}
