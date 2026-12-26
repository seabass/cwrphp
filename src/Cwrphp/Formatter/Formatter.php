<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

/**
 * Formats a single internal value into its fixed-width CWR text representation.
 *
 * Every standardFormat_* method returns a string of exactly $size characters
 * (when a size is given), following the CWR EDI conventions:
 *   A  left-justified, space-filled, upper case ASCII
 *   B  "Y"/"N", blank when empty
 *   F  "Y"/"N"/"U", blank when empty
 *   D  YYYYMMDD, zero-filled when empty
 *   N  right-justified, zero-filled
 *   T  HHMMSS, zero-filled when empty
 *   L  like A (codes are upper case)
 */
class Formatter
{
	private $value;

	public const DATE_FORMAT = "Ymd"; // YYYYMMDD
	public const TIME_FORMAT = "His"; // HHMMSS, 24-hour time

	public function __construct($value)
	{
		$this->value = $value;
	}

	public function getValue()
	{
		return $this->value;
	}


	// ------------------------------------------------------------------
	// Standard CWR formats
	// ------------------------------------------------------------------

	/**
	 * Alpha or alphanumeric: upper case ASCII, left-justified, space-filled.
	 * $keepCase leaves lower case as entered (CWR 2.2 Rev3 titles).
	 */
	public function standardFormat_A(?int $size = null, bool $keepCase = false)
	{
		$this->trim();
		if (!$keepCase) {
			$this->convertToUppercase();
		}
		$this
			->transliterate()
			->stripNonAscii()
			->truncate($size)
			->padWhitespace($size)
		;
		return $this;
	}

	/**
	 * Lookup code: same text rules as A.
	 */
	public function standardFormat_L(?int $size = null)
	{
		return $this->standardFormat_A($size);
	}

	/**
	 * Boolean: Y or N; blank when not set.
	 */
	public function standardFormat_B(?int $size = 1)
	{
		$v = $this->value;
		if ($v === true) {
			$this->value = 'Y';
		} elseif ($v === false) {
			$this->value = 'N';
		} elseif ($v === null || $v === '') {
			$this->value = '';
		} else {
			$this->value = strtoupper((string) $v);
		}
		return $this->truncate($size)->padWhitespace($size);
	}

	/**
	 * Flag: Y, N or U; blank when not set.
	 */
	public function standardFormat_F(?int $size = 1)
	{
		$v = $this->value;
		if ($v === true) {
			$this->value = 'Y';
		} elseif ($v === false) {
			$this->value = 'N';
		} elseif ($v === null || $v === '') {
			$this->value = '';
		} else {
			$this->value = strtoupper((string) $v);
		}
		return $this->truncate($size)->padWhitespace($size);
	}

	/**
	 * Date: YYYYMMDD, zeros when empty.
	 */
	public function standardFormat_D(?int $size = 8)
	{
		$v = $this->value;
		if ($v instanceof \DateTimeInterface) {
			$this->value = $v->format(self::DATE_FORMAT);
		} elseif ($v === null || $v === '') {
			$this->value = '';
		} else {
			$this->value = (string) $v;
		}
		return $this->truncate($size)->padZero($size);
	}

	/**
	 * Numeric: right-justified, zero-filled.
	 */
	public function standardFormat_N(?int $size = null)
	{
		$v = $this->value;
		if ($v === null || $v === '' || $v === false) {
			$this->value = '';
		} elseif (is_int($v) || is_float($v)) {
			$this->value = (string) (int) $v;
		} else {
			$this->value = trim((string) $v);
		}
		return $this->truncateLeft($size)->padZero($size);
	}

