<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Record\DetailRecord;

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

final class SPU extends \Cwrphp\Model\CWR22\Record\DetailRecord\SPU_or_OPU
{
	use PrefixHeader;
	private $TransactionGroup;
	private $NWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup &$TransactionGroup,
		\Cwrphp\Model\CWR22\Record\TransactionHeaderRecord\NWR_REV_ISW_EXC &$NWR,
	) {
		parent::__construct('SPU', $TransactionGroup, $NWR);
	}

}
