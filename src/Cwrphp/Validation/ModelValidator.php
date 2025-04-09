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

use Respect\Validation\Validator;
use Cwrphp\Validation\ModelValidatorResult;


// "Validator" namespace taken by Respect\Validation\Validator
class ModelValidator
{
	// accessor for getFieldLevelValidationRules
	private $Model;

	// Add-ons
	private array $FieldLevelValidationRule_suppression_list = [];
	private array $FieldLevelValidationRule_addenda_list = [];

	// Results
	private $ModelValidatorResult_list;


	public function __construct($Model)
	{
		$this->Model = $Model;
	}


	// This returns only active rules
	private function getActiveFieldLevelValidationRules()
	{
		$ActiveFieldLevelValidationRules = $this->Model->getFieldLevelValidationRules();

		// Loop through suppression list indexes and kick out any indeces found
		foreach($this->FieldLevelValidationRule_suppression_list as $RuleNumber => $x)
		{
			if(array_key_exists($RuleNumber, $ActiveFieldLevelValidationRules))
			{
				unset($ActiveFieldLevelValidationRules[$RuleNumber]);
			}
		}

		// Add any new rules
		$ActiveFieldLevelValidationRules = array_merge($ActiveFieldLevelValidationRules, $this->FieldLevelValidationRule_addenda_list);

		return $ActiveFieldLevelValidationRules;
	}


	// validates all rules, returns an array of ModelValidatorResult objects
	public function validate()
	{
		$this->Model->applyStandardFieldLevelValidationRules();

		$this->ModelValidatorResult_list = [];
		foreach ($this->getActiveFieldLevelValidationRules() as $FieldLevelValidationRule)
		{
			$this->ModelValidatorResult_list[] = new ModelValidatorResult($FieldLevelValidationRule);
		}

		return $this->ModelValidatorResult_list;
	}


	public function addRuleNumberSuppression(int $RuleNumber)
	{
		if(isset($this->FieldLevelValidationRule_suppression_list[$RuleNumber]))
		{
			return false;
		}
		$this->FieldLevelValidationRule_suppression_list[$RuleNumber] = true;
		return true;
	}


	public function removeRuleNumberSuppression(int $RuleNumber)
	{
		if(isset($this->FieldLevelValidationRule_suppression_list[$RuleNumber]))
		{
			unset($this->FieldLevelValidationRule_suppression_list[$RuleNumber]);
			return true;
		}
		return false;
	}


	// Same as code from Model
	public function addFieldLevelValidationRule(int $RuleNumber = null, array $data = [])
	{
		if ($RuleNumber && array_key_exists($RuleNumber, $this->FieldLevelValidationRule_addenda_list)) {
			return false;
			//die('duplicate rule ' . $RuleNumber);
		}

		$data['RuleNumber'] = $RuleNumber;

		$this->FieldLevelValidationRule_addenda_list[$RuleNumber] = new FieldLevelValidationRule($this->Model, $data);
		return $this->FieldLevelValidationRule_addenda_list[$RuleNumber];
	}


	// are all rules valid? returns bool
	public function isValid()
	{
		if(!$this->ModelValidatorResult_list)
		{
			// no results yet? validate first
			$this->populateValidationResults();
		}

		$isValid = true;

		$FieldLevelValidationRules = $this->getActiveFieldLevelValidationRules();

		foreach ($this->ModelValidatorResult_list as $ModelValidatorResult)
		{
			if($ModelValidatorResult->getValidationResult() !== true)
			{
				return false;
			}
		}

		return true;

	}
}
