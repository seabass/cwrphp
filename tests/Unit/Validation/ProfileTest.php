<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Validation;

use PHPUnit\Framework\TestCase;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\ValidationReport;
use Cwrphp\Validation\Profile\FormatVersion;
use Cwrphp\Validation\Profile\ProfileRegistry;
use Cwrphp\Validation\Profile\ProfileRule;
use Cwrphp\Validation\Profile\SocietyProfile;
use Cwrphp\Validation\Profile\VersionRange;
use Cwrphp\Validation\Profile\Societies\GemaProfile;
use Cwrphp\Validation\Profile\Societies\TheMlcProfile;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;

final class ProfileTest extends TestCase
{
	private function ids(ValidationReport $report): array
	{
		$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations());
		sort($ids);
		return array_values(array_unique($ids));
	}

	public function testVersionRanges(): void
	{
		$v22r1 = FormatVersion::cwr(2.2, 1);
		$v21 = FormatVersion::cwr(2.1);
		$unknown = FormatVersion::cwr(null);
		$crd = new FormatVersion(FormatVersion::CRD, 1.0);

		$this->assertTrue(VersionRange::any()->matches($crd));
		$this->assertTrue(VersionRange::cwr()->matches($v21));
		$this->assertFalse(VersionRange::cwr()->matches($crd));
		$this->assertTrue(VersionRange::cwr(2.2)->matches($v22r1));
		$this->assertFalse(VersionRange::cwr(2.2)->matches($v21));
		$this->assertTrue(VersionRange::cwr(2.2)->revisions(1, 2)->matches($v22r1));
		$this->assertFalse(VersionRange::cwr(2.2)->revisions(2)->matches($v22r1));
		$this->assertTrue(VersionRange::cwr(2.2)->revisions(2)->matches(FormatVersion::cwr(2.2)), 'unknown revision matches');
		$this->assertTrue(VersionRange::cwr()->from(2.1)->to(2.2)->matches($v21));
		$this->assertFalse(VersionRange::cwr()->from(2.2)->matches($v21));
		$this->assertTrue(VersionRange::cwr(2.2)->matches($unknown), 'unknown version matches');
		$this->assertSame('CWR 2.2 Rev 1', (string) $v22r1);
	}

	public function testRegistryResolvesReceivers(): void
	{
		$registry = ProfileRegistry::builtIn();
		$this->assertInstanceOf(TheMlcProfile::class, $registry->forReceiver(Society::HFA));
		$this->assertInstanceOf(GemaProfile::class, $registry->forReceiver(Society::GEMA));
		$this->assertNull($registry->forReceiver(Society::ASCAP));
		$this->assertCount(1, $registry->forReceivers([34, 34, 10]));
	}

	public function testProfileIsLoadedForTheReceiver(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['transmission']->setReceiverSocietyCode('034');

		$ctx = ValidationContext::forTransmission($built['transmission']);
		$this->assertSame(['MLC'], array_map(fn($p) => $p->getName(), $ctx->getProfiles()));
		$this->assertSame(2.2, $ctx->getFormatVersion()->getVersion());
		$this->assertSame(1, $ctx->getFormatVersion()->getRevision());

		$report = (new TransmissionValidator())->validate($built['transmission'], $ctx);
		$this->assertTrue($report->isValid(), (string) $report);
		$this->assertTrue($report->isClean(), (string) $report);
	}

	public function testMlcRejectsUnknownControlledPartiesAndMissingUsTerritory(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['transmission']->setReceiverSocietyCode('034');
		$built['records']['SPU']->setPublisherName('COPYRIGHT CONTROL');
		$built['records']['SPT']->setTISNumericCode(276); // Germany only

		$report = (new TransmissionValidator())->validate($built['transmission']);
		$ids = $this->ids($report);
		$this->assertContains('MLC:SPU-R1', $ids);
		$this->assertContains('MLC:NWR-T1', $ids, 'no accepted territory: NP');
		$this->assertFalse($report->isValid());
	}

	public function testMlcEditsDoNotRunForOtherReceivers(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['transmission']->setReceiverSocietyCode('010');
		$built['records']['SPU']->setPublisherName('COPYRIGHT CONTROL');

		$report = (new TransmissionValidator())->validate($built['transmission']);
		$this->assertNotContains('MLC:SPU-R1', $this->ids($report));

		$ctx = ValidationContext::forTransmission($built['transmission'])->setReceivingSocieties(34)->withoutProfiles();
		$report = (new TransmissionValidator())->validate($built['transmission'], $ctx);
		$this->assertNotContains('MLC:SPU-R1', $this->ids($report), 'profiles disabled');
	}

	public function testAcceptedVersions(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$validator = new TransmissionValidator();

		$ctx = ValidationContext::forTransmission($built['transmission'])->setReceivingSocieties(34)->setFileVersion(3.1);
		$report = $validator->validate($built['transmission'], $ctx);
		$this->assertContains('MLC:FILE-E1', $this->ids($report));
		$this->assertSame('ER', $report->getWorstLevel());

		$ctx = ValidationContext::forTransmission($built['transmission'])->setReceivingSocieties(Society::GEMA)->setFileVersion(2.1)->setFileRevision(null);
		$report = $validator->validate($built['transmission'], $ctx);
		$this->assertContains('GEMA:FILE-E1', $this->ids($report), 'GEMA accepts 2.2 only');

		$ctx = ValidationContext::forTransmission($built['transmission'])->setReceivingSocieties(Society::GEMA);
		$this->assertNotContains('GEMA:FILE-E1', $this->ids($validator->validate($built['transmission'], $ctx)));
	}

	public function testCustomProfileCanSuppressOverrideAndDefault(): void
	{
		$profile = new class extends SocietyProfile {
			public function getSocietyCode(): int
			{
				return 999;
			}
			public function getName(): string
			{
				return 'HOUSE';
			}
			public function rules(): array
			{
				return [
					// publishers may own 100% PR under this receiver's rules
					ProfileRule::suppress('SPU-F13', 'NWR-T4', 'NWR-T11', 'NWR-T27'),
					// invalid Shares Change defaults to Y instead of N
					ProfileRule::default('SPT-F11', 'Y'),
					// a rule that only applies to 2.1 files
					ProfileRule::add('NWR', Edit::field(1, 'WorkTitle')->tr()->describe('2.1 only')->check(fn() => false))
						->forVersions(VersionRange::cwr(2.1)),
					// replace a spec edit with a stricter one
					ProfileRule::override('SWT-F10', Edit::field(10, 'SequenceNumber')->rr()->describe('house numbering')->check(fn() => 'house numbering applied')),
				];
			}
		};

		$built = ExampleTransmissionBuilder::build();
		$built['records']['SPU']->setPROwnershipShare(10000);
		$built['records']['SPT']->setSharesChange('X');

		$validator = new TransmissionValidator();
		$ctx = ValidationContext::forTransmission($built['transmission'])->setProfiles($profile);
		$report = $validator->validate($built['transmission'], $ctx);
		$ids = $this->ids($report);

		$this->assertNotContains('SPU-F13', $ids, 'suppressed by profile');
		$this->assertNotContains('HOUSE:NWR-F1', $ids, 'rule scoped to 2.1 does not apply to a 2.2 file');
		$this->assertContains('HOUSE:SWT-F10', $ids, 'override runs under the profile name');
		$this->assertNotContains('SWT-F10', $ids, 'overridden spec edit is suppressed');
		$this->assertContains('SPT-F11', $ids);

		$validator->applyDefaults($report);
		$this->assertSame('Y', $built['records']['SPT']->field('SharesChange')->getFormattedValue(), 'profile default applied');

		// profile-scoped rule applies to 2.1 files
		$ctx->setFileVersion(2.1);
		$this->assertContains('HOUSE:NWR-F1', $this->ids($validator->validate($built['transmission'], $ctx)));
	}

	public function testRegistryCanBeReplaced(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['transmission']->setReceiverSocietyCode('034');
		$built['records']['SPU']->setPublisherName('COPYRIGHT CONTROL');

		$ctx = ValidationContext::forTransmission($built['transmission'])->setProfileRegistry(ProfileRegistry::empty());
		$report = (new TransmissionValidator())->validate($built['transmission'], $ctx);
		$this->assertNotContains('MLC:SPU-R1', $this->ids($report));
	}
}
