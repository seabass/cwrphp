<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\TransactionHeaderRecord;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record;
use Cwrphp\Data\DataElement;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\IswcFormatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;

final class ISW extends \Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC
{
	use PrefixHeader;
	private $TransactionGroup;

	public function __construct(\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup)
	{
		parent::__construct('ISW', $TransactionGroup);
	}

}
