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
use Cwrphp\Data\DataElement;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Respect\Validation\Validator as Validator;
use Respect\Validation\Rules;
use Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\ValidationException;
use Respect\Validation\Exceptions\NestedValidationException;

class FieldLevelValidationRule
{
	private $Record;

	protected string $RecordType;
	protected string $RuleNumber;
	protected string$FieldName;
	protected mixed $Rules;
	protected string $ErrorLevel;
	protected string $Description;

	protected bool $IsEnabled;
	protected $EnabledQualifier;

	public const DefaultEnabledQualifier = "Enabled by Default";


	public function __construct(
		mixed $Record,
		array $data,
	) {
		//parent::__construct('HDR');
		$this->Record = $Record;


		// Defaults
		$this->RecordType = $Record->__getFieldRawValue('RecordType');


		// Parse data
		$fields = ['RuleNumber', 'FieldName', 'Rules', 'ErrorLevel', 'Description'];

		foreach ($data as $key => $value) {
			if (in_array($key, $fields)) {
				$func = 'set' . $key;
				if ($value) {
					call_user_func([$this, $func], $value);
				}
			}
		}

		// Enabled by default
		$this->IsEnabled = true;
		$this->EnabledQualifier = self::DefaultEnabledQualifier;
	}


	/**
	 * ==============================================
	 * DATA ACCESSOR
	 * ==============================================
	 */
	public function getFormattedValue()
	{
		// We pull data from the provided model constructor -> Data -> Content -> Field -> Formatted value
		try {
			return $this->Record->__getFieldFormattedValue($this->FieldName);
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
		// IMPORTANT: FieldLevelValidation uses the internally stored value, not the formatted field

		$FormattedValue = $this->getFormattedValue();

		// We trim whitespace
		//$FormattedValue = trim($FormattedValue);


		// We run validation for provided Rules
		//$result = $this->Rules->validate($FormattedValue);
		//var_dump($result);

		$ValidationResult = true;
		$ValidationResultMessages = [];

		try {
			if ($this->Record->__getFieldRequiredValue($this->FieldName) == RequiredData::REQUIRED_TYPE_MANDATORY) {
				// Required, cannot be blank.
				// Chain rules together
				(new Rules\AllOf(
					$this->Rules,
					new Rules\notBlank(),
					//new Rules\notOptional(),
				))->assert($FormattedValue);
			} else {
				// If there's a value, validate it.
				// If it's blank, return true
				(new Rules\AnyOf(
					$this->Rules,
					new Rules\Equals(""),
					//new Rules\notOptional(),
				))->assert($FormattedValue);
			}
		} catch(NestedValidationException $exception) {
			$ValidationResult = false;
			$ValidationResultMessages = $exception->getFullMessage();
		}
		return [$ValidationResult, $ValidationResultMessages];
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
