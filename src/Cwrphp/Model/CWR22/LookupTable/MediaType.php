<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class MediaType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'CD',
			'CD2',
			'CDM',
			'CDS',
			'CE',
			'CE2',
			'CEP',
			'CES',
			'CXM',
			'CXS',
			'DC',
			'DC2',
			'DL',
			'DM',
			'DMC',
			'DS',
			'DV1',
			'DV2',
			'DV3',
			'DV4',
			'DW',
			'EMC',
			'EP',
			'EPM',
			'LP',
			'LP2',
			'LP3',
			'LP4',
			'MC',
			'MC2',
			'MC3',
			'MC4',
			'MCP',
			'MD',
			'MD2',
			'MDP',
			'MDR',
			'MDS',
			'MLP',
			'MMC',
			'RCD',
			'RCE',
			'RDS',
			'RMC',
			'RMS',
			'S',
			'SA',
			'SA2',
			'SCD',
			'SM2',
			'SMC',
		]);
	}
}
