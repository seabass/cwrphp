<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

/**
 * Everything an edit may need beyond its own subject: which society will receive the
 * file (activates society-specific edits), the whole transmission (cross-record edits),
 * suppressed edits and user-added edits.
 */
final class ValidationContext
{
	/** @var int[] CISAC society codes the file is being validated for */
	private array $receivingSocieties = [];

	private $transmission = null;

	/** @var array<string, true> suppressed edit ids ("SPU-F13") or bare numbers ("13") */
	private array $suppressed = [];

	/** @var array<string, Edit[]> extra edits per record type ("*" = every record) */
	private array $extraEdits = [];

	/** Report edits that cannot be verified locally (IPI database, agreements on file, ...) */
	private bool $reportUnverifiable = true;

	/** Evaluate society-specific edits for all societies, regardless of receiver */
	private bool $allSocieties = false;

	/** CWR version of the file being validated (2.1, 2.2); null = unknown, all edits apply */
	private ?float $fileVersion = null;

	public static function forTransmission($transmission): self
	{
		$ctx = new self();
		$ctx->transmission = $transmission;
		$ctx->fileVersion = self::detectFileVersion($transmission);
		if (method_exists($transmission, 'getReceiverSocietyCode')) {
			$code = Society::code($transmission->getReceiverSocietyCode());
			if ($code !== null) {
				$ctx->receivingSocieties = [$code];
			}
		}
		return $ctx;
	}

	public function setTransmission($transmission): self
	{
		$this->transmission = $transmission;
		if ($this->fileVersion === null) {
			$this->fileVersion = self::detectFileVersion($transmission);
		}
		return $this;
	}

	public function getTransmission()
	{
		return $this->transmission;
	}

	public function setFileVersion(?float $version): self
	{
		$this->fileVersion = $version;
		return $this;
	}

	public function getFileVersion(): ?float
	{
		return $this->fileVersion;
	}

	/**
	 * The CWR version a transmission was written in: HDR Version when present, otherwise the
	 * first GRH Version Number ("02.10" -> 2.1).
	 */
	public static function detectFileVersion($transmission): ?float
	{
		if (!$transmission || !method_exists($transmission, '__getRecord')) {
			return null;
		}
		$hdr = $transmission->__getRecord('HDR');
		if ($hdr && $hdr->hasField('Version') && !$hdr->field('Version')->isEmpty()) {
			$v = (string) $hdr->field('Version')->getRawValue();
			if (preg_match('/^\d\.\d$/', $v)) {
				return (float) $v;
			}
		}
		$groups = $transmission->__getStructure('Groups');
		if ($groups) {
			foreach ($groups as $group) {
				$grh = $group->__getRecord('GRH');
				$v = $grh ? (string) $grh->field('VersionNumber')->getRawValue() : '';
				if (preg_match('/^(\d{2})\.(\d)\d$/', $v, $m)) {
					return (float) ((int) $m[1] . '.' . $m[2]);
				}
			}
		}
		return null;
	}

	/**
	 * @param int|string|array ...$codes society codes (10, "010", Society::GEMA, [10, 21])
	 */
	public function setReceivingSocieties(...$codes): self
	{
		$this->receivingSocieties = [];
		foreach ($codes as $code) {
			foreach ((array) $code as $c) {
				$c = Society::code($c);
				if ($c !== null) {
					$this->receivingSocieties[] = $c;
				}
			}
		}
		$this->receivingSocieties = array_values(array_unique($this->receivingSocieties));
		return $this;
	}

	public function addReceivingSociety($code): self
	{
		$c = Society::code($code);
		if ($c !== null && !in_array($c, $this->receivingSocieties, true)) {
			$this->receivingSocieties[] = $c;
		}
		return $this;
	}

	/** @return int[] */
	public function getReceivingSocieties(): array
	{
		return $this->receivingSocieties;
	}

	/** Whether any of the given societies is a receiver of this file. */
	public function isReceiving(array $societies): bool
	{
		if ($this->allSocieties) {
			return true;
		}
		foreach ($societies as $s) {
			if (in_array(Society::code($s), $this->receivingSocieties, true)) {
				return true;
			}
		}
		return false;
	}

	public function setAllSocieties(bool $all): self
	{
		$this->allSocieties = $all;
		return $this;
	}

	public function setReportUnverifiable(bool $report): self
	{
		$this->reportUnverifiable = $report;
		return $this;
	}

	public function shouldReportUnverifiable(): bool
	{
		return $this->reportUnverifiable;
	}

	// --- suppression

	public function suppress(string ...$ids): self
	{
		foreach ($ids as $id) {
			$this->suppressed[strtoupper(trim($id))] = true;
		}
		return $this;
	}

	public function unsuppress(string ...$ids): self
	{
		foreach ($ids as $id) {
			unset($this->suppressed[strtoupper(trim($id))]);
		}
		return $this;
	}

	public function isSuppressed(Edit $edit): bool
	{
		return isset($this->suppressed[strtoupper($edit->getId())])
			|| isset($this->suppressed[(string) $edit->getNumber()])
			|| isset($this->suppressed[strtoupper($edit->getRecordType() . '-' . $edit->getNumber())]);
	}

	// --- user-added edits

	/**
	 * Add an edit for a record type ("SPU"), or "*" for every record.
	 */
	public function addEdit(string $recordType, Edit $edit): self
	{
		$this->extraEdits[strtoupper($recordType)][] = $edit;
		return $this;
	}

	/** @return Edit[] */
	public function getExtraEdits(string $recordType): array
	{
		return array_merge($this->extraEdits['*'] ?? [], $this->extraEdits[strtoupper($recordType)] ?? []);
	}
}
