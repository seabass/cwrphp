<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile\Societies;

use Cwrphp\Validation\Profile\ProfileRule;
use Cwrphp\Validation\Profile\SocietyProfile;
use Cwrphp\Validation\Profile\VersionRange;
use Cwrphp\Validation\Society;

/**
 * GEMA (Germany, society code 035).
 *
 * GEMA asks registrants to use CWR 2.2 ("Work declarations in the CWR format",
 * gema.de). Its content rules are the GEMA-specific edits of the CWR 2.2 specification,
 * which are already gated on the receiver; this profile only pins the accepted version.
 */
final class GemaProfile extends SocietyProfile
{
	public function getSocietyCode(): int
	{
		return Society::GEMA;
	}

	public function getName(): string
	{
		return 'GEMA';
	}

	public function getSource(): ?string
	{
		return 'https://www.gema.de/en/music-creators/repertoire/registration/work-declarations-in-the-cwr-format';
	}

	public function getAcceptedVersions(): array
	{
		return [VersionRange::cwr(2.2)];
	}

	public function rules(): array
	{
		return [
			// Placeholder for GEMA requirements beyond the specification, e.g. per-revision exceptions:
			// ProfileRule::suppress('OPU-F4')->forVersions(VersionRange::cwr(2.2)->revisions(3)),
		];
	}
}
