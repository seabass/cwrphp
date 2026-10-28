<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

use Cwrphp\Model\CRD22\Record\BaseRecord;

/**
 * Record type => header type (control, transaction header, detail) for the CRD 2.2 parser.
 */
class HeaderType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$control = BaseRecord::HEADER_TYPE_CONTROL_RECORD;
		$header = BaseRecord::HEADER_TYPE_TRANSACTION_HEADER_RECORD;
		$detail = BaseRecord::HEADER_TYPE_DETAIL_RECORD;

		$this->setData([
			'HDR' => $control,
			'GRH' => $control,
			'GRT' => $control,
			'TRL' => $control,

			'SDN' => $header,
			'MWN' => $header,
			'AHP' => $header,
			'SIN' => $header,
			'RGT' => $header,
			'ACK' => $header,

			'CCR' => $detail,
			'TDI' => $detail,
			'ESI' => $detail,
			'IPI' => $detail,
			'API' => $detail,
			'RPI' => $detail,
			'OIP' => $detail,
			'MDS' => $detail,
			'MDR' => $detail,
			'MDT' => $detail,
			'MIP' => $detail,
			'ICC' => $detail,
			'ADJ' => $detail,
			'FEO' => $detail,
			'WEP' => $detail,
			'WEA' => $detail,
			'WER' => $detail,
			'WBI' => $detail,
			'WUI' => $detail,
			'SID' => $detail,
			'SPW' => $detail,
			'UPA' => $detail,
		]);
	}
}
