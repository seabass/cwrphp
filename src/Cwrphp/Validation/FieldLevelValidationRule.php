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
use \Cwrphp\Data\RequiredData;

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
	public function getFormattedValue()
	{
		// We pull data from the provided model constructor -> Data -> Content -> Field -> Formatted value
		try{
			return $this->Record->__getContentFormattedValue($this->FieldName);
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
		// IMPORTANT: FieldLevalValidation uses the internally stored value, not the formatted field

		$FormattedValue = $this->getFormattedValue();

		// We run validation for provided Rules
		$Value_Validation_result = $this->Rules->validate($FormattedValue);

		// If the field is required, we ensure it's non-zero
		$Required_validation_result = true;
		if($this->Record->__getContentRequiredValue($this->FieldName) == RequiredData::REQUIRED_TYPE_MANDATORY)
		{
			// Required, cannot be blank.
			// Chain rules together
			return (new Rules\AllOf(
				$this->Rules,
				new Rules\notBlank(),
				//new Rules\notOptional(),
			))->validate($FormattedValue);
		} else {

			// If there's a value, validate it.
			// If it's blank, return true
			return (new Rules\AnyOf(
				$this->Rules,
				new Rules\Equals(""),
				//new Rules\notOptional(),
			))->validate($FormattedValue);
		}


	}



	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setRuleNumber($value)
	{
		$this->RuleNumber = $value;
	}
	public function setFieldName($value)
	{
		$this->FieldName = $value;
	}
	public function setRules($value)
	{
		$this->Rules = $value;
	}
	public function setErrorLevel($value)
	{
		$this->ErrorLevel = $value;
	}
	public function setDescription($value)
	{
		$this->Description = $value;
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getRecord()
	{
		return $this->Record;
	}
	public function getRuleNumber()
	{
		return $this->RuleNumber;
	}
	public function getFieldName()
	{
		return $this->FieldName;
	}
	public function getRules()
	{
		return $this->Rules;
	}
	public function getErrorLevel()
	{
		return $this->ErrorLevel;
	}
	public function getDescription()
	{
		return $this->Description;
	}
}
