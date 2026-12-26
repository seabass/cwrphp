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
 * Read-only view of an Edit bound to a record, kept for the ModelValidator API.
 */
class FieldLevelValidationRule
{
	private $Record;
	private Edit $edit;

	public function __construct($Record, Edit $edit)
	{
		$this->Record = $Record;
		$this->edit = $edit;
	}

	public function getEdit(): Edit
	{
		return $this->edit;
	}

	public function getRecord()
	{
		return $this->Record;
	}

	public function getRuleNumber(): string
	{
		return $this->edit->getNumber();
	}

	public function getId(): string
	{
		return $this->edit->getId();
	}

	public function getFieldName(): ?string
	{
		return $this->edit->getFieldKey();
	}

	public function getErrorLevel(): string
	{
		return $this->edit->getLevel();
	}

	public function getDescription(): string
	{
		return $this->edit->getDescription();
	}

	/**
	 * The field's on-file text, trimmed; null for record level edits.
	 */
	public function getFormattedValue(): ?string
	{
		$key = $this->edit->getFieldKey();
		if ($key === null) {
			return null;
		}
		$field = $this->Record->field($key);
		return $field ? trim($field->getFormattedValue()) : null;
	}

	/**
	 * @return array{0: bool, 1: string[]}
	 */
	public function validate(?ValidationContext $ctx = null): array
	{
		$violation = $this->edit->evaluate($this->Record, $ctx ?? new ValidationContext());
		return [$violation === null, $violation ? [$violation->getMessage()] : []];
	}
}
