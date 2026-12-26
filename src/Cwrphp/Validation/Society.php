<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

/**
 * CISAC society codes referenced by society-specific edits in the CWR 2.1 and 2.2 specifications.
 * Codes are the numeric CISAC society codes (see LookupTable\SocietyCode).
 */
final class Society
{
	public const ASCAP = 10;
	public const BMI = 21;
	public const SESAC = 71;
	public const SOCAN = 101;
	public const HFA = 34;
	public const GEMA = 35;
	public const SACEM = 58;
	public const SGAE = 72;
	public const SIAE = 74;
	public const PRS = 52;
	public const MCPS = 44;
	public const STIM = 79;
	public const ABRAMUS = 201;
	public const UBC = 93;
	public const APRA = 8;
	public const AMCOS = 12;
	public const KODA = 40;
	public const STEF = 77;
	public const TEOSTO = 89;
	public const TONO = 90;
	/**
	 * "ICE Services AB" as a receiver code
	 */
	public const ICE_SERVICES = 319;
	/**
	 * "MusicMark" as a receiver code
	 */
	public const MUSICMARK_CODE = 707;

	/**
	 * ICE (PRS for Music, STIM, GEMA)
	 */
	public const ICE = [self::PRS, self::MCPS, self::STIM, self::GEMA, self::ICE_SERVICES];

	/**
	 * MusicMark (ASCAP, BMI, SOCAN)
	 */
	public const MUSICMARK = [self::ASCAP, self::BMI, self::SOCAN, self::MUSICMARK_CODE];

	/**
	 * NORD-IC societies (CWR 2.1 society-specific edits)
	 */
	public const NORDIC = [self::STIM, self::KODA, self::TEOSTO, self::TONO, self::STEF];

	/**
	 * UK societies (PRS for Music)
	 */
	public const UK = [self::PRS, self::MCPS];

	/**
	 * Societies that require Society-Assigned Agreement Numbers
	 */
	public const REQUIRE_SOCIETY_AGREEMENT_NUMBER = [self::GEMA, self::SACEM, self::SGAE, self::PRS, self::MCPS, self::STIM];

	/**
	 * Normalise any code input ("010", 10, "10") to int.
	 */
	public static function code($code): ?int
	{
		if ($code === null || $code === '') {
			return null;
		}
		if (is_int($code)) {
			return $code;
		}
		$code = trim((string) $code);
		return ctype_digit($code) ? (int) $code : null;
	}

	public static function name(int $code): string
	{
		$found = (new \Cwrphp\LookupProcessor('SocietyCode'))->findValue($code);
		return is_array($found) ? (string) $found['code'] : (string) $code;
	}
}
