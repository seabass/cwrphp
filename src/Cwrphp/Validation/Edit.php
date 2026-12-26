<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

use Cwrphp\Data\DataElement;
use Cwrphp\Exception\InvalidArgumentException;
use Respect\Validation\Validatable;

/**
 * One numbered edit from the CWR specification, expressed declaratively.
 *
 *   Edit::field(13, 'PROwnershipShare')->tr()
 *       ->describe('PR Ownership Share must be between 00000 and 05000')
 *       ->mustBeBetween(0, 5000)
 *
 *   Edit::record(4)->tr()
 *       ->when(fn($r) => $r->getRecordType() === 'SPU')
 *       ->check(fn($r) => !$r->field('PublisherName')->isEmpty())
 *
 *   Edit::transaction(9)->tr()->check(fn($tg, $ctx) => ...)
 *
 *   Edit::field(10, 'PublisherIPINameNumber')->fr()->external('IPI database')
 *   Edit::record(34)->tr()->societies(Society::GEMA)->...
 *
 * The record type is bound when the edit is collected from a record, giving stable ids
 * such as "SPU-F13" (record type, scope letter, edit number).
 *
 * Checks receive ($subject, ValidationContext) and return true/null to pass, false to fail
 * with the edit's description, or a string to fail with a specific message. Field helpers
 * (mustBe*) follow the spec's "if entered" convention: an empty field passes unless the
 * helper is mustBeEntered().
 */
final class Edit
{
	private string $scope;
	private $number;
	private ?string $fieldKey;
	private string $level = Level::TR;
	private string $description = '';
	private ?string $recordType = null;
	/**
	 * @var int[]
	 */
	private array $societies = [];
	private ?string $external = null;
	private $default = null;
	private bool $hasDefault = false;
	private $when = null;
	/**
	 * @var callable[]
	 */
	private array $checks = [];
	private ?Validatable $rule = null;
	/**
	 * Format version that introduced the field/edit; skipped for older files
	 */
	private ?float $since = null;
	/**
	 * Last format version the edit applies to; skipped for newer files
	 */
	private ?float $until = null;
	/**
	 * First revision (of the file's version) the edit applies to; files of an older or unknown revision skip it
	 */
	private ?int $sinceRevision = null;
	/**
	 * Last revision the edit applies to; files of a newer revision skip it (unknown revisions keep it)
	 */
	private ?int $untilRevision = null;
	/**
	 * Origin of a non-spec edit (society profile name); prefixes the id
	 */
	private ?string $source = null;

	private function __construct(string $scope, $number, ?string $fieldKey = null)
	{
		$this->scope = $scope;
		$this->number = is_float($number) ? rtrim(rtrim(sprintf('%.2f', $number), '0'), '.') : (string) $number;
		$this->fieldKey = $fieldKey;
	}

	// --- constructors

	public static function field($number, string $fieldKey): self
	{
		return new self(Scope::FIELD, $number, $fieldKey);
	}

	public static function record($number): self
	{
		return new self(Scope::RECORD, $number);
	}

	public static function transaction($number): self
	{
		return new self(Scope::TRANSACTION, $number);
	}

	public static function group($number): self
	{
		return new self(Scope::GROUP, $number);
	}

	public static function file($number): self
	{
		return new self(Scope::FILE, $number);
	}

	// --- configuration

	public function level(string $level): self
	{
		if (!in_array($level, Level::ALL, true)) {
			throw new InvalidArgumentException("Unknown edit level [{$level}]");
		}
		$this->level = $level;
		return $this;
	}
	public function er(): self
	{
		return $this->level(Level::ER);
	}
	public function gr(): self
	{
		return $this->level(Level::GR);
	}
	public function tr(): self
	{
		return $this->level(Level::TR);
	}
	public function rr(): self
	{
		return $this->level(Level::RR);
	}
	public function fr(): self
	{
		return $this->level(Level::FR);
	}

	public function describe(string $description): self
	{
		$this->description = $description;
		return $this;
	}

	/**
	 * Precondition: the edit only applies when this returns true.
	 */
	public function when(callable $when): self
	{
		$this->when = $when;
		return $this;
	}

	/**
	 * Add a check: fn($subject, ValidationContext $ctx): bool|string|null
	 */
	public function check(callable $check): self
	{
		$this->checks[] = $check;
		return $this;
	}

	/**
	 * A Respect\Validation rule applied to the field's trimmed on-file text (field edits only).
	 */
	public function rule(Validatable $rule): self
	{
		$this->rule = $rule;
		return $this;
	}