	/**
	 * Time or duration: HHMMSS from a number of seconds, zeros when empty.
	 */
	public function standardFormat_T(?int $size = 6)
	{
		$v = $this->value;
		if ($v === null || $v === '') {
			$this->value = '';
		} elseif (is_int($v) || is_float($v) || (is_string($v) && preg_match('/^\d+$/', $v) && strlen($v) !== 6)) {
			$seconds = (int) $v;
			$h = intdiv($seconds, 3600);
			$m = intdiv($seconds % 3600, 60);
			$s = $seconds % 60;
			$this->value = sprintf('%02d%02d%02d', $h, $m, $s);
		} else {
			$this->value = trim((string) $v);
		}
		return $this->truncate($size)->padZero($size);
	}


	// ------------------------------------------------------------------
	// Text transformations
	// ------------------------------------------------------------------

	/**
	 * Replace accented/extended characters by their closest ASCII equivalent.
	 */
	public function transliterate()
	{
		if ($this->value !== null && $this->value !== '') {
			$this->value = self::toAscii((string) $this->value);
		}
		return $this;
	}

	/**
	 * Best-effort conversion of a UTF-8 (or Latin-1) string to plain ASCII.
	 * Uses intl's Normalizer when available, then a Latin table, then drops the rest.
	 */
	public static function toAscii(string $v): string
	{
		if (!mb_check_encoding($v, 'UTF-8')) {
			$v = mb_convert_encoding($v, 'UTF-8', 'ISO-8859-1');
		}
		if (preg_match('/^[\x00-\x7F]*$/', $v)) {
			return $v;
		}
		$v = strtr($v, self::TRANSLITERATION_TABLE);
		if (class_exists(\Normalizer::class)) {
			$decomposed = \Normalizer::normalize($v, \Normalizer::FORM_D);
			if ($decomposed !== false) {
				$v = preg_replace('/\p{Mn}+/u', '', $decomposed);
			}
		}
		$ascii = @iconv('UTF-8', 'ASCII//IGNORE', $v);
		return $ascii === false ? preg_replace('/[^\x00-\x7F]/', '', $v) : $ascii;
	}

	private const TRANSLITERATION_TABLE = [
		'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'AE', 'Ç' => 'C',
		'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
		'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ø' => 'O',
		'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ý' => 'Y', 'Þ' => 'TH', 'ß' => 'SS',
		'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c',
		'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
		'ð' => 'd', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ø' => 'o',
		'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'þ' => 'th', 'ÿ' => 'y',
		'Ā' => 'A', 'ā' => 'a', 'Ă' => 'A', 'ă' => 'a', 'Ą' => 'A', 'ą' => 'a',
		'Ć' => 'C', 'ć' => 'c', 'Ĉ' => 'C', 'ĉ' => 'c', 'Ċ' => 'C', 'ċ' => 'c', 'Č' => 'C', 'č' => 'c',
		'Ď' => 'D', 'ď' => 'd', 'Đ' => 'D', 'đ' => 'd',
		'Ē' => 'E', 'ē' => 'e', 'Ĕ' => 'E', 'ĕ' => 'e', 'Ė' => 'E', 'ė' => 'e', 'Ę' => 'E', 'ę' => 'e', 'Ě' => 'E', 'ě' => 'e',
		'Ĝ' => 'G', 'ĝ' => 'g', 'Ğ' => 'G', 'ğ' => 'g', 'Ġ' => 'G', 'ġ' => 'g', 'Ģ' => 'G', 'ģ' => 'g',
		'Ĥ' => 'H', 'ĥ' => 'h', 'Ħ' => 'H', 'ħ' => 'h',
		'Ĩ' => 'I', 'ĩ' => 'i', 'Ī' => 'I', 'ī' => 'i', 'Ĭ' => 'I', 'ĭ' => 'i', 'Į' => 'I', 'į' => 'i', 'İ' => 'I', 'ı' => 'i',
		'Ĳ' => 'IJ', 'ĳ' => 'ij', 'Ĵ' => 'J', 'ĵ' => 'j', 'Ķ' => 'K', 'ķ' => 'k',
		'Ĺ' => 'L', 'ĺ' => 'l', 'Ļ' => 'L', 'ļ' => 'l', 'Ľ' => 'L', 'ľ' => 'l', 'Ŀ' => 'L', 'ŀ' => 'l', 'Ł' => 'L', 'ł' => 'l',
		'Ń' => 'N', 'ń' => 'n', 'Ņ' => 'N', 'ņ' => 'n', 'Ň' => 'N', 'ň' => 'n',
		'Ō' => 'O', 'ō' => 'o', 'Ŏ' => 'O', 'ŏ' => 'o', 'Ő' => 'O', 'ő' => 'o', 'Œ' => 'OE', 'œ' => 'oe',
		'Ŕ' => 'R', 'ŕ' => 'r', 'Ŗ' => 'R', 'ŗ' => 'r', 'Ř' => 'R', 'ř' => 'r',
		'Ś' => 'S', 'ś' => 's', 'Ŝ' => 'S', 'ŝ' => 's', 'Ş' => 'S', 'ş' => 's', 'Š' => 'S', 'š' => 's',
		'Ţ' => 'T', 'ţ' => 't', 'Ť' => 'T', 'ť' => 't', 'Ŧ' => 'T', 'ŧ' => 't',
		'Ũ' => 'U', 'ũ' => 'u', 'Ū' => 'U', 'ū' => 'u', 'Ŭ' => 'U', 'ŭ' => 'u', 'Ů' => 'U', 'ů' => 'u', 'Ű' => 'U', 'ű' => 'u', 'Ų' => 'U', 'ų' => 'u',
		'Ŵ' => 'W', 'ŵ' => 'w', 'Ŷ' => 'Y', 'ŷ' => 'y', 'Ÿ' => 'Y',
		'Ź' => 'Z', 'ź' => 'z', 'Ż' => 'Z', 'ż' => 'z', 'Ž' => 'Z', 'ž' => 'z',
		'‘' => "'", '’' => "'", '‚' => "'", '‛' => "'", '“' => '"', '”' => '"', '„' => '"',
		'–' => '-', '—' => '-', '‐' => '-', '…' => '...', '•' => '*', ' ' => ' ', '€' => 'EUR', '£' => 'GBP',
	];

