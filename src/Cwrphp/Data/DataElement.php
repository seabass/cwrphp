<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Data;

use Cwrphp\Traits\RequiredParameterTrait;
use Cwrphp\Traits\FormatParameterTrait;
use Cwrphp\Formatter\Formatter;
use Cwrphp\LookupProcessor;
use Cwrphp\Exception\InvalidArgumentException;

/**
 * A single fixed-width field of a CWR record.
 *
 * Values are stored internally in a normalised PHP representation:
 *   A (alphanumeric)  string
 *   B (boolean)       bool
 *   F (flag)          "Y" | "N" | "U"
 *   D (date)          \DateTimeInterface
 *   N (numeric)       int
 *   T (time/duration) int seconds
 *   L (lookup)        string code (int when LookupNumeric is set)
 *
 * Unparseable input is kept as the raw (trimmed, upper-cased) string so that
 * validation can report it; it is never silently dropped.
 *
 * getFormattedValue() always returns exactly Size characters, following the
 * CWR conventions: alpha fields are left-justified and space-filled, numeric,
 * date and time fields are zero-filled when empty.
 */
class DataElement
{
	use RequiredParameterTrait;
	use FormatParameterTrait;

	public $key;

	private $Value = null;
	private $DefaultValue = null;
	private $DynamicValue = null;
	private bool $DynamicValue_is_enabled = true;

	private $Name;
	private int $Start = 1;
	private int $Size = 1;
	private string $Description = "";

	private ?LookupProcessor $LookupTable = null;

	/**
	 * Lookup codes that are numeric on file (zero-filled), e.g. society codes, TIS codes
	 */
	private bool $LookupNumeric = false;

	/**
	 * Write an empty numeric lookup as blanks instead of zeros (CWR society and IPI fields: zeros
	 * would read as society 000, Public Domain). An entered code, including 000, is still written.
	 */
	private bool $BlankWhenEmpty = false;

	/**
	 * Implied decimal places of a numeric field: an int for a fixed number of places, or a
	 * string naming a file-level setting (CRD: "amount" = SDN-11, "percentage" = SDN-12).
	 * Null when the field has no implied decimals.
	 */
	private $Decimals = null;

	/**
	 * First revision of the CWR version that defines this field (CWR 2.2 Rev3 appended fields).
	 * Files of an older or unknown revision are written without it; null = in every revision.
	 */
	private ?int $SinceRevision = null;

	/**
	 * First revision from which this alphanumeric field keeps lower case on file (CWR 2.2 Rev3
	 * titles). Older or unknown revisions are written in upper case; null = always upper case.
	 */
	private ?int $MixedCaseSinceRevision = null;