	/**
	 * Restrict the edit to files received by these societies (CISAC codes or Society::* lists).
	 */
	public function societies(...$codes): self
	{
		foreach ($codes as $code) {
			foreach ((array) $code as $c) {
				$c = Society::code($c);
				if ($c !== null) {
					$this->societies[] = $c;
				}
			}
		}
		$this->societies = array_values(array_unique($this->societies));
		return $this;
	}

	/**
	 * The edit needs data the library does not have (IPI database, agreements on file at the society...).
	 */
	public function external(string $source): self
	{
		$this->external = $source;
		return $this;
	}

	/**
	 * Default applied by the receiver when an FR edit fails ("FR - default to spaces").
	 */
	public function default($value): self
	{
		$this->default = $value;
		$this->hasDefault = true;
		return $this;
	}

	/**
	 * The edit (or its field) only exists from this CWR version on; older files skip it.
	 */
	public function since(float $version): self
	{
		$this->since = $version;
		return $this;
	}

	public function getSince(): ?float
	{
		return $this->since;
	}

	/**
	 * The edit applies up to and including this format version; newer files skip it.
	 */
	public function until(float $version): self
	{
		$this->until = $version;
		return $this;
	}

	public function getUntil(): ?float
	{
		return $this->until;
	}

	/**
	 * The edit was introduced by this revision of the file's version (e.g. CWR 2.2 Rev3). Files of
	 * an older revision, or that declare none, skip it.
	 */
	public function sinceRevision(int $revision): self
	{
		$this->sinceRevision = $revision;
		return $this;
	}

	public function getSinceRevision(): ?int
	{
		return $this->sinceRevision;
	}

	/**
	 * The edit was removed or replaced after this revision. Files of a newer revision skip it;
	 * files that declare no revision keep it.
	 */
	public function untilRevision(int $revision): self
	{
		$this->untilRevision = $revision;
		return $this;
	}

	public function getUntilRevision(): ?int
	{
		return $this->untilRevision;
	}

	/**
	 * Mark the edit as coming from a society profile or house rule; the id becomes "SOURCE:TYPE-Fn".
	 */
	public function source(string $source): self
	{
		$clone = clone $this;
		$clone->source = $source;
		return $clone;
	}

	public function getSource(): ?string
	{
		return $this->source;
	}

	/**
	 * A copy of this edit with another FR default.
	 */
	public function withDefault($value): self
	{
		$clone = clone $this;
		$clone->default = $value;
		$clone->hasDefault = true;
		return $clone;
	}

	/**
	 * Bind to the record type the edit was collected from. Returns a bound clone.
	 */
	public function forRecordType(string $recordType): self
	{
		if ($this->recordType === $recordType) {
			return $this;
		}
		$clone = clone $this;
		$clone->recordType = $recordType;
		return $clone;
	}

	// --- field helpers (all pass on an empty field except mustBeEntered)

	public function mustBeEntered(): self
	{
		return $this->check(fn($r) => !$this->element($r)->isEmpty());
	}

	public function mustBeBlank(): self
	{
		return $this->check(fn($r) => $this->element($r)->isEmpty());
	}

	public function mustMatchLookup(): self
	{
		return $this->check(function ($r) {
			$e = $this->element($r);
			return $e->isEmpty() || $e->lookupMatches() !== false;
		});
	}

	public function mustBeIn(array $values): self
	{
		$allowed = array_map('strval', $values);
		return $this->check(function ($r) use ($allowed) {
			$e = $this->element($r);
			return $e->isEmpty() || in_array(self::scalar($e->getRawValue()), $allowed, true);
		});
	}

	public function mustNotBeIn(array $values): self
	{
		$denied = array_map('strval', $values);
		return $this->check(function ($r) use ($denied) {
			$e = $this->element($r);
			return $e->isEmpty() || !in_array(self::scalar($e->getRawValue()), $denied, true);
		});
	}

	public function mustBeNumeric(): self
	{
		return $this->check(function ($r) {
			$e = $this->element($r);
			return $e->isEmpty() || is_int($e->getRawValue());
		});
	}

	public function mustBeBetween(int $min, int $max): self
	{
		return $this->check(function ($r) use ($min, $max) {
			$e = $this->element($r);
			if ($e->isEmpty()) {
				return true;
			}
			$v = $e->getRawValue();
			return is_int($v) && $v >= $min && $v <= $max;
		});
	}

	public function mustBeValidDate(): self
	{
		return $this->check(function ($r) {
			$e = $this->element($r);
			return $e->isEmpty() || $e->getRawValue() instanceof \DateTimeInterface;
		});
	}

	public function mustBeValidTime(): self
	{
		return $this->check(function ($r) {
			$e = $this->element($r);
			return $e->isEmpty() || is_int($e->getRawValue());
		});
	}