	/**
	 * Remove anything outside printable ASCII (0x20-0x7E).
	 */
	public function stripNonAscii()
	{
		if ($this->value !== null && $this->value !== '') {
			$this->value = preg_replace('/[^\x20-\x7E]/', '', (string) $this->value);
		}
		return $this;
	}

	/**
	 * @deprecated use stripNonAscii()
	 */
	public function stripSpecialCharacters()
	{
		return $this->stripNonAscii();
	}

	public function trim()
	{
		if ($this->value !== null) {
			$this->value = trim((string) $this->value);
		}
		return $this;
	}

	public function convertToUppercase()
	{
		if ($this->value !== null && $this->value !== '') {
			$this->value = mb_strtoupper((string) $this->value, 'UTF-8');
		}
		return $this;
	}


	// ------------------------------------------------------------------
	// Field size handling
	// ------------------------------------------------------------------

	public function padWhitespace(?int $length = null)
	{
		if ($length) {
			$this->value = str_pad((string) ($this->value ?? ''), $length, " ", STR_PAD_RIGHT);
		}
		return $this;
	}

	public function padZero(?int $length = null)
	{
		if ($length) {
			$this->value = str_pad((string) ($this->value ?? ''), $length, "0", STR_PAD_LEFT);
		}
		return $this;
	}

	/**
	 * Keep the first $length characters.
	 */
	public function truncate(?int $length = null)
	{
		if ($length && $this->value !== null && strlen((string) $this->value) > $length) {
			$this->value = substr((string) $this->value, 0, $length);
		}
		return $this;
	}

	/**
	 * Keep the last $length characters (numeric overflow drops leading digits).
	 */
	public function truncateLeft(?int $length = null)
	{
		if ($length && $this->value !== null && strlen((string) $this->value) > $length) {
			$this->value = substr((string) $this->value, -$length);
		}
		return $this;
	}
}
