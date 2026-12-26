<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile;

use Cwrphp\Validation\Edit;

/**
 * One adjustment a society profile makes to the standard edits:
 *
 *   ProfileRule::suppress('OPU-F4', 'OPU-F5')          do not run these spec edits
 *   ProfileRule::add('SPU', Edit::field(...))          run an extra edit on every SPU ('*' = every record)
 *   ProfileRule::override('SPU-F13', Edit::field(13, ...))  replace a spec edit with the profile's version
 *   ProfileRule::default('SPU-F8', 'N')                change the value applied when an FR edit fails
 *
 * Each rule may be limited to a format/version range: ->forVersions(VersionRange::cwr(2.2)).
 */
final class ProfileRule
{
	public const SUPPRESS = 'suppress';
	public const ADD = 'add';
	public const OVERRIDE = 'override';
	public const DEFAULT = 'default';

	private string $kind;
	/**
	 * @var string[]
	 */
	private array $ids = [];
	private ?string $recordType = null;
	private ?Edit $edit = null;
	private $default = null;
	private VersionRange $versions;

	private function __construct(string $kind)
	{
		$this->kind = $kind;
		$this->versions = VersionRange::any();
	}

	public static function suppress(string ...$ids): self
	{
		$rule = new self(self::SUPPRESS);
		$rule->ids = $ids;
		return $rule;
	}

	public static function add(string $recordType, Edit $edit): self
	{
		$rule = new self(self::ADD);
		$rule->recordType = strtoupper($recordType);
		$rule->edit = $edit;
		return $rule;
	}

	/**
	 * Replace a spec edit: the original is suppressed and the given edit runs on its record type.
	 * The record type is taken from the id ("SPU-F13" -> SPU).
	 */
	public static function override(string $id, Edit $edit): self
	{
		$rule = new self(self::OVERRIDE);
		$rule->ids = [$id];
		$rule->recordType = strtoupper(explode('-', $id, 2)[0]);
		$rule->edit = $edit;
		return $rule;
	}

	public static function default(string $id, $value): self
	{
		$rule = new self(self::DEFAULT);
		$rule->ids = [$id];
		$rule->default = $value;
		return $rule;
	}

	public function forVersions(VersionRange $versions): self
	{
		$this->versions = $versions;
		return $this;
	}

	public function appliesTo(FormatVersion $fv): bool
	{
		return $this->versions->matches($fv);
	}

	public function getKind(): string
	{
		return $this->kind;
	}

	/**
	 * @return string[]
	 */
	public function getIds(): array
	{
		return $this->ids;
	}

	public function getRecordType(): ?string
	{
		return $this->recordType;
	}

	public function getEdit(): ?Edit
	{
		return $this->edit;
	}

	public function getDefault()
	{
		return $this->default;
	}

	public function getVersions(): VersionRange
	{
		return $this->versions;
	}
}
