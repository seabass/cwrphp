<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Record\DetailRecord;

use Cwrphp\Trait\CrdPrefixHeader;

abstract class BaseDetailRecord extends \Cwrphp\Model\CRD22\Record\BaseRecord
{
	use CrdPrefixHeader;

	/** The transaction header (SDN, MWN, SIN, ACK) this detail record belongs to. */
	protected $Header;

	public function __construct(
		string $RecordType,
		\Cwrphp\Model\CRD22\Structure\TransactionGroup $TransactionGroup,
		\Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord $Header,
	) {
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_DETAIL_RECORD;
		$this->TransactionGroup = $TransactionGroup;
		$this->Header = $Header;

		$this->addPrefixData();

		return $this;
	}

	/** The transaction header record this detail record belongs to. */
	public function getHeader()
	{
		return $this->Header;
	}
}
