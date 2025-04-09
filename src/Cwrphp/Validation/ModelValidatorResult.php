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

class ModelValidatorResult
{
	private $FieldLevelValidationRule;
	private $ValidationResult;

	public function __construct(FieldLevelValidationRule $FieldLevelValidationRule)
	{
		$this->FieldLevelValidationRule = $FieldLevelValidationRule;
		$this->ValidationResult = $FieldLevelValidationRule->validate();
	}

	public function getFieldLevelValidationRule()
	{
		return $this->FieldLevelValidationRule;
	}

	public function getValidationResult()
	{
		return $this->ValidationResult;
	}
}
