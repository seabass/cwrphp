<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Brick\Math\BigRational;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Support\Identifiers;

/**
 * Edits of the Musical Work Notification header and the transaction as a whole
 * (CRD 2.2 Rev0 §5 and 5.1, CRD 3.0 Rev5 §5 and 5.1).
 */
final class MwnEdits
{
	use CrdEditHelpers;

	public const EXPLOITATION_TYPES = ['WEP', 'WEA', 'WER'];
	public const PAYMENT_TYPES = ['ICC', 'ADJ', 'FEO', 'WEP', 'WEA', 'WER'];

	/**
	 * True when the transaction's only payment records are FEO fees in error.
	 */
	public static function feoOnly($tg): bool
	{
		$types = array_unique(array_map(fn($r) => $r->getRecordType(), $tg->getDetailRecords()));
		$payments = array_intersect($types, self::PAYMENT_TYPES);
		return $payments !== [] && array_values($payments) === ['FEO'];
	}

	/**
	 * Detail records grouped by distribution status: each MDS starts a block holding the
	 * records up to the next MDS. Records before the first MDS (OIP) are returned under key -1.
	 *
	 * @return array<int, array> MDS record sequence (or -1) => records
	 */
	public static function statusBlocks($tg): array
	{
		$blocks = [-1 => []];
		$current = -1;
		foreach ($tg->getDetailRecords() as $r) {
			if ($r->getRecordType() === 'MDS') {
				$current = is_int($r->getRecordSequenceNumber()) ? $r->getRecordSequenceNumber() : count($blocks);
				$blocks[$current] = [];
			}
			$blocks[$current][] = $r;
		}
		return $blocks;
	}

