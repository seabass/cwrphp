<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile;

/**
 * The exchange format and version of the file being validated, e.g. CWR 2.2 revision 1.
 * Formats are "CWR" today; "CRD" (Common Royalty Distribution) will follow.
 */
final class FormatVersion
{
	public const CWR = 'CWR';
	public const CRD = 'CRD';

	private string $format;
	private ?float $version;
	private ?int $revision;

	public function __construct(string $format = self::CWR, ?float $version = null, ?int $revision = null)
	{
		$this->format = strtoupper($format);
		$this->version = $version;
		$this->revision = $revision;
	}

	public static function cwr(?float $version, ?int $revision = null): self
	{
		return new self(self::CWR, $version, $revision);
	}

	public function getFormat(): string
	{
		return $this->format;
	}

	/**
	 * 2.1, 2.2 ... or null when the file does not say
	 */
	public function getVersion(): ?float
	{
		return $this->version;
	}

	/**
	 * Revision within the version, or null when unknown (2.1 files carry none)
	 */
	public function getRevision(): ?int
	{
		return $this->revision;
	}

	public function __toString(): string
	{
		$s = $this->format;
		if ($this->version !== null) {
			$s .= ' ' . number_format($this->version, 1);
		}
		if ($this->revision !== null) {
			$s .= ' Rev ' . $this->revision;
		}
		return $s;
	}
}
