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

final class OWT extends \Cwrphp\Model\CWR22\Record\DetailRecord\SWT_or_OWT
{
	use PrefixHeader;
	private $TransactionGroup;
	private $OWR;

	public function __construct(
		\Cwrphp\Model\CWR22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CWR22\Record\DetailRecord\OWR $OWR,
	) {
		parent::__construct('OWT', $TransactionGroup, $OWR);
	}

}
