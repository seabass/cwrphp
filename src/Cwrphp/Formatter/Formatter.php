<?php

declare(strict_types=1);

namespace Cwrphp\Formatter;

use Cwrphp\Formatter\TextFormatter;

// This is a formatter for line output for CWR text. Rename for specificity
class Formatter
{
	private $value;

	// SR06-1311aR10, CIS Latin Character Set
	private const ENFORCED_ASCII_CHARS_TITLES = " !\"#$%&'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\]^_`{}~£€";
	private const ENFORCED_ASCII_CHARS_NAMES = " !#$%&'()+-./0123456789?@ABCDEFGHIJKLMNOPQRSTUVWXYZ`";

	private const DATE_FORMAT = "Ymd"; //YYYYMMDD.
	private const TIME_FORMAT = "His"; //HHMMSS, 24-hour time

	public function __construct($value)
	{
		$this->value = $value;
		return $this;
	}

	public function getValue()
	{
		return $this->value;
	}

	// standardized formatters

	// Alphanumeric
	// TODO: separate ASCII allowed character sets per SR06-1311aR10 between between Titles and Names
	public function standardFormat_A($FieldLength)
	{
		/*
		var_dump('A');
		$this->trim();
		var_dump($this->value);
		$this->convertToUppercase();
		var_dump($this->value);
		$this->transliterate();
		var_dump($this->value);
		$this->stripSpecialCharacters();
		var_dump($this->value);
		$this->truncate($FieldLength);
		var_dump($this->value);
		$this->padWhitespace($FieldLength);
		var_dump($this->value);
		*/

		$this
			->trim()
			->convertToUppercase()
			->transliterate()
			->stripSpecialCharacters()
			->truncate($FieldLength)
			->padWhitespace($FieldLength)
		;

		return $this;
	}


	public function standardFormat_B()
	{
		if ($this->value) {
			if ($this->value == "Y" || $this->value === true || intval($this->value) == 1) {
				$this->value = "Y";
			} else {
				$this->value = "N";
			}
		}

		return $this;
	}

	public function standardFormat_F()
	{
		if ($this->value) {
			if ($this->value === "Y" || intval($this->value) == 1) {
				$response = "Y"; // Yes
			} elseif ($this->value == "U") {
				$response = "U"; // Unknown
			} else {
				$response = "N"; // No
			}
		}

		return $this;
	}

	public function standardFormat_D()
	{
		if ($this->value) {
			if (!is_a($this->value, 'DateTime')) {
				$this->value = date_create($this->value);
			}
			$this->value = date_format($this->value, self::DATE_FORMAT);
		}
		return $this;
	}

	public function standardFormat_N($FieldLength)
	{
		$this->padZero($FieldLength);

		return $this;
	}

	public function standardFormat_T()
	{

		if ($this->value) {
			$Time_in_sections = (int) $this->value;

			if (!$Time_in_sections) {
				$Time_in_sections = 0;
			}
			$this->value = gmdate(self::TIME_FORMAT, $Time_in_sections);
		}

		return $this;
	}


	// Value parsing


	public function transliterate()
	{
		if ($this->value) {
			$this->value = iconv('ISO-8859-1', 'ASCII//IGNORE', $this->value);
			//$this->value = iconv('ISO-8859-1', 'ASCII//TRANSLIT', $this->value);
		}
		return $this;
	}

	public function stripSpecialCharacters()
	{
		//guhhhhhhhhhhhhgrh, use chr/character sets instead
		$value = $this->value;

		if ($value) {
			$allowed = str_split(self::ENFORCED_ASCII_CHARS_NAMES);
			array_walk($allowed, function (&$value) {
				$value = preg_quote($value, '#');
			});
			$pattern = '#' . join('|', $allowed) . '#iu';

			$text = preg_match_all($pattern, $value, $matches);
			$text = join('', $matches[0]);
			$this->value = $text;
		}

		return $this;
	}

	public function trim()
	{
		if ($this->value) {
			$this->value = trim((string) $this->value);
		}

		return $this;
	}


	// Casing
	public function convertToUppercase()
	{
		if ($this->value) {
			$this->value = (string) strtoupper($this->value);
		}

		return $this;
	}



	// Field size handling
	public function padWhitespace(?int $length = null)
	{
		if ($length && $this->value) {
			$this->value = TextFormatter::padWhitespace((string) $this->value, $length);
		}

		return $this;
	}

	public function padZero(?int $length = null)
	{
		if ($length) {
			$this->value = TextFormatter::zerofill((string) $this->value, $length, STR_PAD_LEFT);
		}
		return $this;
	}

	public function truncate(?int $length = null)
	{
		if ($this->value) {
			$this->value = TextFormatter::truncate($this->value, $length);
		}
		return $this;
	}
}
