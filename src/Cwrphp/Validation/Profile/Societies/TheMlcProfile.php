<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile\Societies;

use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Profile\ProfileRule;
use Cwrphp\Validation\Profile\SocietyProfile;
use Cwrphp\Validation\Profile\VersionRange;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\Validation\Support\Territories;

/**
 * The MLC (Mechanical Licensing Collective, USA). Files are addressed to its processing
 * vendor HFA (society code 034); SESAC (071) shares the same system.
 *
 * Sources: "CWR Best Practices - The MLC" (October 2021) and "The MLC's CWR User Guide"
 * (May 2024), both in docs/society-guides/mlc.
 */
final class TheMlcProfile extends SocietyProfile
{
	/**
	 * Territories whose inclusion on a collection record translates to a claim at The MLC.
	 */
	public const ACCEPTED_TERRITORIES = [840, 2136, 2101, 2102, 2104, 2126, 2129];

	public const MAX_TRANSACTIONS_PER_FILE = 10000;

	private const UNKNOWN_PUBLISHER_NAMES = ['UNKNOWN PUBLISHER', 'UNKNOWN', 'INCONNU EDITEUR', 'COPYRIGHT CONTROL'];
	private const UNKNOWN_WRITER_NAMES = ['UNKNOWN WRITER', 'UNKNOWN COMPOSER', 'UNKNOWN', 'INCONNU COMPOSITEUR AUTEUR', 'INCONNU'];

	public function getSocietyCode(): int
	{
		return Society::HFA;
	}

	public function getName(): string
	{
		return 'MLC';
	}

	public function getReceiverCodes(): array
	{
		return [Society::HFA];
	}

	public function getSource(): ?string
	{
		return "The MLC's CWR User Guide (May 2024); CWR Best Practices - The MLC (October 2021)";
	}

	public function getAcceptedVersions(): array
	{
		// CWR 2.1 (all revisions) and CWR 2.2; 3.1 is pending and needs prior agreement
		return [VersionRange::cwr(2.1), VersionRange::cwr(2.2)];
	}

	public function rules(): array
	{
		$any = VersionRange::cwr()->from(2.1)->to(2.2);

		return [
			ProfileRule::add('FILE', Edit::file(1)->er()
				->describe(sprintf('The MLC accepts at most %s transactions per file.', number_format(self::MAX_TRANSACTIONS_PER_FILE)))
				->check(fn($t) => $t->countTransactions() <= self::MAX_TRANSACTIONS_PER_FILE))
				->forVersions($any),

			ProfileRule::add('SPU', Edit::record(1)->tr()
				->describe('Controlled publishers (SPU) may not be "unknown" placeholders; such transactions are rejected because controlled records form the basis of the claim.')
				->check(fn($r) => $r->getPublisherUnknownIndicator() !== 'Y'
					&& !in_array(strtoupper(trim((string) $r->getPublisherName())), self::UNKNOWN_PUBLISHER_NAMES, true)))
				->forVersions($any),

			ProfileRule::add('SWR', Edit::record(1)->tr()
				->describe('Controlled writers (SWR) may not be "unknown" placeholders; such transactions are rejected because controlled records form the basis of the claim.')
				->check(fn($r) => $r->getWriterUnknownIndicator() !== 'Y'
					&& !in_array(strtoupper(trim((string) $r->getWriterLastName())), self::UNKNOWN_WRITER_NAMES, true)))
				->forVersions($any),

			ProfileRule::add('NWR', Edit::transaction(1)->tr()
				->describe('At least one controlled publisher territory record (SPT) must include an accepted territory (USA, World, America, American Continent, APEC, NAFTA or North America) with a mechanical collection share; otherwise the work receives "NP" (no participation).')
				->check(function ($tg) {
					foreach ($tg->getDetailRecordsOfType('SPT') as $spt) {
						if ($spt->getInclusionExclusionIndicator() === 'I'
							&& in_array((int) $spt->getTISNumericCode(), self::ACCEPTED_TERRITORIES, true)
							&& (int) $spt->getMRCollectionShare() > 0) {
							return true;
						}
					}
					return false;
				}))
				->forVersions($any),

			ProfileRule::add('NWR', Edit::transaction(2)->tr()
				->describe('Total ownership shares for the mechanical right must be between 99.94% and 100.06%.')
				->check(function ($tg) {
					$parties = array_merge($tg->getDetailRecordsOfType('SPU', 'OPU'), $tg->getDetailRecordsOfType('SWR', 'OWR'));
					$total = Shares::sum($parties, 'getMROwnershipShare');
					return Shares::equalsWithinTolerance($total, Shares::FULL) ? true : 'MR ownership totals ' . Shares::percent($total);
				}))
				->forVersions($any),

			ProfileRule::add('NWR', Edit::transaction(3)->tr()
				->describe('Total collection shares for the mechanical right may not exceed 100.06% in any accepted territory.')
				->check(function ($tg) {
					$total = [];
					foreach (array_merge($tg->getDetailRecordsOfType('SPU', 'OPU'), $tg->getDetailRecordsOfType('SWR', 'OWR')) as $party) {
						foreach (Territories::sharesByCountry($party->getTerritoryRecords()) as $country => $shares) {
							$total[$country] = ($total[$country] ?? 0) + $shares['MR'];
						}
					}
					foreach ($total as $country => $sum) {
						if (!Shares::atMostWithinTolerance($sum, Shares::FULL)) {
							return sprintf('MR collection in territory %s totals %s', $country, Shares::percent($sum));
						}
					}
					return true;
				}))
				->forVersions($any),

			ProfileRule::add('*', Edit::record(9)->tr()
				->describe('Interested party identifiers must be unique across all CWR files submitted to The MLC and reused consistently for the same party.')
				->when(fn($r) => in_array($r->getRecordType(), ['SPU', 'SWR'], true))
				->external("the submitter's party identifier history"))
				->forVersions($any),

			// REV transactions are matched on Submitter Work #; it must be present (spec NWR-F3 already requires it)
			ProfileRule::add('REV', Edit::transaction(4)->tr()
				->describe('Revisions are matched to the earlier registration by Submitter Work #, which must be present.')
				->check(fn($tg) => !$tg->getTransaction()->field('SubmitterWorkNumber')->isEmpty()))
				->forVersions($any),
		];
	}
}
