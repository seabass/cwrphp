<?php

declare(strict_types=1);

namespace Cwrphp\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class HeaderType extends BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'HDR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,
			'GRH' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,
			'GRT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,
			'TRL' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_CONTROL_RECORD,

			'AGR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			'NWR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD,
			
			'REV' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ISW' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'EXC' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ACK' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'TER' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'IPA' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NPA' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SPU' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OPU' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NPN' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SPT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OPT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SWR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OWR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NWN' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'SWT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'OWT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'PWR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ALT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NAT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'EWT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'VER' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'PER' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NPR' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'REC' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ORN' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'INS' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'IND' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'COM' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'MSG' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NET' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NCT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NVT' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'NOW' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'ARI' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
			'XRF' => \Cwrphp\Model\Record\BaseRecord::HEADER_TYPE_DETAIL_RECORD,
		]);
	}
}
