<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwr\Data;

use Cwr\Data\RequiredParameterTrait;
use Cwr\Data\FormatTrait;

class DataElement
{
	use RequiredParameterTrait; //Required
	use FormatTrait; //Format

	public $Value;
	public $DefaultValue;

	public $Name;
	public $Start;
	public $Size;
	public $Description;
	public $Validation;

	public function __construct(
		mixed $DataElement = [],
	)
	{
		// Defaults

		$this->Name = "";
		$this->Start = 1;
		$this->Size = 1;
		$this->Description = "";
		$this->Validation = [];

		// Parse data

		$fields = ['Name', 'Start', 'Size', 'Format', 'Required', 'Description', 'Value', 'DefaultValue'];

		foreach($DataElement as $key => $value)
		{
			if(in_array($key, $fields))
			{
				$func = 'set' . $key;
				if($value) {
					call_user_func([$this, $func], $value);
				}
			}
		}
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setName(string $value)
	{
		$this->Name = trim((string) $value);
	}
	
	public function setStart(int $value)
	{
		$this->Start = trim((string) $value);
	}
	
	public function setSize(string $value)
	{
		$this->Size = trim((string) $value);
	}
	public function setDescription(string $value)
	{
		$this->Description = trim((string) $value);
	}
	public function setDefaultValue(string $value)
	{
		$this->DefaultValue = trim((string) $value);
	}
	
	public function setValue($value)
	{

		/**
			TODO:
				warnings/errors if field exceeds length
				formatting based on field type
		*/


		$this->Value = $value;
	}




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getRawValue()
	{

	}

	public function getFormattedValue()
	{

	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	public function setValidation(array $value)
	{
		$this->Validation = $value;
	}

	private function validate()
	{

	}
	
}
