<?php

/**
 * This file is part of the CWRPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace CWR;

use CWR\Traits\RequiredParameterTrait;
use CWR\Traits\DataFormatTrait;

abstract class DataElement
{

	public $Value = null;
	public $DefaultValue = null;

	public $Name = "";
	public $Start = 1;
	public $Size = 1;
	public $Format = new DataFormatTrait();
	public $Required = new RequiredParameterTrait();
	public $Description = "";
	public $Validation = [];

	public function __construct(
		mixed $DataElement = [],
	)
	{
		$fields = ['Name', 'Start', 'Size', 'Format', 'Required', 'Description', 'Value', 'DefaultValue'];

		foreach($DataElement as $key => $value)
		{
			if(in_array($key, $fields))
			{
				$func = 'set' . $key;
				call_user_func([$this, $func], $value);
			}
		}
	}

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
	
	public function setFormat($value)
	{
		$this->Format->setFormat($value);
	}
	
	public function setRequired($value)
	{
		$this->Required->setRequired($value);
	}
	
	public function setDescription(string $value)
	{
		$this->Description = trim((string) $value);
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

	public function getRawValue()
	{

	}

	public function getFormattedValue()
	{

	}



	public function setValidation(array $value)
	{
		$this->Validation = $value;
	}

	private function validate()
	{

	}

}
