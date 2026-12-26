<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD30\Structure;

/**
 * A CRD 3.0 file (CRD19-1127, revisions 0 to 5).
 *
 * All six revisions share one record layout (the 2019 Rev0 document already contains the
 * widened amount fields). Revisions differ in text and rules and in three version markers:
 *   - SDN-13 EDI version number: "0300", "0301", then "03.02" .. "03.05"
 *   - HDR Standard Version Number: "02.00" in Rev0/Rev1, "02.10" from Rev2
 *   - GRH version field: "03.00" in Rev0/Rev1, a filler from Rev2
 * Rev2 also turned the duplicated tax rate columns of WBI and AHP into fillers (same positions)
 * and Rev5 reduced the TDI attribute value to 200 characters (the layout keeps the 468-character
 * column; a Rev5 edit limits the content).
 */
final class Transmission extends \Cwrphp\Model\Crd\Structure\Transmission
{
	public const NAMESPACE = 'CRD30';
	public const VERSION = 3.0;
	public const REVISIONS = [0, 1, 2, 3, 4, 5];
	public const DEFAULT_REVISION = 5;

	/**
	 * Every record is padded to the longest record layout of the specification (FEO, 617 characters).
	 */
	public const RECORD_LENGTH = 617;

	/**
	 * SDN-13 value per revision (section 1.11 / 1.10 "EDI Version Number Domain" of each revision).
	 */
	public const VERSION_NUMBERS = [0 => '0300', 1 => '0301', 2 => '03.02', 3 => '03.03', 4 => '03.04', 5 => '03.05'];

	public function getVersionNumber(): string
	{
		return self::VERSION_NUMBERS[$this->revision];
	}

	public function getEdiStandardVersion(): string
	{
		return $this->revision >= 2 ? '02.10' : '02.00';
	}

	public function getGroupVersionNumber(): ?string
	{
		return $this->revision >= 2 ? null : '03.00';
	}

	/**
	 * The revision a file declares through its SDN-13 value, or null when unknown.
	 */
	public static function revisionForVersionNumber(?string $versionNumber): ?int
	{
		$key = array_search(trim((string) $versionNumber), self::VERSION_NUMBERS, true);
		return $key === false ? null : $key;
	}
}