	/**
	 * @param mixed|callable $expected a value, or fn($subject, $ctx) returning the expected value
	 */
	public function mustEqual($expected): self
	{
		return $this->check(function ($r, $ctx) use ($expected) {
			$e = $this->element($r);
			$want = is_callable($expected) ? $expected($r, $ctx) : $expected;
			return self::scalar($e->getRawValue()) === self::scalar($want);
		});
	}

	// --- getters

	public function getId(): string
	{
		return ($this->source !== null ? $this->source . ':' : '') . ($this->recordType ?? '???') . '-' . $this->scope . $this->number;
	}

	/**
	 * The id without the source prefix ("SPU-F13").
	 */
	public function getSpecId(): string
	{
		return ($this->recordType ?? '???') . '-' . $this->scope . $this->number;
	}
	public function getScope(): string
	{
		return $this->scope;
	}
	public function getNumber(): string
	{
		return $this->number;
	}
	public function getFieldKey(): ?string
	{
		return $this->fieldKey;
	}
	public function getLevel(): string
	{
		return $this->level;
	}
	public function getDescription(): string
	{
		return $this->description;
	}
	public function getRecordType(): ?string
	{
		return $this->recordType;
	}
	/**
	 * @return int[]
	 */
	public function getSocieties(): array
	{
		return $this->societies;
	}
	public function isSocietySpecific(): bool
	{
		return $this->societies !== [];
	}
	public function isExternal(): bool
	{
		return $this->external !== null;
	}
	public function getExternalSource(): ?string
	{
		return $this->external;
	}
	public function hasDefault(): bool
	{
		return $this->hasDefault;
	}
	public function getDefault()
	{
		return $this->default;
	}

	// --- evaluation

	/**
	 * Whether the edit applies to this subject in this context (society, precondition).
	 */
	public function appliesTo($subject, ValidationContext $ctx): bool
	{
		if ($this->societies && !$ctx->isReceiving($this->societies)) {
			return false;
		}
		if ($this->since !== null && $ctx->getFileVersion() !== null && $ctx->getFileVersion() < $this->since - 0.001) {
			return false;
		}
		if ($this->until !== null && $ctx->getFileVersion() !== null && $ctx->getFileVersion() > $this->until + 0.001) {
			return false;
		}
		if ($this->sinceRevision !== null && ($ctx->getFileRevision() === null || $ctx->getFileRevision() < $this->sinceRevision)) {
			return false;
		}
		if ($this->untilRevision !== null && $ctx->getFileRevision() !== null && $ctx->getFileRevision() > $this->untilRevision) {
			return false;
		}
		if ($this->when !== null && !($this->when)($subject, $ctx)) {
			return false;
		}
		return true;
	}

	/**
	 * @return Violation|null null when the edit passes or does not apply
	 */
	public function evaluate($subject, ValidationContext $ctx): ?Violation
	{
		if (!$this->appliesTo($subject, $ctx)) {
			return null;
		}

		$value = null;
		if ($this->fieldKey !== null && method_exists($subject, 'field')) {
			$element = $subject->field($this->fieldKey);
			if ($element) {
				$value = trim($element->getFormattedValue());
			}
		}

		if ($this->external !== null) {
			if (!$ctx->shouldReportUnverifiable()) {
				return null;
			}
			return new Violation($this, $subject, $this->description . ' [cannot be verified locally: ' . $this->external . ']', Violation::KIND_UNVERIFIABLE, $value);
		}

		foreach ($this->checks as $check) {
			$result = $check($subject, $ctx);
			if ($result === false) {
				return new Violation($this, $subject, $this->description, Violation::KIND_VIOLATION, $value);
			}
			if (is_string($result) && $result !== '') {
				return new Violation($this, $subject, $result, Violation::KIND_VIOLATION, $value);
			}
		}

		if ($this->rule !== null && $this->fieldKey !== null) {
			$text = $value ?? '';
			if (!$this->rule->validate($text)) {
				return new Violation($this, $subject, $this->description, Violation::KIND_VIOLATION, $value);
			}
		}

		return null;
	}

	// --- internals

	private function element($subject): DataElement
	{
		if ($this->fieldKey === null) {
			throw new InvalidArgumentException("Edit {$this->getId()} has no field; use check() for record edits");
		}
		$element = method_exists($subject, 'field') ? $subject->field($this->fieldKey) : null;
		if (!$element) {
			throw new InvalidArgumentException("Edit {$this->getId()}: field [{$this->fieldKey}] does not exist on " . get_class($subject));
		}
		return $element;
	}

	private static function scalar($v): string
	{
		if ($v instanceof \DateTimeInterface) {
			return $v->format('Ymd');
		}
		if ($v === true) {
			return 'Y';
		}
		if ($v === false) {
			return 'N';
		}
		return $v === null ? '' : (string) $v;
	}
}
