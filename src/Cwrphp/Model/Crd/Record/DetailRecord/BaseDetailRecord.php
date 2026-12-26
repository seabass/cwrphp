<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Record\DetailRecord;

use Cwrphp\Traits\CrdPrefixHeader;
use Cwrphp\Model\Crd\Structure\TransactionGroup;
use Cwrphp\Model\Crd\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord;

abstract class BaseDetailRecord extends \Cwrphp\Model\Crd\Record\BaseRecord
{
	use CrdPrefixHeader;

	/**
	 * The transaction header (SDN, MWN, SIN, ACK) this detail record belongs to.
	 */
	protected $Header;

	public function __construct(string $RecordType, TransactionGroup $TransactionGroup, BaseTransactionHeaderRecord $Header)
	{
		parent::__construct($RecordType);

		$this->HeaderType = self::HEADER_TYPE_DETAIL_RECORD;
		$this->TransactionGroup = $TransactionGroup;
		$this->Header = $Header;

		$this->addPrefixData();

		return $this;
	}

	/**
	 * The transaction header record this detail record belongs to.
	 */
	public function getHeader()
	{
		return $this->Header;
	}
}
