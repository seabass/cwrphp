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

use Respect\Validation\Validatable;

/**
 * Convenience facade for validating a single model (record) with its field and record
 * level edits. For whole files use TransmissionValidator.
 *
 *   $results = $record->getValidator()->validate();   // ModelValidatorResult[] (one per edit)
 *   $record->getValidator()->isValid();
 *   $record->getValidator()->addRuleNumberSuppression('5');        // by number or id ("HDR-F5")
 *   $record->getValidator()->addFieldLevelValidationRule(999, [...]); // custom Respect rule
 */
class ModelValidator
{
	private $Model;
	private ValidationContext $context;
	private TransmissionValidator $validator;

	/**
	 * @var ModelValidatorResult[]|null
	 */
	private ?array $results = null;
	private ?ValidationReport $report = null;

	public function __construct($Model, ?ValidationContext $context = null)
	{
		$this->Model = $Model;
		$this->context = $context ?? new ValidationContext();
		$this->validator = new TransmissionValidator();
	}

	public function getContext(): ValidationContext
	{
		return $this->context;
	}

	public function setContext(ValidationContext $context): self
	{
		$this->context = $context;
		$this->results = null;
		return $this;
	}

	/**
	 * Evaluate every applicable edit. Returns one result per edit, passed or failed.
	 *
	 * @return ModelValidatorResult[]
	 */
	public function validate(): array
	{
		$this->report = new ValidationReport();
		$this->results = [];

		foreach ($this->validator->editsFor($this->Model, $this->context) as $edit) {
			if ($this->context->isSuppressed($edit) || !$edit->appliesTo($this->Model, $this->context)) {
				continue;
			}
			$this->report->countEvaluated();
			$violation = $edit->evaluate($this->Model, $this->context);
			if ($violation) {
				$this->report->add($violation);
			}
			$this->results[] = new ModelValidatorResult(new FieldLevelValidationRule($this->Model, $edit), $violation);
		}

		return $this->results;
	}

	public function getReport(): ValidationReport
	{
		if ($this->report === null) {
			$this->validate();
		}
		return $this->report;
	}

	/**
	 * No rejecting violation (ER/GR/TR/RR).
	 */
	public function isValid(): bool
	{
		return $this->getReport()->isValid();
	}

	// --- suppression (by edit number "5" or full id "HDR-F5")

	public function addRuleNumberSuppression(string $RuleNumber): bool
	{
		$this->context->suppress($RuleNumber);
		$this->results = null;
		$this->report = null;
		return true;
	}

	public function removeRuleNumberSuppression(string $RuleNumber): bool
	{
		$this->context->unsuppress($RuleNumber);
		$this->results = null;
		$this->report = null;
		return true;
	}

	// --- custom rules

	/**
	 * Add a custom field level rule.
	 *
	 * @param array{FieldName: string, ErrorLevel?: string, Description?: string, Rules?: Validatable} $data
	 */
	public function addFieldLevelValidationRule($RuleNumber, array $data = []): Edit
	{
		$edit = Edit::field($RuleNumber ?? 'X', $data['FieldName'])
			->level($data['ErrorLevel'] ?? Level::TR)
			->describe($data['Description'] ?? '');
		if (isset($data['Rules']) && $data['Rules'] instanceof Validatable) {
			$edit->rule($data['Rules']);
		}
		if (isset($data['Check']) && is_callable($data['Check'])) {
			$edit->check($data['Check']);
		}
		$this->addEdit($edit);
		return $edit;
	}

	public function addEdit(Edit $edit): self
	{
		$this->context->addEdit($this->Model->getRecordType(), $edit);
		$this->results = null;
		$this->report = null;
		return $this;
	}
}
