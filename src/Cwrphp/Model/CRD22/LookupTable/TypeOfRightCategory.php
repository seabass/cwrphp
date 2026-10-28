<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Type of right category (SDN-5, MDR-5, FEO-7). CRD 2.2 Rev0 4.3 field level validation 3.
 */
class TypeOfRightCategory extends \Cwrphp\Model\BaseLookupTable
{
	public const PERFORMING = 'PER';
	public const MECHANICAL = 'MEC';
	public const BOTH = 'BOT';
	public const SYNCHRONISATION = 'SYN';

	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'PER' => 'Performing right category',
			'MEC' => 'Mechanical right category',
			'BOT' => 'Combined performing and mechanical right categories',
			'SYN' => 'Synchronisation right category',
		]);
	}
}