	public static function MWN(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "MWN".')->mustEqual('MWN'),
			Edit::field(2, 'SocietyWorkIdentifier')->tr()
				->describe('Society work identifier. Must be unique to the musical work in this file.')
				->mustBeEntered(),
			Edit::field(3, 'OriginalWorkTitle')->tr()->describe('Original work title. Must be present.')->mustBeEntered(),
			Edit::field(4, 'LocalWorkTitle')->rr()
				->describe('Local work title. Must be present only if the exploitation was reported under a title assigned by the submitter and not the same as the original work title.')
				->check(fn($r) => $r->field('LocalWorkTitle')->isEmpty() || strtoupper(trim((string) $r->getLocalWorkTitle())) !== strtoupper(trim((string) $r->getOriginalWorkTitle()))),
			Edit::field(5, 'ISWC')->tr()
				->describe('ISWC. Must be a valid International Standard Work Code for the musical work, and exists in the CIS ISWC-Net database.')
				->check(fn($r) => $r->field('ISWC')->isEmpty() || Identifiers::isValidIswc((string) $r->getISWC())),
			Edit::field(5.1, 'ISWC')->tr()->describe('ISWC. Exists in the CIS ISWC-Net database.')->when(fn($r) => !$r->field('ISWC')->isEmpty())->external('ISWC-Net'),
			Edit::field(6, 'CompositeWorkIndicator')->tr()
				->describe('Composite work indicator. Must be "1" for a single work, or "2" for a work that is part of a composite work.')
				->mustBeIn([1, 2]),
			Edit::field(7, 'CompositeWorkIdentifier')->tr()
				->describe('Composite work identifier. Must be present if the composite work indicator is 2 and must contain the unique society work identifier of the composite work.')
				->when(fn($r) => $r->getCompositeWorkIndicator() === 2)->mustBeEntered(),
			Edit::field(8, 'CompositeWorkTitle')->tr()
				->describe('Composite work title. Must be present if the composite work indicator is 2.')
				->when(fn($r) => $r->getCompositeWorkIndicator() === 2)->mustBeEntered(),
			Edit::field(9, 'WorkPercentageOfComposite')->tr()
				->describe('Work percentage of composite. Must be a number with SDN-12 percentage decimal places (at most 100%).')
				->mustBeNumeric()
				->check(fn($r) => !is_int($r->getWorkPercentageOfComposite()) || $r->getWorkPercentageOfComposite() <= 100 * (10 ** $r->decimalPlacesFor('WorkPercentageOfComposite'))),
			Edit::field(10, 'InstrumentalOrVocalUse')->tr()->describe('Instrumental or vocal use. I = instrumental, V = vocal, U = unknown.')->mustBeIn(['I', 'V', 'U']),
			Edit::field(11, 'MusicalWorkDistributionCategory')->tr()->describe('Musical work distribution category (genre). Must be a value defined in the "Musical Work Distribution Category" table (ISIDSR-0004R21).')->mustMatchLookup(),

			Edit::record(1)->tr()
				->describe('Only one occurrence of a combination of society work identifier and composite work identifier value may occur in MWN records in a file.')
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->workOccurrences($r->getSocietyWorkIdentifier(), $r->getCompositeWorkIdentifier()) <= 1),
		];
	}

	public static function MWN_transaction(): array
	{
		return [
			Edit::transaction(1)->tr()
				->describe('An MWN transaction must contain at least one of the following record types: ICC, ADJ, FEO, or work exploitations (WEP, WEA, WER).')
				->check(fn($tg) => count($tg->getDetailRecordsOfType(...self::PAYMENT_TYPES)) >= 1),

			Edit::transaction(2)->tr()
				->describe('Unless an MWN transaction contains only FEO Fees in Error, the transaction set must contain at least one MIP Musical Work Interested Party record.')
				->when(fn($tg) => !self::feoOnly($tg))
				->check(fn($tg) => count($tg->getDetailRecordsOfType('MIP')) >= 1),

			Edit::transaction(3)->tr()
				->describe('At least one MDS must be present in the MWN transaction unless the only detail records are FEO fees in error.')
				->when(fn($tg) => !self::feoOnly($tg))
				->check(fn($tg) => count($tg->getDetailRecordsOfType('MDS')) >= 1),

			Edit::transaction(4)->tr()->until(2.2)
				->describe('At least one MDR must be present in the MWN transaction.')
				->check(fn($tg) => count($tg->getDetailRecordsOfType('MDR')) >= 1),
			Edit::transaction(4)->tr()->since(3.0)
				->describe('At least one MDR must be present in the MWN transaction unless the only detail records are FEO fees in error.')
				->when(fn($tg) => !self::feoOnly($tg))
				->check(fn($tg) => count($tg->getDetailRecordsOfType('MDR')) >= 1),

			Edit::transaction(5)->tr()->until(2.2)
				->describe('At least one MDT must be present in the MWN transaction.')
				->check(fn($tg) => count($tg->getDetailRecordsOfType('MDT')) >= 1),
			Edit::transaction(5)->tr()->since(3.0)
				->describe('At least one MDT must be present in the MWN transaction unless the only detail records are FEO fees in error.')
				->when(fn($tg) => !self::feoOnly($tg))
				->check(fn($tg) => count($tg->getDetailRecordsOfType('MDT')) >= 1),

			Edit::transaction(6)->tr()
				->describe('Every distribution status (MDS) must be followed by its rights (MDR) and territories (MDT) before the interested parties and payments of that status.')
				->check(function ($tg) {
					foreach (self::statusBlocks($tg) as $mds => $records) {
						if ($mds === -1) {
							continue;
						}
						$types = array_map(fn($r) => $r->getRecordType(), array_slice($records, 1));
						if (!in_array('MDR', $types, true) || !in_array('MDT', $types, true)) {
							return sprintf('Distribution status at record %d has no MDR or no MDT', $mds);
						}
					}
					return true;
				}),

			Edit::transaction(7)->tr()
				->describe('The reporting of individual shares cannot be a mixture of fractions and percentages.')
				->check(function ($tg) {
					$fractions = $percentages = false;
					foreach ($tg->getDetailRecordsOfType('MIP') as $mip) {
						if (is_int($mip->getShareDenominator()) && $mip->getShareDenominator() !== 0) {
							$fractions = true;
						}
						if (is_int($mip->getSharePercentage()) && $mip->getSharePercentage() !== 0) {
							$percentages = true;
						}
					}
					return !($fractions && $percentages);
				}),

			Edit::transaction(8)->tr()
				->describe('A combination of Interested Party number, IP role and National agreement number must be unique within an MWN transaction.')
				->check(function ($tg) {
					$seen = [];
					foreach ($tg->getDetailRecordsOfType('MIP') as $mip) {
						$key = self::identifierOf($mip->getInterestedPartyNumber()) . '|' . strtoupper(trim((string) $mip->getIPRole())) . '|' . strtoupper(trim((string) $mip->getNationalAgreementNumber()));
						if (isset($seen[$key])) {
							return sprintf('Interested party %s appears twice with role %s and the same agreement number', $mip->getInterestedPartyNumber(), $mip->getIPRole());
						}
						$seen[$key] = true;
					}
					return true;
				}),

			Edit::transaction(9)->tr()
				->describe('The sum of all interest shares, percentages or fractions, for a musical work distribution status must equal a whole (100%), except when the only payments are ADJ adjustments (or, from CRD 3.0, ICC contingency payments) or the recipient is a publisher.')
				->when(function ($tg) {
					$types = array_unique(array_map(fn($r) => $r->getRecordType(), $tg->getDetailRecords()));
					$payments = array_values(array_intersect($types, self::PAYMENT_TYPES));
					if ($payments === [] || $payments === ['ADJ'] || $payments === ['FEO'] || self::recipientIsPublisher($tg->getTransaction())) {
						return false;
					}
					return true;
				})
				->check(function ($tg, ValidationContext $ctx) {
					$sdn = self::sdnOf($tg->getTransaction());
					$places = $sdn && is_int($sdn->getPercentageDecimalPlaces()) ? $sdn->getPercentageDecimalPlaces() : 2;
					foreach (self::statusBlocks($tg) as $mds => $records) {
						$mips = array_values(array_filter($records, fn($r) => $r->getRecordType() === 'MIP'));
						if (!$mips) {
							continue;
						}
						$types = array_unique(array_map(fn($r) => $r->getRecordType(), $records));
						$payments = array_values(array_intersect($types, self::PAYMENT_TYPES));
						if (($ctx->getFileVersion() ?? 3.0) >= 3.0 && $payments === ['ICC']) {
							continue; // 3.0: ICC-only statuses may report zero shares
						}
						$sum = self::shareSum($mips, $places, 'ShareNumerator', 'ShareDenominator', 'SharePercentage');
						if (!$sum->isEqualTo(BigRational::one())) {
							return sprintf('Shares of distribution status %s total %s%%', $mds === -1 ? '(none)' : '#' . $mds, $sum->multipliedBy(100)->toBigDecimal()->toScale(min($places, 4), \Brick\Math\RoundingMode::HALF_UP));
						}
					}
					return true;
				}),

			Edit::transaction(10)->tr()
				->describe('If a contract indicator value is assigned, there must be at least one other MIP record with the same contract indicator value for the MWN.')
				->check(function ($tg) {
					$counts = [];
					foreach ($tg->getDetailRecordsOfType('MIP') as $mip) {
						$v = strtoupper(trim((string) $mip->getContractIndicator()));
						if ($v !== '') {
							$counts[$v] = ($counts[$v] ?? 0) + 1;
						}
					}
					foreach ($counts as $v => $n) {
						if ($n < 2) {
							return sprintf('Contract indicator "%s" is used by only one MIP', $v);
						}
					}
					return true;
				}),

			Edit::transaction(11)->tr()
				->describe('MDS identifiers must start at 1 and increment by 1 for each following MDS record within the MWN transaction.')
				->check(function ($tg) {
					$expected = 1;
					foreach ($tg->getDetailRecordsOfType('MDS') as $mds) {
						if ($mds->getMDSIdentifier() !== $expected) {
							return sprintf('MDS identifier %s found where %d was expected', $mds->getMDSIdentifier(), $expected);
						}
						$expected++;
					}
					return true;
				}),

			Edit::transaction(12)->tr()
				->describe('Reference identifiers (rule C) must be unique within the file.')
				->check(function ($tg, ValidationContext $ctx) {
					$index = CrdIndex::for($ctx);
					if (!$index->hasTransmission()) {
						return true;
					}
					foreach ($tg->getDetailRecordsOfType('ICC', 'ADJ', 'FEO', 'WEP', 'WEA', 'WER', 'WBI') as $r) {
						if ($index->referenceOccurrences($r->getReferenceIdentifier()) > 1) {
							return sprintf('Reference identifier %s is used more than once', $r->getReferenceIdentifier());
						}
					}
					return true;
				}),
		];
	}
}
