<?php

declare(strict_types=1);

namespace Cwrphp\Model\CRD22\LookupTable;

/**
 * Distribution Category (Type), CRD 2.2 Rev0 appendix 10.4, extended with the categories
 * CRD 3.0 added (15, 16, 48, 51, 52) and the IPI right mapping and obsolescence notes of
 * the Society Guide to CRD Distribution Categories (BTC23-0155R1, 2023-06-28).
 *
 * Keyed by the numeric code without leading zeros (the fields are 2-digit numeric).
 *   since     first CRD version defining the code (2.2 or 3.0)
 *   obsolete  code merged into another category by the BTC/BEX CRD working group (target code)
 */
class DistributionCategory extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'10' => ['description' => 'Audio carriers', 'right' => 'Mechanical', 'ipiRights' => ['MR'], 'since' => 2.2],
			'11' => ['description' => 'Audio-visual carriers', 'right' => 'Mechanical', 'ipiRights' => ['MV'], 'since' => 2.2],
			'12' => ['description' => 'Synchronization rights', 'right' => 'Synchronization', 'ipiRights' => ['SY'], 'since' => 2.2],
			'13' => ['description' => 'Audio carriers, work-by-work', 'right' => 'Mechanical', 'ipiRights' => ['MR'], 'since' => 2.2, 'obsolete' => '10'],
			'14' => ['description' => 'Audio-visual carriers, work-by-work', 'right' => 'Mechanical', 'ipiRights' => ['MV'], 'since' => 2.2, 'obsolete' => '11'],
			'15' => ['description' => 'Audio-visual Streaming - not on-demand', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MB', 'OB'], 'since' => 3.0],
			'16' => ['description' => 'Audio-visual Streaming - on-demand', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MD', 'OD'], 'since' => 3.0],
			'20' => ['description' => 'Radio', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MA', 'RB', 'RT'], 'since' => 2.2],
			'21' => ['description' => 'Television', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MT', 'TB', 'RT'], 'since' => 2.2],
			'22' => ['description' => 'Satellite radio', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MA', 'RB'], 'since' => 2.2, 'obsolete' => '20'],
			'30' => ['description' => 'Private copying', 'right' => 'Mechanical', 'ipiRights' => ['BT'], 'since' => 2.2],
			'31' => ['description' => 'Rental and lending', 'right' => 'Mechanical', 'ipiRights' => ['RL'], 'since' => 2.2],
			'40' => ['description' => 'Download - musical works', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MD', 'OD'], 'since' => 2.2],
			'41' => ['description' => 'Download - audiovisual works', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MD', 'OD'], 'since' => 2.2],
			'42' => ['description' => 'Download - ringtones', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MD', 'OD'], 'since' => 2.2],
			'43' => ['description' => 'Download - other', 'right' => 'Mechanical / Performing', 'ipiRights' => [], 'since' => 2.2, 'obsolete' => null],
			'44' => ['description' => 'Internet radio', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MB', 'OB'], 'since' => 2.2, 'obsolete' => '45'],
			'45' => ['description' => 'Audio Streaming - not on-demand', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MB', 'OB'], 'since' => 2.2],
			'46' => ['description' => 'Audio Streaming - on-demand', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MD', 'OD'], 'since' => 2.2],
			'47' => ['description' => 'Internet television', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MB', 'OB'], 'since' => 2.2, 'obsolete' => '15'],
			'48' => ['description' => 'User Generated Content (audio and audio-visual)', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MD', 'OD'], 'since' => 3.0],
			'50' => ['description' => 'Live performances', 'right' => 'Performing', 'ipiRights' => ['PR', 'TO', 'PT'], 'since' => 2.2],
			'51' => ['description' => 'Major Live Performances', 'right' => 'Performing', 'ipiRights' => ['PR', 'TO', 'PT'], 'since' => 3.0],
			'52' => ['description' => 'Live Stream Concerts', 'right' => 'Mechanical / Performing', 'ipiRights' => ['MB', 'MD', 'OB', 'OD', 'TO'], 'since' => 3.0],
			'60' => ['description' => 'Discotheques', 'right' => 'Performing', 'ipiRights' => ['PC'], 'since' => 2.2],
			'70' => ['description' => 'Music by electronic or mechanical means', 'right' => 'Performing', 'ipiRights' => ['PC', 'MR', 'OB'], 'since' => 2.2],
			'71' => ['description' => 'Karaoke', 'right' => 'Performing', 'ipiRights' => ['PC', 'MR'], 'since' => 2.2],
			'80' => ['description' => 'Cinema', 'right' => 'Performing', 'ipiRights' => ['MP'], 'since' => 2.2],
			'90' => ['description' => 'Other royalties', 'right' => 'Mechanical / Performing', 'ipiRights' => ['BT', 'RL', 'TV'], 'since' => 2.2],
		]);
	}

	/**
	 * Codes defined in a given CRD version (2.2 or 3.0), as strings without leading zeros.
	 */
	public function codesFor(float $version): array
	{
		return array_map('strval', array_keys(array_filter($this->getData(), fn($row) => $row['since'] <= $version)));
	}

	/**
	 * The replacement category of an obsolete code, the code itself when current, null when withdrawn.
	 */
	public function currentCode($code): ?string
	{
		$row = $this->findValue($code);
		if (!is_array($row)) {
			return null;
		}
		if (!array_key_exists('obsolete', $row)) {
			return ltrim((string) $code, '0');
		}
		return $row['obsolete'];
	}
}
