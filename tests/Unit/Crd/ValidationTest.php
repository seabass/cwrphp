<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd;

use PHPUnit\Framework\TestCase;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\ValidationReport;
use Cwrphp\Validation\Profile\ProfileRule;
use Cwrphp\Validation\Profile\SocietyProfile;
use Cwrphp\Validation\Profile\VersionRange;
use Cwrphp\Model\CRD30\Structure\Transmission as Transmission30;
use Cwrphp\Tests\Support\ExampleCrdTransmissionBuilder;
use Cwrphp\Tests\Support\ExampleCrd30TransmissionBuilder;

/**
 * CRD edits (2.2 and 3.0) through the shared validation engine.
 */
final class ValidationTest extends TestCase
{
	private function validate($transmission, ?ValidationContext $ctx = null): ValidationReport
	{
		$ctx = $ctx ?? ValidationContext::forTransmission($transmission);
		$ctx->setReportUnverifiable(false);
		return (new TransmissionValidator())->validate($transmission, $ctx);
	}

	private function ids(ValidationReport $report): array
	{
		$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations());
		sort($ids);
		return array_values(array_unique($ids));
	}

	public function testExampleDistributionsAreClean(): void
	{
		foreach ([ExampleCrdTransmissionBuilder::build(), ExampleCrd30TransmissionBuilder::build(), ExampleCrd30TransmissionBuilder::build(1)] as $built) {
			$report = $this->validate($built['transmission']);
			$this->assertTrue($report->isClean(), (string) $report);
			$this->assertGreaterThan(300, $report->getEditsEvaluated());
		}
	}

	public function testContextDetectsFormatVersionAndRevision(): void
	{
		$ctx = ValidationContext::forTransmission(ExampleCrd30TransmissionBuilder::build(3)['transmission']);
		$this->assertSame('CRD 3.0 Rev 3', (string) $ctx->getFormatVersion());
		$ctx = ValidationContext::forTransmission(ExampleCrdTransmissionBuilder::build()['transmission']);
		$this->assertSame('CRD 2.2 Rev 0', (string) $ctx->getFormatVersion());
	}

	public function testUnverifiableEditsAreReportedOnRequest(): void
	{
		$T = ExampleCrdTransmissionBuilder::build()['transmission'];
		$report = (new TransmissionValidator())->validate($T, ValidationContext::forTransmission($T)->setReportUnverifiable(true));
		$sources = array_unique(array_map(fn($v) => $v->getEdit()->getExternalSource(), $report->getUnverifiable()));
		$this->assertContains('IPI database', $sources);
		$this->assertContains('ISWC-Net', $sources);
		$this->assertTrue($report->isClean());
	}

	public function testSdnRules(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$sdn = $built['records']['SDN'];
		$sdn->setAmountDecimalPlaces(6)->setPercentageDecimalPlaces(3)->setTypeOfRightCategory('XYZ')->setRecipientCode(999)->setAccountingPeriodEnd('2024-12-31');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('SDN-F9', $ids, '6 decimals is a 3.0 feature');
		$this->assertContains('SDN-F10', $ids);
		$this->assertContains('SDN-F3', $ids);
		$this->assertContains('SDN-F6', $ids, 'unknown society code');
		$this->assertContains('SDN-F5', $ids, 'end before start');

		$built = ExampleCrd30TransmissionBuilder::build();
		$built['records']['SDN']->setAmountDecimalPlaces(6);
		$this->assertNotContains('SDN-F9', $this->ids($this->validate($built['transmission'])), '6 decimals allowed in 3.0');
	}

	public function testVersionNumberMustMatchTheVersion(): void
	{
		$built = ExampleCrd30TransmissionBuilder::build();
		$built['records']['SDN']->setVersionNumber('0220');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('SDN-F11', $ids);
		$this->assertContains('FILE-E17', $ids);

		$built['records']['SDN']->setVersionNumber('03.02');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertNotContains('SDN-F11', $ids, 'a valid 3.0 revision string');
		$this->assertContains('FILE-E17', $ids, 'but not the revision the file is validated as (Rev5)');
	}

	public function testForwardReferences(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['WEP']->setExploitationSourceIdentifier('NOWHERE');
		$built['records']['MIP']->setInterestedPartyNumber('999999999');
		$built['records']['WEA']->setSocietyAVWorkIdentifier('AV-9999');
		$built['records']['WER']->setRecordedProductNumber('MISSING');
		$built['records']['WEP']->setCurrency('USD');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('WEP-F3', $ids, 'undeclared exploitation source');
		$this->assertContains('MIP-F2', $ids, 'undeclared interested party');
		$this->assertContains('WEA-F8', $ids, 'undeclared AV work');
		$this->assertContains('WER-F4', $ids, 'undeclared recorded product');
		$this->assertContains('WEP-F12', $ids, 'currency without CCR');
		$this->assertContains('SDN-T1', $ids, 'CCR missing for USD');
		$this->assertContains('ESI-R2', $ids, 'Triple J is no longer referenced');
		$this->assertContains('API-R2', $ids);
		$this->assertContains('RPI-R2', $ids);
	}

	public function testDuplicateDeclarationsAndWorks(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['SDN']->createESIRecord()->setExploitationSourceIdentifier('radio-2jjj')->setExploitationSourceName('dupe')->setExploitationSourceType('01')->setExploitationTerritoryCode(36)->setExploitationTerritoryAbbreviatedName('AUSTRALIA');
		$built['transmission']->getTransactions('MWN')[1]->setSocietyWorkIdentifier('GW12345678');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('ESI-R1', $ids, 'duplicate exploitation source (case-insensitive)');
		$this->assertContains('MWN-R1', $ids, 'duplicate work');
	}

	public function testSharesMustTotalOneHundredPercentPerStatus(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['MIP']->setDecimal('SharePercentage', '40.00');
		$report = $this->validate($built['transmission']);
		$this->assertContains('MWN-T9', $this->ids($report));
		$this->assertStringContainsString('90.00%', implode("\n", array_map('strval', $report->getViolations())));

		// fractions mixed with percentages
		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['MIP']->setDecimal('SharePercentage', '0')->setShareNumerator(1)->setShareDenominator(2);
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('MWN-T7', $ids);

		// adjustment-only works are exempt (second MWN of the example has only an ADJ)
		$built = ExampleCrdTransmissionBuilder::build();
		$built['transmission']->getTransactions('MWN')[1]->getMIPRecords()[0]->setDecimal('SharePercentage', '10.00');
		$this->assertNotContains('MWN-T9', $this->ids($this->validate($built['transmission'])));
	}

	public function testStatusRecordOrder(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$mwn = $built['records']['MWN'];
		// an MDT directly after the MDS, before any MDR
		$mwn->createMDTRecord()->setInterestTerritoryTISN(2136)->setInterestTerritoryTISAN('WORLD');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('MDT-R2', $ids, 'MDT may follow only MDR or MDT');

		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['MDS']->setMDSIdentifier(2);
		$this->assertContains('MWN-T11', $this->ids($this->validate($built['transmission'])));
	}

	public function testExploitationAmountsAndTimes(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$wep = $built['records']['WEP'];
		$wep->setDecimal('RemittedRoyaltyAmount', '99.99');
		$wep->setExploitationTime(20 * 3600);
		$wep->setQuantity(5)->setAggregationPeriodType('I');
		$wep->setDistributionCategory(48);
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('WEP-F20', $ids, 'remitted amount does not match net converted at the CCR rate');
		$this->assertContains('WEP-F4', $ids, 'quantity must be 1 for an instance');
		$this->assertContains('WEP-F2', $ids, 'category 48 does not exist in 2.2');
		$this->assertNotContains('WEP-F7', $ids, 'time allowed for an instance');

		$wep->setAggregationPeriodType('Q');
		$this->assertContains('WEP-F7', $this->ids($this->validate($built['transmission'])), 'time must be zero when aggregated');

		$built = ExampleCrd30TransmissionBuilder::build();
		$built['records']['WEP']->setDistributionCategory(48);
		$this->assertNotContains('WEP-F2', $this->ids($this->validate($built['transmission'])), 'category 48 exists in 3.0');
	}

	public function testThreePointZeroSequenceLinks(): void
	{
		$built = ExampleCrd30TransmissionBuilder::build();
		$built['records']['WEP']->setMDRSequenceNumber(4)->setMDTSequenceNumber(2); // swapped: 4 is the MDT, 2 an MDR
		$built['records']['ICC']->setInterestedPartyNumber('00216156786'); // declared, but not an MIP of this work
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('WEP-F23', $ids);
		$this->assertContains('WEP-F23.1', $ids);
		$this->assertContains('ICC-F10', $ids);
	}

	public function testGrandTotalsAreRecomputed(): void
	{
		$built = ExampleCrd30TransmissionBuilder::build();
		$built['records']['RGT']->setDecimal('WEPGrossRoyaltyAmount', '1.00');
		$built['records']['RGT']->setSignedDecimal('AHPGrossAmount', 'AHPGrossAmountSign', '-100.00');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('RGT-F2.1', $ids);
		$this->assertContains('RGT-F2.4', $ids, 'sign flips the total');

		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['RGT']->setDecimal('AHPGrossAmount', '100.00');
		$this->assertContains('RGT-F2.4', $this->ids($this->validate($built['transmission'])), '2.2 totals the AHP remitted amounts');
	}

	public function testFileLevelRules(): void
	{
		// ACK files stand alone
		$built = ExampleCrdTransmissionBuilder::build();
		$built['transmission']->createGroup('ACK')->createTransaction()->setRemittingSocietyDistributionIdentifier('X')->setAccountingPeriodStart('2025-01-01')->setAccountingPeriodEnd('2025-06-30')->setFileName('CRD.022');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('FILE-E9', $ids);
		$this->assertContains('HDR-F12', $ids, 'acknowledgement files name the original file');

		// group order and single SDN
		$T = new \Cwrphp\Model\CRD22\Structure\Transmission();
		$T->setSenderType('SO')->setSenderID(8)->setSenderName('APRA');
		$T->createGroup('MWN')->createTransaction()->setSocietyWorkIdentifier('W1')->setOriginalWorkTitle('T');
		$T->createGroup('SDN')->createTransaction()->setRemittingSocietyDistributionIdentifier('D')->setTypeOfRightCategory('PER')->setAccountingPeriodStart('2025-01-01')->setAccountingPeriodEnd('2025-06-30')->setRecipientCode(52)->setNameOfRecipient('PRS')->setRemittanceCurrency('GBP');
		$T->createGroup('SDN');
		$ids = $this->ids($this->validate($T));
		$this->assertContains('FILE-E10', $ids, 'metadata after exploitation');
		$this->assertContains('FILE-E11', $ids);
		$this->assertContains('FILE-E12', $ids, 'two SDN groups');
		$this->assertContains('FILE-E16', $ids);
		$this->assertContains('FILE-E6', $ids, 'empty group');

		// a second SDN record is caught at record level
		$built = ExampleCrdTransmissionBuilder::build();
		$built['transmission']->getGroup('SDN')->createTransaction()->setRemittingSocietyDistributionIdentifier('D2')->setTypeOfRightCategory('PER')->setAccountingPeriodStart('2025-01-01')->setAccountingPeriodEnd('2025-06-30')->setRecipientCode(52)->setNameOfRecipient('PRS')->setRemittanceCurrency('GBP');
		$ids = $this->ids($this->validate($built['transmission']));
		$this->assertContains('SDN-R1', $ids);
		$this->assertContains('FILE-E12', $ids);

		// RGT mandatory from 3.0 only
		$T22 = ExampleCrdTransmissionBuilder::build()['transmission'];
		$T30 = ExampleCrd30TransmissionBuilder::build()['transmission'];
		foreach ([$T22, $T30] as $T) {
			$groups = $T->__getStructure('Groups');
			foreach ($groups as $i => $g) {
				if ($g->getTransactionType() === 'RGT') {
					unset($groups[$i]);
				}
			}
		}
		$this->assertNotContains('FILE-E13', $this->ids($this->validate($T22)));
		$this->assertContains('FILE-E13', $this->ids($this->validate($T30)));
	}

	public function testControlRecordsAndRevisionMarkers(): void
	{
		$built = ExampleCrd30TransmissionBuilder::build(1);
		$T = $built['transmission'];
		$built['records']['HDR']->setStandardVersionNumber('02.10');
		$built['records']['GRH']->setVersionNumber('');
		$ids = $this->ids($this->validate($T));
		$this->assertContains('HDR-F8', $ids, 'Rev1 files carry 02.00');
		$this->assertContains('GRH-F4', $ids, 'Rev1 files carry 03.00 in the GRH');

		$T = ExampleCrdTransmissionBuilder::build()['transmission'];
		$T->setSenderType('SO')->setSenderID(998)->setSenderName('NOBODY');
		$ids = $this->ids($this->validate($T));
		$this->assertContains('HDR-F4', $ids, 'unknown society');
	}

	public function testStructuralSequenceEditsApply(): void
	{
		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['MDS']->setRecordSequenceNumber(7);
		$this->assertContains('PFX-T6', $this->ids($this->validate($built['transmission'])));
	}

	public function testProfilesCanBeScopedToCrdRevisions(): void
	{
		$profile = new class extends SocietyProfile {
			public function getSocietyCode(): int
			{
				return 52;
			}
			public function getName(): string
			{
				return 'PRS';
			}
			public function getAcceptedVersions(): array
			{
				return [VersionRange::crd(3.0)->revisions(4, 5)];
			}
			public function rules(): array
			{
				return [
					ProfileRule::add('WER', Edit::field(1, 'TrackArtist')->tr()->describe('PRS wants the track artist')->mustBeEntered())->forVersions(VersionRange::crd(3.0)),
					ProfileRule::suppress('ESI-R2')->forVersions(VersionRange::crd()),
				];
			}
		};

		$built = ExampleCrd30TransmissionBuilder::build();
		$built['records']['WER']->setTrackArtist(null);
		$ctx = ValidationContext::forTransmission($built['transmission'])->setProfiles($profile)->setReportUnverifiable(false);
		$ids = $this->ids((new TransmissionValidator())->validate($built['transmission'], $ctx));
		$this->assertContains('PRS:WER-F1', $ids);
		$this->assertNotContains('PRS:FILE-E1', $ids, 'Rev5 is accepted');

		$rev2 = ExampleCrd30TransmissionBuilder::build(2)['transmission'];
		$ctx = ValidationContext::forTransmission($rev2)->setProfiles($profile)->setReportUnverifiable(false);
		$this->assertContains('PRS:FILE-E1', $this->ids((new TransmissionValidator())->validate($rev2, $ctx)), 'Rev2 is not accepted');

		$built = ExampleCrdTransmissionBuilder::build();
		$built['records']['ESI']->setExploitationSourceIdentifier('UNUSED');
		$ctx = ValidationContext::forTransmission($built['transmission'])->setProfiles($profile)->setReportUnverifiable(false);
		$ids = $this->ids((new TransmissionValidator())->validate($built['transmission'], $ctx));
		$this->assertNotContains('ESI-R2', $ids, 'suppressed by the profile for every CRD version');
		$this->assertContains('WEP-F3', $ids, 'but the WEP still points nowhere');
	}
}
