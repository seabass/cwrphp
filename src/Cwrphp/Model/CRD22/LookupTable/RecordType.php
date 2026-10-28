<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * CRD 2.2 Rev0 record types and their names.
 */
class RecordType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'HDR' => 'Transmission Header',
			'GRH' => 'Group Header',
			'GRT' => 'Group Trailer',
			'TRL' => 'Transmission Trailer',

			'SDN' => 'Society Distribution Notification',
			'CCR' => 'Currency Conversion Rate',
			'TDI' => 'Territory-Specific Distribution Information',
			'ESI' => 'Exploitation Source Information',
			'IPI' => 'Interested Party Information',
			'API' => 'Audio-Visual Program Information',
			'RPI' => 'Recorded Product Information',

			'MWN' => 'Musical Work Notification',
			'OIP' => 'Other Interested Party',
			'MDS' => 'Musical Work Distribution Status',
			'MDR' => 'Musical Work Distribution Status Right',
			'MDT' => 'Musical Work Distribution Status Territory',
			'MIP' => 'Musical Work Interested Party',
			'ICC' => 'Interested Party Categorized Contingency Payments',
			'ADJ' => 'Adjustment',
			'FEO' => 'Fees in Error Notification to Original Society',
			'WEP' => 'Work Exploitation, Work Performance',
			'WEA' => 'Work Exploitation, Audiovisual Program Performance',
			'WER' => 'Work Exploitation, Recording Use/Sale',
			'WBI' => 'Work Exploitation, Performance Bonus Indications',
			'WUI' => 'Work Exploitation, Unidentified Performance Information',

			'AHP' => 'Ad Hoc Payment',

			'SIN' => 'Society-specific Information Notification',
			'SID' => 'Society-specific Information Detail',

			'RGT' => 'Royalty Grand Totals',

			'ACK' => 'Acknowledgement',
			'SPW' => 'Successful Process (Work)',
			'UPA' => 'Unsuccessful Process Advice',
		]);
	}
}
