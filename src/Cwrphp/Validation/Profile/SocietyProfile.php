<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile;

use Cwrphp\Validation\Edit;

/**
 * Everything a receiving society requires beyond (or instead of) the CWR specification:
 * accepted formats and versions, suppressed or overridden spec edits, extra edits, and
 * FR defaults. Rules can be scoped to a format/version/revision, so one profile describes
 * a society across CWR 2.1, CWR 2.2 and later CRD.
 *
 * Profiles are selected by the receiver code of the file (file name / context). A profile
 * may answer to several codes, e.g. The MLC processes files addressed to HFA (034).
 */
abstract class SocietyProfile
{
	/**
	 * CISAC society code of the society this profile describes.
	 */
	abstract public function getSocietyCode(): int;

	/**
	 * Short name used as the id prefix of the profile's own edits ("MLC:SPU-F1").
	 */
	abstract public function getName(): string;

	/**
	 * Receiver codes that route to this profile. Defaults to the society code.
	 *
	 * @return int[]
	 */
	public function getReceiverCodes(): array
	{
		return [$this->getSocietyCode()];
	}

	/**
	 * Format versions this receiver accepts. Empty means no restriction.
	 *
	 * @return VersionRange[]
	 */
	public function getAcceptedVersions(): array
	{
		return [];
	}

	/**
	 * The profile's adjustments to the standard edits.
	 *
	 * @return ProfileRule[]
	 */
	abstract public function rules(): array;

	/**
	 * Where the rules come from (document title, URL, date) for the report reader.
	 */
	public function getSource(): ?string
	{
		return null;
	}

	// --- derived views, filtered to a file version

	/**
	 * @return ProfileRule[]
	 */
	public function rulesFor(FormatVersion $fv): array
	{
		return array_values(array_filter($this->rules(), fn(ProfileRule $r) => $r->appliesTo($fv)));
	}

	public function accepts(FormatVersion $fv): bool
	{
		$accepted = $this->getAcceptedVersions();
		if (!$accepted) {
			return true;
		}
		foreach ($accepted as $range) {
			if ($range->matches($fv)) {
				return true;
			}
		}
		return false;
	}

	/**
	 * @return array<string, true> suppressed edit ids (upper case)
	 */
	public function suppressedIds(FormatVersion $fv): array
	{
		$ids = [];
		foreach ($this->rulesFor($fv) as $rule) {
			if (in_array($rule->getKind(), [ProfileRule::SUPPRESS, ProfileRule::OVERRIDE], true)) {
				foreach ($rule->getIds() as $id) {
					$ids[strtoupper($id)] = true;
				}
			}
		}
		return $ids;
	}

	/**
	 * @return Edit[] extra edits for a record type ('*' rules included), tagged with the profile name
	 */
	public function extraEdits(string $recordType, FormatVersion $fv): array
	{
		$edits = [];
		foreach ($this->rulesFor($fv) as $rule) {
			if (!in_array($rule->getKind(), [ProfileRule::ADD, ProfileRule::OVERRIDE], true)) {
				continue;
			}
			$type = strtoupper($recordType);
			$everyRecord = $rule->getRecordType() === '*' && !in_array($type, ['FILE', 'PFX'], true);
			if ($everyRecord || $rule->getRecordType() === $type) {
				$edits[] = $rule->getEdit()->source($this->getName());
			}
		}
		return $edits;
	}

	/**
	 * @return array<string, mixed> edit id => replacement default
	 */
	public function defaultOverrides(FormatVersion $fv): array
	{
		$defaults = [];
		foreach ($this->rulesFor($fv) as $rule) {
			if ($rule->getKind() === ProfileRule::DEFAULT) {
				foreach ($rule->getIds() as $id) {
					$defaults[strtoupper($id)] = $rule->getDefault();
				}
			}
		}
		return $defaults;
	}
}
