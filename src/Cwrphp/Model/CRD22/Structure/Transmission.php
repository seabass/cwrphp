<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\Structure;

/**
 * A CRD 2.2 Rev0 file (CRD17-0138). Rev0 is the only revision of version 2.2.
 */
final class Transmission extends \Cwrphp\Model\Crd\Structure\Transmission
{
	public const NAMESPACE = 'CRD22';
	public const VERSION = 2.2;
	public const REVISIONS = [0];
	public const DEFAULT_REVISION = 0;

	/**
	 * CRD EDI version number as written in SDN-13 (CRD 2.2 Rev0 1.11).
	 */
	public const VERSION_NUMBER = '0220';
	/**
	 * CIS EDI standard version of the control records (SR09-0081).
	 */
	public const EDI_STANDARD_VERSION = '02.10';
	/**
	 * Every record is padded to the longest record layout of the specification (FEO, 605 characters).
	 */
	public const RECORD_LENGTH = 605;

	public function getVersionNumber(): string
	{
		return self::VERSION_NUMBER;
	}

	public function getEdiStandardVersion(): string
	{
		return self::EDI_STANDARD_VERSION;
	}

	public function getGroupVersionNumber(): ?string
	{
		return '02.20';
	}
}
