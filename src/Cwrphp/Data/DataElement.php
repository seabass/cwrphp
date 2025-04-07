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

use Cwrphp\Trait\RequiredParameterTrait;
use Cwrphp\Trait\FormatParameterTrait;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Formatter\Formatter;
use Cwrphp\LookupProcessor;

class DataElement
{
	use RequiredParameterTrait;
	use FormatParameterTrait;

	public $key;

	private $Value;
	private $DefaultValue;
	private $DynamicValue;
	private bool $DynamicValue_is_enabled = true;


	private $Name;
	private $Start;
	private $Size;
	private $Description;

	private $LookupTable;

	public function __construct(
		array $data = [],
	) {
		// Defaults
		$this->Start = 1;
		$this->Size = 1;

		$this->Format = new FormatData();
		$this->Required = new RequiredData();

		$this->Description = "";
		$this->LookupTable = null;

		// non-data
		$this->key = $data['key'];

		// Parse data
		// LookupTable must come before Value to ensure validation pass
		// We populate everything except DefaultValue
		$fields = ['LookupTable', 'Name', 'Start', 'Size', 'Format', 'Required', 'Description', 'Value', 'DynamicValue'];

		foreach ($data as $key => $value) {
			if (in_array($key, $fields)) {
				$func = 'set' . $key;
				if ($value) {
					call_user_func([$this, $func], $value);
				}
			}
		}


		// DefaultValue is populated and propagated to Value ONLY if this is a required field
		// TODO test
		if (
			array_key_exists('DefaultValue', $data)
			&& array_key_exists('Required', $data)
			&& $data['DefaultValue']
			&& $data['Required'] == RequiredData::REQUIRED_TYPE_MANDATORY
		) {
			$this->setDefaultValue($data['DefaultValue']);
		}

		// Ensure DefaultValue is populated
		if ($this->DefaultValue) {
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

	public function setDefaultValue(string $value)
	{
		$this->DefaultValue = $this->parseValue($value);
	}

	public function setLookupTable(string $value)
	{
		if ($value) {
			$this->LookupTable = new LookupProcessor($value);
		} else {
			die('bad implementation of LookupTable');
		}
	}

	public function setValue($value)
	{

		/**
			TODO:
				warnings/errors if field exceeds length
				formatting based on field type
		 */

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

	private function parseValue($value)
	{
		// parses value based on current Format
		$response = null;
		switch ($this->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				$response = trim((string) $value);
				break;

			case FormatData::FORMAT_TYPE_BOOLEAN:
				if ($value == "Y" || $value === true || intval($value) == 1) {
					$response = true;
				} else {
					$response = false;
				}
				break;


			case FormatData::FORMAT_TYPE_FLAG:
				if ($value == "Y" || $value === true || intval($value) == 1) {
					$response = "Y"; // Yes
				} elseif ($value == "U") {
					$response = "U"; // Unknown
				} else {
					$response = "N"; // No
				}
				break;


			case FormatData::FORMAT_TYPE_DATE:
				if ($value) {
					try {
						//date_create_from_format('Y-m-d', $value);
						// Dates are communicated as Y-m-d

						// If it's already a DateTime, great
						if (is_a($value, 'DateTime')) {
							$response = $value;
						} else {
							$response = date_create($value);
						}
					} catch (Exception $e) {
					}
				}
				break;

			case FormatData::FORMAT_TYPE_NUMERIC:
				if ($value) {
					$response = (int) $value;
				}
				break;

			case FormatData::FORMAT_TYPE_TIME:
				if ($value) {
					$Time_in_sections = (int) $value;
					$response = $Time_in_sections;
				}
				break;

			case FormatData::FORMAT_TYPE_LOOKUP:
				if ($value) {
					if ($this->LookupTable && $this->LookupTable instanceof \Cwrphp\LookupProcessor) {
						// standardize first for lookup
						$valueKey = (new Formatter($value))->standardFormat_A($this->getSize())->getValue();

						$foundValue = $this->LookupTable->findValue($valueKey);
						if ($foundValue) {
							// debug
							//print_r($foundValue);

							// Found it? return the standardized value
							$response = $valueKey;
						} else {
							// throw stuff around
						}
					}
				}
				break;

			default:
				// code...
				break;
		}

		return $response;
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
		return (int) $this->Start;
	}
	public function getSize()
	{
		return (int) $this->Size;
	}
	public function getDescription()
	{
		return (string) $this->Description;
	}

	public function getRawValue()
	{
		if ($this->DynamicValue && is_callable($this->DynamicValue) && $this->DynamicValue_is_enabled == true) {
			$fn = $this->DynamicValue;
			return $fn();
		} else {
			return $this->Value;
		}
	}

	public function getFormattedValue()
	{
		// Get the raw value first
		$value = $this->getRawValue();


		// parses value based on current Format
		$response = null;
		switch ($this->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				$response = (new Formatter($value))->standardFormat_A($this->getSize())->getValue();
				break;

			case FormatData::FORMAT_TYPE_BOOLEAN:
				$response = (new Formatter($value))->standardFormat_B()->getValue();
				break;

			case FormatData::FORMAT_TYPE_FLAG:
				$response = (new Formatter($value))->standardFormat_F()->getValue();
				break;

			case FormatData::FORMAT_TYPE_DATE:
				$response = (new Formatter($value))->standardFormat_D()->getValue();
				break;

			case FormatData::FORMAT_TYPE_NUMERIC:
				$response = (new Formatter($value))->standardFormat_N($this->getSize())->getValue();
				break;

			case FormatData::FORMAT_TYPE_TIME:
				$response = (new Formatter($value))->standardFormat_T()->getValue();
				break;

			case FormatData::FORMAT_TYPE_LOOKUP:
				$response = $value;
				// Formatting not neccesary; standardized/formatted on set
				//$response = (new Formatter($value))->standardFormat_A($this->getSize())->getValue();
				break;

			default:
				// code...
				break;
		}

		return (string) $response;

	}

}
