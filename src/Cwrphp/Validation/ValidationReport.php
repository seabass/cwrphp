<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

/**
 * The outcome of validating a transmission, a transaction or a single record.
 */
final class ValidationReport implements \Countable, \IteratorAggregate, \JsonSerializable
{
	/**
	 * @var Violation[]
	 */
	private array $violations = [];
	/**
	 * @var Violation[]
	 */
	private array $unverifiable = [];
	private int $editsEvaluated = 0;

	public function add(Violation $violation): self
	{
		if ($violation->isUnverifiable()) {
			$this->unverifiable[] = $violation;
		} else {
			$this->violations[] = $violation;
		}
		return $this;
	}

	public function countEvaluated(int $n = 1): self
	{
		$this->editsEvaluated += $n;
		return $this;
	}

	public function merge(ValidationReport $other): self
	{
		foreach ($other->violations as $v) {
			$this->violations[] = $v;
		}
		foreach ($other->unverifiable as $v) {
			$this->unverifiable[] = $v;
		}
		$this->editsEvaluated += $other->editsEvaluated;
		return $this;
	}

	/**
	 * No violation at a rejecting level (ER, GR, TR, RR). FR violations are allowed.
	 */
	public function isValid(): bool
	{
		foreach ($this->violations as $v) {
			if ($v->isRejecting()) {
				return false;
			}
		}
		return true;
	}

	public function isClean(): bool
	{
		return $this->violations === [];
	}

	/**
	 * @return Violation[]
	 */
	public function getViolations(?string $level = null): array
	{
		if ($level === null) {
			return $this->violations;
		}
		return array_values(array_filter($this->violations, fn(Violation $v) => $v->getLevel() === $level));
	}

	/**
	 * @return Violation[] rejecting violations only (ER, GR, TR, RR)
	 */
	public function getRejections(): array
	{
		return array_values(array_filter($this->violations, fn(Violation $v) => $v->isRejecting()));
	}

	/**
	 * @return Violation[] FR violations (field replaced by default)
	 */
	public function getFieldRejections(): array
	{
		return $this->getViolations(Level::FR);
	}

	/**
	 * @return Violation[] edits that need external data to verify
	 */
	public function getUnverifiable(): array
	{
		return $this->unverifiable;
	}

	/**
	 * @return Violation[] violations whose subject is the given record/model
	 */
	public function forSubject($subject): array
	{
		return array_values(array_filter($this->violations, fn(Violation $v) => $v->getSubject() === $subject));
	}

	public function filter(callable $fn): array
	{
		return array_values(array_filter($this->violations, $fn));
	}

	public function getWorstLevel(): ?string
	{
		$worst = null;
		foreach ($this->violations as $v) {
			if ($worst === null || Level::severity($v->getLevel()) > Level::severity($worst)) {
				$worst = $v->getLevel();
			}
		}
		return $worst;
	}

	public function getEditsEvaluated(): int
	{
		return $this->editsEvaluated;
	}

	/**
	 * @return array<string, int> violations per level
	 */
	public function getCounts(): array
	{
		$counts = array_fill_keys(Level::ALL, 0);
		foreach ($this->violations as $v) {
			$counts[$v->getLevel()]++;
		}
		return $counts;
	}

	public function getSummary(): string
	{
		$parts = [];
		foreach ($this->getCounts() as $level => $n) {
			if ($n) {
				$parts[] = "{$n} {$level}";
			}
		}
		$summary = $this->isValid() ? 'VALID' : 'INVALID';
		$summary .= sprintf(' (%d edits evaluated', $this->editsEvaluated);
		if ($parts) {
			$summary .= ', ' . implode(', ', $parts);
		}
		if ($this->unverifiable) {
			$summary .= sprintf(', %d unverifiable', count($this->unverifiable));
		}
		return $summary . ')';
	}

	public function count(): int
	{
		return count($this->violations);
	}

	public function getIterator(): \ArrayIterator
	{
		return new \ArrayIterator($this->violations);
	}

	public function __toString(): string
	{
		$lines = [$this->getSummary()];
		foreach ($this->violations as $v) {
			$lines[] = (string) $v;
		}
		foreach ($this->unverifiable as $v) {
			$lines[] = '[??] ' . substr((string) $v, 5);
		}
		return implode(PHP_EOL, $lines);
	}

	public function jsonSerialize(): array
	{
		return [
			'valid' => $this->isValid(),
			'editsEvaluated' => $this->editsEvaluated,
			'counts' => $this->getCounts(),
			'violations' => $this->violations,
			'unverifiable' => $this->unverifiable,
		];
	}
}
