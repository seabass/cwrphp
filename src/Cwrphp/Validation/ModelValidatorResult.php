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

/**
 * The outcome of one edit against one record (pass or fail).
 */
class ModelValidatorResult
{
	private FieldLevelValidationRule $FieldLevelValidationRule;
	private ?Violation $violation;

	public function __construct(FieldLevelValidationRule $FieldLevelValidationRule, ?Violation $violation = null)
	{
		$this->FieldLevelValidationRule = $FieldLevelValidationRule;
		$this->violation = $violation;
	}

	public function getFieldLevelValidationRule(): FieldLevelValidationRule
	{
		return $this->FieldLevelValidationRule;
	}

	public function getViolation(): ?Violation
	{
		return $this->violation;
	}

	/**
	 * True when the edit passed (unverifiable edits count as passed).
	 */
	public function getValidationResult(): bool
	{
		return $this->violation === null || $this->violation->isUnverifiable();
	}

	public function isUnverifiable(): bool
	{
		return $this->violation !== null && $this->violation->isUnverifiable();
	}

	public function getValidationResultMessages(): string
	{
		return $this->violation ? $this->violation->getMessage() : '';
	}
}
