<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Support;

use Cwrphp\LookupProcessor;

/**
 * TIS territory arithmetic for collection records (SPT/OPT/SWT/OWT).
 *
 * A territory record list is applied in file order: "I" adds the countries of the
 * territory, "E" removes them. The result is a set of country-level TIS numeric codes.
 */
final class Territories
{
	public const WORLD = 2136;
	public const UNITED_STATES = 840;
	public const FRANCE = 250;
	public const GERMANY = 276;
	public const SPAIN = 724;
	public const BRAZIL = 76;
	public const UNITED_KINGDOM = 826;

	/**
	 * @var array<int, int[]> cache: TIS code => country codes
	 */
	private static array $expanded = [];

	/**
	 * Country-level TIS codes contained in a territory (the territory itself when it is a country).
	 *
	 * @return int[]
	 */
	public static function expand($tisCode): array
	{
		$code = (int) $tisCode;
		if (isset(self::$expanded[$code])) {
			return self::$expanded[$code];
		}
		$node = (new LookupProcessor('Tis'))->findValue((string) $code);
		if (!$node) {
			return self::$expanded[$code] = [];
		}
		$leaves = [];
		self::collectLeaves($node, $leaves);
		return self::$expanded[$code] = array_values(array_unique($leaves));
	}

	private static function collectLeaves(array $node, array &$leaves): void
	{
		if (empty($node['children'])) {
			$leaves[] = (int) $node['TIS-N'];
			return;
		}
		foreach ($node['children'] as $child) {
			self::collectLeaves($child, $leaves);
		}
	}

	public static function isKnown($tisCode): bool
	{
		return (new LookupProcessor('Tis'))->findValue((string) (int) $tisCode) !== false;
	}

	/**
	 * Countries covered after applying a list of territory records in order.
	 *
	 * @param iterable $territoryRecords records exposing getTISNumericCode() and getInclusionExclusionIndicator()
	 * @return int[] country codes
	 */
	public static function coveredCountries(iterable $territoryRecords): array
	{
		$set = [];
		foreach ($territoryRecords as $record) {
			$countries = self::expand($record->getTISNumericCode());
			if ($record->getInclusionExclusionIndicator() === 'E') {
				$set = array_diff_key($set, array_fill_keys($countries, true));
			} else {
				$set += array_fill_keys($countries, true);
			}
		}
		return array_map('intval', array_keys($set));
	}

	public static function covers(iterable $territoryRecords, int $country): bool
	{
		return in_array($country, self::coveredCountries($territoryRecords), true);
	}

	/**
	 * Collection shares per country for a list of territory records (I adds, E removes).
	 *
	 * @return array<int, array{PR: int, MR: int, SR: int}> country => shares
	 */
	public static function sharesByCountry(iterable $territoryRecords): array
	{
		$result = [];
		foreach ($territoryRecords as $record) {
			$countries = self::expand($record->getTISNumericCode());
			$shares = [
				'PR' => (int) $record->getPRCollectionShare(),
				'MR' => (int) $record->getMRCollectionShare(),
				'SR' => (int) $record->getSRCollectionShare(),
			];
			foreach ($countries as $country) {
				if ($record->getInclusionExclusionIndicator() === 'E') {
					unset($result[$country]);
				} else {
					$result[$country] = $shares;
				}
			}
		}
		return $result;
	}
}
