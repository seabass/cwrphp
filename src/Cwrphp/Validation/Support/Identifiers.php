<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Support;

/**
 * Format and check-digit validation for the international identifiers used in CWR.
 */
final class Identifiers
{
	/**
	 * ISWC: "T" + 9 digits + 1 check digit (ISO 15707), e.g. T0345246801 / T-034.524.680-1.
	 */
	public static function isValidIswc(?string $iswc): bool
	{
		if ($iswc === null) {
			return false;
		}
		$v = strtoupper(preg_replace('/[\s.\-]/', '', $iswc));
		if (!preg_match('/^T(\d{9})(\d)$/', $v, $m)) {
			return false;
		}
		$sum = 1;
		foreach (str_split($m[1]) as $i => $digit) {
			$sum += ($i + 1) * (int) $digit;
		}
		return (10 - ($sum % 10)) % 10 === (int) $m[2];
	}

	/**
	 * ISRC: 2-letter country, 3 alphanumeric registrant, 2-digit year, 5-digit designation (ISO 3901).
	 */
	public static function isValidIsrc(?string $isrc): bool
	{
		if ($isrc === null) {
			return false;
		}
		$v = strtoupper(preg_replace('/[\s\-]/', '', $isrc));
		return preg_match('/^[A-Z]{2}[A-Z0-9]{3}\d{7}$/', $v) === 1;
	}

	/**
	 * EAN-13 / GTIN-13 with mod-10 check digit.
	 */
	public static function isValidEan(?string $ean): bool
	{
		if ($ean === null) {
			return false;
		}
		$v = preg_replace('/\D/', '', $ean);
		if (strlen($v) !== 13) {
			return false;
		}
		$sum = 0;
		for ($i = 0; $i < 12; $i++) {
			$sum += (int) $v[$i] * ($i % 2 === 0 ? 1 : 3);
		}
		return (10 - ($sum % 10)) % 10 === (int) $v[12];
	}

	/**
	 * ISO 7064 MOD 37,36 check character for an alphanumeric string (used by ISAN and EIDR).
	 */
	public static function mod3736CheckCharacter(string $body): string
	{
		$alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$m = 36;
		$p = $m;
		foreach (str_split(strtoupper($body)) as $char) {
			$value = strpos($alphabet, $char);
			if ($value === false) {
				return '';
			}
			$s = ($p + $value) % $m;
			if ($s === 0) {
				$s = $m;
			}
			$p = (2 * $s) % ($m + 1);
		}
		return $alphabet[($m + 1 - $p) % $m];
	}

	/**
	 * ISAN as written in ORN: root (12 hex) + episode (4 hex) + check digit 1, optionally
	 * followed by version (8 hex) + check digit 2.
	 */
	public static function isValidIsan(?string $root, ?string $episode, ?string $check1, ?string $version = null, ?string $check2 = null): bool
	{
		$root = strtoupper(trim((string) $root));
		$episode = strtoupper(trim((string) $episode));
		$check1 = strtoupper(trim((string) $check1));
		if (!preg_match('/^[0-9A-F]{12}$/', $root) || !preg_match('/^[0-9A-F]{4}$/', $episode) || strlen($check1) !== 1) {
			return false;
		}
		if (self::mod3736CheckCharacter($root . $episode) !== $check1) {
			return false;
		}
		$version = strtoupper(trim((string) $version));
		$check2 = strtoupper(trim((string) $check2));
		if ($version === '' && $check2 === '') {
			return true;
		}
		if (!preg_match('/^[0-9A-F]{8}$/', $version) || strlen($check2) !== 1) {
			return false;
		}
		return self::mod3736CheckCharacter($root . $episode . $version) === $check2;
	}

	/**
	 * EIDR as written in ORN: 20 hex digits + check character (ISO 7064 MOD 37,36).
	 */
	public static function isValidEidr(?string $root, ?string $check): bool
	{
		$root = strtoupper(preg_replace('/[\s\-]/', '', (string) $root));
		$check = strtoupper(trim((string) $check));
		if (!preg_match('/^[0-9A-F]{20}$/', $root) || strlen($check) !== 1) {
			return false;
		}
		return self::mod3736CheckCharacter($root) === $check;
	}

	/**
	 * A plausible production year: four digits, 1880 to next year.
	 */
	public static function isValidYear($year): bool
	{
		$y = is_int($year) ? $year : (ctype_digit((string) $year) ? (int) $year : 0);
		return $y >= 1880 && $y <= (int) date('Y') + 1;
	}
}