	public function __construct(array $data = [])
	{
		$this->Format = new FormatData();
		$this->Required = new RequiredData();

		$this->key = $data['key'] ?? null;

		// LookupTable and Format must come before Value so parsing works
		$fields = ['LookupTable', 'LookupNumeric', 'BlankWhenEmpty', 'Decimals', 'SinceRevision', 'MixedCaseSinceRevision', 'Name', 'Start', 'Size', 'Format', 'Required', 'Description', 'Value', 'DynamicValue'];

		foreach ($fields as $field) {
			if (!array_key_exists($field, $data)) {
				continue;
			}
			$value = $data[$field];
			if ($value === null || $value === '') {
				continue;
			}
			call_user_func([$this, 'set' . $field], $value);
		}

		// An explicit DefaultValue is applied when no Value was given
		if (
			array_key_exists('DefaultValue', $data)
			&& $data['DefaultValue'] !== null
			&& $data['DefaultValue'] !== ''
		) {
			$this->setDefaultValue($data['DefaultValue']);
		}

		if ($this->DefaultValue !== null && $this->Value === null) {
			$this->Value = $this->DefaultValue;
		}
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setName(string $value)
	{
		$this->Name = trim($value);
	}

	public function setStart(int $value)
	{
		$this->Start = $value;
	}

	public function setSize(int $value)
	{
		$this->Size = $value;
	}

	public function setDescription(string $value)
	{
		$this->Description = trim($value);
	}

	public function setDefaultValue($value)
	{
		$this->DefaultValue = $this->parseValue($value);
	}

	public function setLookupTable(string $value)
	{
		if ($value === '') {
			throw new InvalidArgumentException("Empty LookupTable name for field [{$this->key}]");
		}
		$this->LookupTable = new LookupProcessor($value);
	}

	public function setLookupNumeric($value)
	{
		$this->LookupNumeric = (bool) $value;
	}

	public function setBlankWhenEmpty($value)
	{
		$this->BlankWhenEmpty = (bool) $value;
	}

	public function setDecimals($value)
	{
		$this->Decimals = $value;
	}

	public function setSinceRevision($value)
	{
		$this->SinceRevision = (int) $value;
	}

	public function getSinceRevision(): ?int
	{
		return $this->SinceRevision;
	}

	/**
	 * Whether a file of this revision (null = unknown) carries the field.
	 */
	public function existsInRevision(?int $revision): bool
	{
		return $this->SinceRevision === null || ($revision !== null && $revision >= $this->SinceRevision);
	}

	public function setMixedCaseSinceRevision($value)
	{
		$this->MixedCaseSinceRevision = (int) $value;
	}

	public function getMixedCaseSinceRevision(): ?int
	{
		return $this->MixedCaseSinceRevision;
	}

	public function setValue($value)
	{
		$this->Value = $this->parseValue($value);
	}

	public function setDynamicValue($DynamicValue)
	{
		$this->DynamicValue = $DynamicValue;
	}

	public function enableDynamicValue()
	{
		$this->DynamicValue_is_enabled = true;
	}
	public function disableDynamicValue()
	{
		$this->DynamicValue_is_enabled = false;
	}


	/**
	 * ==============================================
	 * PARSING (input -> internal representation)
	 * ==============================================
	 */
	private function parseValue($value)
	{
		if ($value === null) {
			return null;
		}
		if (is_string($value)) {
			$value = trim($value);
			if ($value === '') {
				return null;
			}
		}

		switch ($this->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				return (string) $value;

			case FormatData::FORMAT_TYPE_BOOLEAN:
				return self::parseBoolean($value);

			case FormatData::FORMAT_TYPE_FLAG:
				return self::parseFlag($value);

			case FormatData::FORMAT_TYPE_DATE:
				return self::parseDate($value);

			case FormatData::FORMAT_TYPE_NUMERIC:
				return self::parseNumeric($value);

			case FormatData::FORMAT_TYPE_TIME:
				// A 4-character time field holds HHMM (CRD exploitation time)
				if ($this->Size === 4 && is_string($value) && preg_match('/^(\d{2})(\d{2})$/', $value, $m)) {
					return ((int) $m[1] * 3600) + ((int) $m[2] * 60);
				}
				return self::parseTime($value);

			case FormatData::FORMAT_TYPE_LOOKUP:
				return $this->parseLookup($value);
		}

		return $value;
	}

	public static function parseBoolean($value)
	{
		if (is_bool($value)) {
			return $value;
		}
		if (is_int($value)) {
			return $value === 1 ? true : ($value === 0 ? false : (string) $value);
		}
		$v = strtoupper(trim((string) $value));
		if ($v === 'Y' || $v === '1') {
			return true;
		}
		if ($v === 'N' || $v === '0') {
			return false;
		}
		return $v; // unparseable: keep for validation
	}

	public static function parseFlag($value)
	{
		if ($value === true) {
			return 'Y';
		}
		if ($value === false) {
			return 'N';
		}
		if (is_int($value)) {
			return $value === 1 ? 'Y' : ($value === 0 ? 'N' : (string) $value);
		}
		$v = strtoupper(trim((string) $value));
		if ($v === '1') {
			return 'Y';
		}
		if ($v === '0') {
			return 'N';
		}
		return $v; // Y, N, U or an invalid value kept for validation
	}

	public static function parseDate($value)
	{
		if ($value instanceof \DateTimeInterface) {
			return $value;
		}
		$v = trim((string) $value);
		if ($v === '' || $v === '00000000') {
			return null;
		}
		if (preg_match('/^(\d{4})(\d{2})(\d{2})$/', $v, $m)) {
			if (checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
				return \DateTimeImmutable::createFromFormat('!Ymd', $v);
			}
			return $v; // invalid calendar date: keep for validation
		}
		try {
			$dt = new \DateTimeImmutable($v);
			return $dt->setTime(0, 0, 0);
		} catch (\Exception $e) {
			return $v;
		}
	}

	public static function parseNumeric($value)
	{
		if (is_int($value)) {
			return $value;
		}
		if (is_float($value)) {
			return (int) round($value);
		}
		$v = trim((string) $value);
		if (preg_match('/^\d+$/', $v)) {
			return (int) $v;
		}
		return $v; // non-numeric: keep for validation
	}

	/**
	 * Durations/times are stored as a number of seconds.
	 * Accepts: int seconds, "HHMMSS" (6 digits, as on file), "H:MM:SS" / "MM:SS", DateInterval.
	 */
	public static function parseTime($value)
	{
		if ($value instanceof \DateInterval) {
			return ($value->d * 86400) + ($value->h * 3600) + ($value->i * 60) + $value->s;
		}
		if (is_int($value)) {
			return $value;
		}
		if (is_float($value)) {
			return (int) round($value);
		}
		$v = trim((string) $value);
		if (preg_match('/^(\d{2})(\d{2})(\d{2})$/', $v, $m)) {
			return ((int) $m[1] * 3600) + ((int) $m[2] * 60) + (int) $m[3];
		}
		if (preg_match('/^(?:(\d{1,2}):)?(\d{1,2}):(\d{2})$/', $v, $m)) {
			return ((int) $m[1] * 3600) + ((int) $m[2] * 60) + (int) $m[3];
		}
		if (preg_match('/^\d+$/', $v)) {
			return (int) $v; // plain seconds
		}
		return $v; // keep for validation
	}

	private function parseLookup($value)
	{
		if ($this->LookupNumeric) {
			return self::parseNumeric($value);
		}
		return strtoupper(trim((string) $value));
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getName()
	{
		return (string) $this->Name;
	}
	public function getStart()
	{
		return $this->Start;
	}
	public function getSize()
	{
		return $this->Size;
	}
	public function getEnd()
	{
		return $this->Start + $this->Size - 1;
	}
	public function getDescription()
	{
		return $this->Description;
	}
	public function getLookupTable()
	{
		return $this->LookupTable;
	}
	public function isLookupNumeric()
	{
		return $this->LookupNumeric;
	}
	public function getDecimals()
	{
		return $this->Decimals;
	}
	public function hasDynamicValue()
	{
		return $this->DynamicValue !== null && is_callable($this->DynamicValue);
	}

	/**
	 * Internal representation (see class docblock). Dynamic values are
	 * parsed through the same rules as set values.
	 */
	public function getRawValue()
	{
		if ($this->hasDynamicValue() && $this->DynamicValue_is_enabled) {
			$fn = $this->DynamicValue;
			return $this->parseValue($fn());
		}
		return $this->Value;
	}

	/**
	 * Whether the field holds no value. Numeric lookups are zero-filled on file when unset, so a
	 * zero is empty too, unless the table has a code 0 (society 000 is Public Domain).
	 */
	public function isEmpty()
	{
		$v = $this->getRawValue();
		if ($v === null || $v === '') {
			return true;
		}
		return $v === 0 && $this->LookupNumeric && $this->LookupTable && $this->LookupTable->findValue(0) === false;
	}

	/**
	 * Whether the lookup value matches an entry in the lookup table.
	 * Returns null when the field has no lookup table.
	 */
	public function lookupMatches()
	{
		if (!$this->LookupTable) {
			return null;
		}
		$v = $this->getRawValue();
		if ($v === null || $v === '') {
			return null;
		}
		return $this->LookupTable->findValue($v) !== false;
	}

	/**
	 * The field exactly as it appears on file: Size characters wide.
	 *
	 * @param int|null $revision Revision of the file being written, when known. Fields with a
	 *                           MixedCaseSinceRevision keep lower case from that revision on.
	 */
	public function getFormattedValue(?int $revision = null)
	{
		$value = $this->getRawValue();
		$size = $this->getSize();

		switch ($this->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				$keepCase = $this->MixedCaseSinceRevision !== null && $revision !== null && $revision >= $this->MixedCaseSinceRevision;
				return (new Formatter($value))->standardFormat_A($size, $keepCase)->getValue();

			case FormatData::FORMAT_TYPE_BOOLEAN:
				return (new Formatter($value))->standardFormat_B($size)->getValue();

			case FormatData::FORMAT_TYPE_FLAG:
				return (new Formatter($value))->standardFormat_F($size)->getValue();

			case FormatData::FORMAT_TYPE_DATE:
				return (new Formatter($value))->standardFormat_D($size)->getValue();

			case FormatData::FORMAT_TYPE_NUMERIC:
				return (new Formatter($value))->standardFormat_N($size)->getValue();

			case FormatData::FORMAT_TYPE_TIME:
				return (new Formatter($value))->standardFormat_T($size)->getValue();

			case FormatData::FORMAT_TYPE_LOOKUP:
				if ($this->LookupNumeric) {
					if ($this->BlankWhenEmpty && $this->isEmpty()) {
						return str_repeat(' ', $size);
					}
					return (new Formatter($value))->standardFormat_N($size)->getValue();
				}
				return (new Formatter($value))->standardFormat_L($size)->getValue();
		}

		return (new Formatter($value))->standardFormat_A($size)->getValue();
	}
}
