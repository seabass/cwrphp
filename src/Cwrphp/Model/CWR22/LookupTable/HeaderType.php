<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class HeaderType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'HDR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,
			'GRH' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,
			'GRT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,
			'TRL' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,

			'AGR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			'NWR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,

			'REV' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			'ISW' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			'EXC' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			'ACK' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			'TER' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'IPA' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NPA' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SPU' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OPU' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NPN' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SPT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OPT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SWR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OWR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NWN' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SWT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OWT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'PWR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ALT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NAT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'EWT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'VER' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'PER' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NPR' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'REC' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ORN' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'INS' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'IND' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'COM' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'MSG' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NET' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NCT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NVT' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NOW' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ARI' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'XRF' => \Cwrphp\Model\CWR22\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
		]);
	}
}
