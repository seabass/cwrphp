<?php

declare(strict_types=1);

namespace Cwrphp\Converter;

/**
 * Outcome of a CWR version conversion: the converted transmission plus everything that
 * could not be carried over one to one.
 */
final class ConversionResult
{
	private $transmission;
	private float $sourceVersion;
	private float $targetVersion;
	/**
	 * @var string[] human readable notes, in file order
	 */
	private array $notes = [];
	/**
	 * @var array<string, int> record type => number of records dropped
	 */
	private array $droppedRecords = [];
	/**
	 * @var array<string, int> "TYPE.Field" => number of non-empty fields dropped
	 */
	private array $droppedFields = [];
	/**
	 * @var array<string, int> "TYPE.Field" => number of values derived from other fields
	 */
	private array $derivedFields = [];
	private ?string $suggestedFilename = null;

	public function __construct($transmission, float $sourceVersion, float $targetVersion)
	{
		$this->transmission = $transmission;
		$this->sourceVersion = $sourceVersion;
		$this->targetVersion = $targetVersion;
	}

	/**
	 * @return \Cwrphp\Model\CWR21\Structure\Transmission|\Cwrphp\Model\CWR22\Structure\Transmission
	 */
	public function getTransmission()
	{
		return $this->transmission;
	}

	public function getSourceVersion(): float
	{
		return $this->sourceVersion;
	}

	public function getTargetVersion(): float
	{
		return $this->targetVersion;
	}

	/**
	 * The converted file text.
	 */
	public function getFormattedText(): string
	{
		return $this->transmission->getFormattedText();
	}

	/**
	 * @return string[]
	 */
	public function getNotes(): array
	{
		return $this->notes;
	}

	/**
	 * @return array<string, int>
	 */
	public function getDroppedRecords(): array
	{
		return $this->droppedRecords;
	}

	/**
	 * @return array<string, int>
	 */
	public function getDroppedFields(): array
	{
		return $this->droppedFields;
	}

	/**
	 * @return array<string, int>
	 */
	public function getDerivedFields(): array
	{
		return $this->derivedFields;
	}

	/**
	 * True when every record and every non-empty field made it into the target version.
	 */
	public function isLossless(): bool
	{
		return $this->droppedRecords === [] && $this->droppedFields === [];
	}

	public function getSuggestedFilename(): ?string
	{
		return $this->suggestedFilename;
	}

	public function setSuggestedFilename(?string $filename): self
	{
		$this->suggestedFilename = $filename;
		return $this;
	}

	public function getSummary(): string
	{
		$parts = [sprintf('CWR %.1f -> %.1f', $this->sourceVersion, $this->targetVersion)];
		foreach ($this->droppedRecords as $type => $n) {
			$parts[] = sprintf('%d %s record%s dropped', $n, $type, $n === 1 ? '' : 's');
		}
		foreach ($this->droppedFields as $key => $n) {
			$parts[] = sprintf('%d %s value%s dropped', $n, $key, $n === 1 ? '' : 's');
		}
		foreach ($this->derivedFields as $key => $n) {
			$parts[] = sprintf('%d %s value%s derived', $n, $key, $n === 1 ? '' : 's');
		}
		return implode(', ', $parts) . ($this->isLossless() ? ' (lossless)' : '');
	}

	public function __toString(): string
	{
		return $this->getSummary() . ($this->notes ? PHP_EOL . '  ' . implode(PHP_EOL . '  ', $this->notes) : '');
	}

	// --- recording (used by the converter)

	public function note(string $note): void
	{
		$this->notes[] = $note;
	}

	public function recordDropped(string $type, string $note): void
	{
		$this->droppedRecords[$type] = ($this->droppedRecords[$type] ?? 0) + 1;
		$this->notes[] = $note;
	}

	public function fieldDropped(string $type, string $field, string $note): void
	{
		$key = $type . '.' . $field;
		$this->droppedFields[$key] = ($this->droppedFields[$key] ?? 0) + 1;
		$this->notes[] = $note;
	}

	public function derived(string $type, string $field): void
	{
		$key = $type . '.' . $field;
		$this->derivedFields[$key] = ($this->derivedFields[$key] ?? 0) + 1;
	}
}
