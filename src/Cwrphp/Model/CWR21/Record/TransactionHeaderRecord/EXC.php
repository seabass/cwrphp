<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Record\TransactionHeaderRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR21\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Traits\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class EXC extends \Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC
{
	use PrefixHeader;

	public function __construct(\Cwrphp\Model\CWR21\Structure\TransactionGroup &$TransactionGroup)
	{
		parent::__construct('EXC', $TransactionGroup);
	}

}
