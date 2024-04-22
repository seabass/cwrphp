<?php

declare(strict_types=1);

namespace Cwr\Model\Entity;

use Cwr\Model;
use Cwr\Model\Entity;
use Cwr\Data\DataElement;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class ReceivingEntity extends BaseEntity
{
	public function __construct()
	{
		parent::__construct();
	}
}