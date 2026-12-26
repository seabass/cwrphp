<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile;

/**
 * A set of format versions a rule applies to (or a receiver accepts).
 *
 *   VersionRange::any()                         everything
 *   VersionRange::cwr()                         any CWR version
 *   VersionRange::cwr(2.2)                      CWR 2.2, any revision
 *   VersionRange::cwr(2.2)->revisions(1, 2)     CWR 2.2 revisions 1 and 2 only
 *   VersionRange::cwr()->from(2.1)->to(2.2)     CWR 2.1 up to 2.2 inclusive
 *   VersionRange::crd()                         any CRD version
 *
 * Files whose version or revision is unknown match any version/revision constraint,
 * so that rules are not silently skipped on files that lack the fields.
 */
final class VersionRange
{
	private ?string $format = null;
	private ?float $exact = null;
	private ?float $from = null;
	private ?float $to = null;
	/**
	 * @var int[]
	 */
	private array $revisions = [];

	public static function any(): self
	{
		return new self();
	}

	public static function format(string $format, ?float $version = null): self
	{
		$range = new self();
		$range->format = strtoupper($format);
		$range->exact = $version;
		return $range;
	}

	public static function cwr(?float $version = null): self
	{
		return self::format(FormatVersion::CWR, $version);
	}

	public static function crd(?float $version = null): self
	{
		return self::format(FormatVersion::CRD, $version);
	}

	public function from(float $version): self
	{
		$this->from = $version;
		return $this;
	}

	public function to(float $version): self
	{
		$this->to = $version;
		return $this;
	}

	public function revisions(int ...$revisions): self
	{
		$this->revisions = $revisions;
		return $this;
	}

	public function matches(FormatVersion $fv): bool
	{
		if ($this->format !== null && $this->format !== $fv->getFormat()) {
			return false;
		}
		$v = $fv->getVersion();
		if ($v !== null) {
			if ($this->exact !== null && abs($v - $this->exact) > 0.001) {
				return false;
			}
			if ($this->from !== null && $v < $this->from - 0.001) {
				return false;
			}
			if ($this->to !== null && $v > $this->to + 0.001) {
				return false;
			}
		}
		if ($this->revisions && $fv->getRevision() !== null && !in_array($fv->getRevision(), $this->revisions, true)) {
			return false;
		}
		return true;
	}

	public function __toString(): string
	{
		$s = $this->format ?? 'any format';
		if ($this->exact !== null) {
			$s .= ' ' . number_format($this->exact, 1);
		} elseif ($this->from !== null || $this->to !== null) {
			$s .= ' ' . ($this->from !== null ? number_format($this->from, 1) : '') . '-' . ($this->to !== null ? number_format($this->to, 1) : '');
		}
		if ($this->revisions) {
			$s .= ' Rev ' . implode('/', $this->revisions);
		}
		return $s;
	}
}
