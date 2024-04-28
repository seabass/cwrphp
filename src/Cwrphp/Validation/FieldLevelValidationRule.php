<?php

/**
 * This file is part of the Cwrphp package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Validation;

use Cwr;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Data\FormatData;

use Respect\Validation\Validator as Validator;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;

use Respect\Validation\Exceptions\ValidationException;
use Respect\Validation\Exceptions\NestedValidationException;

class FieldLevelValidationRule
{

	private $Record;

	private $RecordType;
	private $RuleNumber;
	private $FieldName;
	private $Rules;
	private $ErrorLevel;
	private $Description;


	public function __construct(
		mixed $Record,
		array $data,
	) {
		//parent::__construct('HDR');
		$this->Record = $Record;


		// Defaults
		$this->RecordType = $Record->RecordType;

		
		// Parse data
		$fields = ['RuleNumber', 'FieldName', 'Rules', 'ErrorLevel', 'Description'];

		foreach($data as $key => $value)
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
	 * DATA ACCESSOR
	 * ==============================================
	 */
	private function getValue()
	{
		// We pull data from the provided model constructor -> Data -> Content -> Field -> formatted value
		try{
			return $this->Record->_data['Content']->__getContentFormattedValue();
		} catch (Exception $e) {

		}

	}

	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	public function validate()
	{
		return $this->Rules->validate($this->getValue());

		// TODO: error if field is required, warning if optional

		/*
		try {
			$this->Rules->assert($this->getValue());
		} catch(NestedValidationException $exception) {
			return $this->Description;
				$exception->getMessages([
					'alnum' => '{{name}} must contain only letters and digits',
				])
		}
		*/

	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	private function setRuleNumber($value)
	{
		$this->RuleNumber = $value;
	}
	private function setFieldName($value)
	{
		$this->FieldName = $value;
	}
	private function setRules($value)
	{
		$this->Rules = $value;
	}
	private function setErrorLevel($value)
	{
		$this->ErrorLevel = $value;
	}
	private function setDescription($value)
	{
		$this->Description = $value;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	private function getRuleNumber()
	{
		return $this->RuleNumber;
	}
	private function getFieldName()
	{
		return $this->FieldName;
	}
	private function getRules()
	{
		return $this->Rules;
	}
	private function getErrorLevel()
	{
		return $this->ErrorLevel;
	}
	private function getDescription()
	{
		return $this->Description;
	}
}
