<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * IPI single right codes used in CRD (MDR-4), with the right category they belong to.
 * Sources: CRD 3.0 Rev5 appendix 10.12 (type of rights category, IPI right code and
 * distribution categories cross reference) and BTC23-0155R1 (Society Guide to CRD
 * Distribution Categories). The IPI system defines further codes; these are the ones the
 * CRD documents map to distribution categories.
 */
class IpiRightCode extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			// Mechanical right category
			'MR' => ['description' => 'Mechanical right sound carrier', 'category' => 'MEC'],
			'MV' => ['description' => 'Mechanical right video', 'category' => 'MEC'],
			'MA' => ['description' => 'Mechanical right radio', 'category' => 'MEC'],
			'MT' => ['description' => 'Mechanical right TV', 'category' => 'MEC'],
			'MB' => ['description' => 'Mechanical right - non interactive', 'category' => 'MEC'],
			'MD' => ['description' => 'Mechanical right - interactive', 'category' => 'MEC'],
			'MP' => ['description' => 'Motion picture exhibition right', 'category' => 'MEC'],
			'RL' => ['description' => 'Rental and lending right', 'category' => 'MEC'],
			'BT' => ['description' => 'Blank tape remuneration (private copying)', 'category' => 'MEC'],
			// Performing right category
			'PR' => ['description' => 'Performing right', 'category' => 'PER'],
			'PT' => ['description' => 'Theatrical performing right', 'category' => 'PER'],
			'PC' => ['description' => 'Right of public performance of a recording', 'category' => 'PER'],
			'RB' => ['description' => 'Radio broadcast right', 'category' => 'PER'],
			'TB' => ['description' => 'Television broadcast right', 'category' => 'PER'],
			'RT' => ['description' => 'Retransmission right', 'category' => 'PER'],
			'TO' => ['description' => 'Right of retransmission of performance', 'category' => 'PER'],
			'TP' => ['description' => 'Right of public performance of TV broadcast', 'category' => 'PER'],
			'TV' => ['description' => 'Right of public performance of radio broadcast', 'category' => 'PER'],
			'OB' => ['description' => 'Making available right - non interactive', 'category' => 'PER'],
			'OD' => ['description' => 'Making available right - interactive', 'category' => 'PER'],
			// Synchronisation right category
			'SY' => ['description' => 'Synchronisation right', 'category' => 'SYN'],
		]);
	}

	/**
	 * Right codes belonging to a type of right category (PER, MEC, SYN); BOT returns PER and MEC.
	 */
	public function codesForCategory(string $category): array
	{
		$category = strtoupper($category);
		$wanted = $category === 'BOT' ? ['PER', 'MEC'] : [$category];
		return array_map('strval', array_keys(array_filter($this->getData(), fn($row) => in_array($row['category'], $wanted, true))));
	}
}
