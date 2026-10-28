<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * GRH Submission / Distribution Type (CIS guidelines for EDI 2.1, SR09-0081 6.2).
 */
class SubmissionDistributionType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'SF' => 'Submission Full',
			'SI' => 'Submission, Incremental',
			'SO' => 'Submission, Other type',
			'DF' => 'Distribution, Full',
			'DI' => 'Distribution, Incremental',
			'DR' => 'Distribution, removed duplicate entries',
		]);
	}
}
