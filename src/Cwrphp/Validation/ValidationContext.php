<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

use Cwrphp\Validation\Profile\FormatVersion;
use Cwrphp\Validation\Profile\ProfileRegistry;
use Cwrphp\Validation\Profile\SocietyProfile;

/**
 * Everything an edit may need beyond its own subject: which society will receive the
 * file (activates society-specific edits), the whole transmission (cross-record edits),
 * suppressed edits and user-added edits.
 */
final class ValidationContext
{
	/**
	 * @var int[] CISAC society codes the file is being validated for
	 */
	private array $receivingSocieties = [];

	private $transmission = null;

	/**
	 * @var array<string, true> suppressed edit ids ("SPU-F13") or bare numbers ("13")
	 */
	private array $suppressed = [];

	/**
	 * @var array<string, Edit[]> extra edits per record type ("*" = every record)
	 */
	private array $extraEdits = [];

	/**
	 * Report edits that cannot be verified locally (IPI database, agreements on file, ...)
	 */
	private bool $reportUnverifiable = true;

	/**
	 * Evaluate society-specific edits for all societies, regardless of receiver
	 */
	private bool $allSocieties = false;

	/**
	 * CWR version of the file being validated (2.1, 2.2); null = unknown, all edits apply
	 */
	private ?float $fileVersion = null;
	/**
	 * Revision within the version (HDR Revision, 2.2+); null = unknown
	 */
	private ?int $fileRevision = null;
	/**
	 * Exchange format of the file (CWR, later CRD)
	 */
	private string $format = FormatVersion::CWR;

	/**
	 * Society profiles in force; loaded from the registry for the receiving societies unless set explicitly
	 */
	private ?array $profiles = null;
	private ?ProfileRegistry $profileRegistry = null;

	public static function forTransmission($transmission): self
	{
		$ctx = new self();
		$ctx->transmission = $transmission;
		$ctx->detectFormat($transmission);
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
		$this->memo = [];
		if ($this->fileVersion === null) {
			$this->detectFormat($transmission);
		}
		return $this;
	}

	/**
	 * Format, version and revision from the transmission: CRD transmissions know theirs, CWR files declare them in HDR/GRH.
	 */
	private function detectFormat($transmission): void
	{
		if ($transmission instanceof \Cwrphp\Model\Crd\Structure\Transmission) {
			$this->format = FormatVersion::CRD;
			$this->fileVersion = $transmission->getVersion();
			$this->fileRevision = $transmission->getRevision();
			return;
		}
		$this->fileVersion = self::detectFileVersion($transmission);
		$this->fileRevision = self::detectFileRevision($transmission);
	}

	/**
	 * @var array<string, mixed> per-validation cache for expensive derived data (reference indexes)
	 */
	private array $memo = [];

	/**
	 * Compute once per transmission and remember the result under $key.
	 */
	public function memo(string $key, callable $compute)
	{
		if (!array_key_exists($key, $this->memo)) {
			$this->memo[$key] = $compute($this);
		}
		return $this->memo[$key];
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

	public function setFileRevision(?int $revision): self
	{
		$this->fileRevision = $revision;
		return $this;
	}

	public function getFileRevision(): ?int
	{
		return $this->fileRevision;
	}

	public function setFormat(string $format): self
	{
		$this->format = strtoupper($format);
		return $this;
	}

	public function getFormat(): string
	{
		return $this->format;
	}

	/**
	 * Format, version and revision of the file as one value.
	 */
	public function getFormatVersion(): FormatVersion
	{
		return new FormatVersion($this->format, $this->fileVersion, $this->fileRevision);
	}

	/**
	 * HDR Revision when the file carries one (CWR 2.2+).
	 */
	public static function detectFileRevision($transmission): ?int
	{
		if (!$transmission || !method_exists($transmission, '__getRecord')) {
			return null;
		}
		$hdr = $transmission->__getRecord('HDR');
		if ($hdr && $hdr->hasField('Revision') && !$hdr->field('Revision')->isEmpty()) {
			$v = $hdr->field('Revision')->getRawValue();
			return is_int($v) ? $v : null;
		}
		return null;
	}

	// --- society profiles

	/**
	 * Use a specific registry (default: the built-in profiles).
	 */
	public function setProfileRegistry(?ProfileRegistry $registry): self
	{
		$this->profileRegistry = $registry;
		$this->profiles = null;
		return $this;
	}

	public function getProfileRegistry(): ProfileRegistry
	{
		return $this->profileRegistry ?? ($this->profileRegistry = ProfileRegistry::builtIn());
	}

	/**
	 * Replace the profiles in force (bypasses the registry).
	 */
	public function setProfiles(SocietyProfile ...$profiles): self
	{
		$this->profiles = array_values($profiles);
		return $this;
	}

	public function addProfile(SocietyProfile $profile): self
	{
		$this->profiles = $this->getProfiles();
		$this->profiles[] = $profile;
		return $this;
	}

	/**
	 * Disable all society profiles (spec edits only).
	 */
	public function withoutProfiles(): self
	{
		$this->profiles = [];
		return $this;
	}

	/**
	 * @return SocietyProfile[]
	 */
	public function getProfiles(): array
	{
		if ($this->profiles === null) {
			return $this->getProfileRegistry()->forReceivers($this->receivingSocieties);
		}
		return $this->profiles;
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

	/**
	 * @return int[]
	 */
	public function getReceivingSocieties(): array
	{
		return $this->receivingSocieties;
	}

	/**
	 * Whether any of the given societies is a receiver of this file.
	 */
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
		if (isset($this->suppressed[strtoupper($edit->getId())])
			|| isset($this->suppressed[strtoupper($edit->getSpecId())])
			|| isset($this->suppressed[(string) $edit->getNumber()])
			|| isset($this->suppressed[strtoupper($edit->getRecordType() . '-' . $edit->getNumber())])) {
			return true;
		}
		if ($edit->getSource() === null) {
			$fv = $this->getFormatVersion();
			foreach ($this->getProfiles() as $profile) {
				if (isset($profile->suppressedIds($fv)[strtoupper($edit->getSpecId())])) {
					return true;
				}
			}
		}
		return false;
	}

	/**
	 * Replacement FR default from a profile for a spec edit id, if any.
	 */
	public function getDefaultOverride(string $specId)
	{
		$fv = $this->getFormatVersion();
		foreach ($this->getProfiles() as $profile) {
			$overrides = $profile->defaultOverrides($fv);
			if (array_key_exists(strtoupper($specId), $overrides)) {
				return [$overrides[strtoupper($specId)]];
			}
		}
		return null;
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

	/**
	 * @return Edit[]
	 */
	public function getExtraEdits(string $recordType): array
	{
		$type = strtoupper($recordType);
		$everyRecord = in_array($type, ['FILE', 'PFX'], true) ? [] : ($this->extraEdits['*'] ?? []);
		$edits = array_merge($everyRecord, $this->extraEdits[$type] ?? []);
		$fv = $this->getFormatVersion();
		foreach ($this->getProfiles() as $profile) {
			$edits = array_merge($edits, $profile->extraEdits($recordType, $fv));
		}
		return $edits;
	}
}
