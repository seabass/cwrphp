<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Validation;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\FileInterface;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\Level;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\ValidationReport;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;
use Cwrphp\Tests\Support\Fixtures;

final class TransmissionValidatorTest extends TestCase
{
	private function ids(ValidationReport $report): array
	{
		$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations());
		sort($ids);
		return array_values(array_unique($ids));
	}

	public function testValidRegistrationPasses(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$report = (new TransmissionValidator())->validate($built['transmission']);

		$this->assertTrue($report->isValid(), (string) $report);
		$this->assertTrue($report->isClean(), (string) $report);
		$this->assertGreaterThan(100, $report->getEditsEvaluated());
		// edits that need the IPI database or the society's files are reported as unverifiable, not failed
		$unverifiable = array_map(fn($v) => $v->getEdit()->getId(), $report->getUnverifiable());
		$this->assertContains('SWR-F9', $unverifiable);
		$this->assertContains('NWR-T13', $unverifiable);
	}

	public function testUnverifiableEditsCanBeSilenced(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$ctx = ValidationContext::forTransmission($built['transmission'])->setReportUnverifiable(false);
		$report = (new TransmissionValidator())->validate($built['transmission'], $ctx);
		$this->assertSame([], $report->getUnverifiable());
	}

	public function testShareTotalsAreChecked(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['SPU']->setPROwnershipShare(10000); // publisher may own at most 50% PR

		$report = (new TransmissionValidator())->validate($built['transmission']);
		$ids = $this->ids($report);

		$this->assertFalse($report->isValid());
		$this->assertContains('SPU-F13', $ids, 'PR ownership share above 50%');
		$this->assertContains('NWR-T4', $ids, 'publisher PR total above 50%');
		$this->assertContains('NWR-T11', $ids, 'ownership total not 100%');
		$this->assertSame(Level::TR, $report->getWorstLevel());
	}

	public function testZeroFilledIpiOnCollectingPublisherIsRejected(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['SPU']->setPublisherIPINameNumber('00000000000');

		$report = (new TransmissionValidator())->validate($built['transmission']);

		$this->assertContains('SPU-F40', $this->ids($report));
		$unverifiable = array_map(fn($v) => $v->getEdit()->getId(), $report->getUnverifiable());
		$this->assertNotContains('SPU-F10', $unverifiable, 'there is no IPI to look up');
	}

	public function testUnsetWriterSocietyIsNotPublicDomainAfterRoundTrip(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['SWR']->setPRAffiliationSocietyNumber(null);

		$fi = new FileInterface();
		$fi->parseFilename('CW260001MTC_000.V22');
		$parsed = $fi->parseString($built['transmission']->getFormattedText());

		$this->assertNotContains('NWR-T24', $this->ids((new TransmissionValidator())->validate($built['transmission'])));
		$this->assertNotContains('NWR-T24', $this->ids((new TransmissionValidator())->validate($parsed)), 'same verdict after writing and reading back');
	}

	public function testExplicitPublicDomainWriterSurvivesRoundTrip(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['SWR']->setPRAffiliationSocietyNumber(0);

		$fi = new FileInterface();
		$fi->parseFilename('CW260001MTC_000.V22');
		$parsed = $fi->parseString($built['transmission']->getFormattedText());

		$this->assertContains('NWR-T24', $this->ids((new TransmissionValidator())->validate($parsed)));
	}

	public function testMissingSwtAndPwrAreReported(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$NWR = $built['records']['NWR'];
		$writer = $NWR->createSWRRecord();
		$writer->setInterestedPartyNumber('W2')->setWriterLastName('Second')->setWriterDesignationCode('A')->setWriterIPINameNumber(123)
			->setPRAffiliationSocietyNumber(10)->setPROwnershipShare(0)->setMROwnershipShare(0);

		$report = (new TransmissionValidator())->validate($built['transmission']);
		$ids = $this->ids($report);
		$this->assertContains('SWR-R2', $ids, 'published writer without PWR');
		$this->assertContains('NWR-T20', $ids, 'controlled writer without SWT');
		$this->assertNotContains('NWR-T43', $ids, 'a second SWR block after a PWR is in sequence');
	}

	public function testOtherWriterBeforeControlledWriterIsOutOfSequence(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$NWR = $built['records']['NWR'];
		// OWR block must come after all SWR blocks; adding an SWR after an OWR breaks the order
		$NWR->createOWRRecord()->setWriterLastName('OTHER')->setWriterDesignationCode('A');
		$late = $NWR->createSWRRecord();
		$late->setInterestedPartyNumber('W3')->setWriterLastName('LATE')->setWriterDesignationCode('C')->setWriterIPINameNumber(7);

		$report = (new TransmissionValidator())->validate($built['transmission']);
		$this->assertContains('NWR-T43', $this->ids($report));
	}

	public function testRecordOrderIsChecked(): void
	{
		$built = ExampleTransmissionBuilder::build();
		// an ALT after the publisher block is fine; an SPU after an ALT is not
		$built['records']['NWR']->createALTRecord()->setAlternateTitle('OTHER TITLE')->setTitleType('AT');
		$late = $built['records']['NWR']->createSPURecord();
		$late->setPublisherSequenceNumber(2)->setInterestedPartyNumber('P2')->setPublisherName('LATE')->setPublisherType('E')->setPublisherIPINameNumber(5);

		$report = (new TransmissionValidator())->validate($built['transmission']);
		$this->assertContains('NWR-T43', $this->ids($report));
	}

	public function testSocietySpecificEditsOnlyApplyToTheReceiver(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$validator = new TransmissionValidator();

		$none = $validator->validate($built['transmission'], ValidationContext::forTransmission($built['transmission']));
		$this->assertNotContains('NWR-T30', $this->ids($none), 'GEMA edit must not fire without a GEMA receiver');

		$gema = $validator->validate($built['transmission'], ValidationContext::forTransmission($built['transmission'])->setReceivingSocieties(Society::GEMA));
		$this->assertContains('NWR-T30', $this->ids($gema), 'GEMA requires a GEMA publisher on the work');
		$this->assertNotContains('NWR-T41', $this->ids($gema), 'SACEM edit must not fire for a GEMA receiver');

		$ascap = $validator->validate($built['transmission'], ValidationContext::forTransmission($built['transmission'])->setReceivingSocieties('010'));
		$this->assertTrue($ascap->isValid(), (string) $ascap);
	}

	public function testReceiverIsTakenFromTheTransmission(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['transmission']->setReceiverSocietyCode('035');
		$report = (new TransmissionValidator())->validate($built['transmission']);
		$this->assertContains('NWR-T30', $this->ids($report));
	}

	public function testSuppressionAndCustomEdits(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['SPU']->setPROwnershipShare(10000);

		$ctx = ValidationContext::forTransmission($built['transmission'])->suppress('SPU-F13', 'NWR-T4', 'NWR-T11', 'NWR-T27');
		$report = (new TransmissionValidator())->validate($built['transmission'], $ctx);
		$this->assertTrue($report->isValid(), (string) $report);

		$ctx->addEdit('NWR', Edit::field(900, 'WorkTitle')->tr()->describe('Title must mention Undertale')
			->check(fn($r) => str_contains(strtoupper((string) $r->getWorkTitle()), 'UNDERTALE')));
		$report = (new TransmissionValidator())->validate($built['transmission'], $ctx);
		$this->assertSame(['NWR-F900'], $this->ids($report));
	}

	public function testFieldRejectionsCanApplyDefaults(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$spt = $built['records']['SPT'];
		$spt->setSharesChange('X'); // FR edit 11: must be Y or N, default N

		$validator = new TransmissionValidator();
		$report = $validator->validate($built['transmission']);
		$this->assertTrue($report->isValid(), 'FR violations do not reject the file');
		$this->assertCount(1, $report->getFieldRejections());
		$this->assertSame('SPT-F11', $report->getFieldRejections()[0]->getEdit()->getId());

		$this->assertSame(1, $validator->applyDefaults($report));
		$this->assertSame('N', $spt->field('SharesChange')->getFormattedValue());
		$this->assertTrue($validator->validate($built['transmission'])->isClean());
	}

	public function testControlRecordCountsAreChecked(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW00000000_000.V22');
		$T = $fi->parseString(file_get_contents(dirname(__DIR__, 2) . '/fixtures/CW00000000_000.V22'));

		$report = (new TransmissionValidator())->validate($T, ValidationContext::forTransmission($T)->setReportUnverifiable(false));
		$ids = $this->ids($report);
		$this->assertContains('GRH-F2', $ids, 'file was written with group id 0');
		$this->assertContains('GRT-F3', $ids, 'record count in the file is wrong');
		$this->assertContains('TRL-F3', $ids);
	}

	public function testOlderFilesSkipEditsForNewerFields(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW150041RMM_000_REDACTED.V21');
		$T = $fi->parseString(file_get_contents(Fixtures::require('CW150041RMM_000_REDACTED.V21')));

		$ctx = ValidationContext::forTransmission($T)->setReportUnverifiable(false);
		$this->assertSame(2.1, $ctx->getFileVersion());
		$report = (new TransmissionValidator())->validate($T, $ctx);
		$ids = $this->ids($report);
		$this->assertNotContains('REC-F18', $ids, 'ISRC Validity is a 2.2 field');
		$this->assertNotContains('PWR-F7', $ids, 'Publisher Sequence # on PWR is a 2.2 field');
		$this->assertNotContains('GRH-F4', $ids, 'a 2.1 file declares 02.10');
	}

	public function testReportSerialises(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$built['records']['SPU']->setPROwnershipShare(10000);
		$report = (new TransmissionValidator())->validate($built['transmission']);

		$json = json_decode(json_encode($report), true);
		$this->assertFalse($json['valid']);
		$this->assertSame('SPU-F13', $json['violations'][0]['id']);
		$this->assertSame('TR', $json['violations'][0]['level']);
		$this->assertStringContainsString('INVALID', $report->getSummary());
		$this->assertStringContainsString('SPU-F13 SPU #1 PROwnershipShare ["10000"]', (string) $report);
	}

	public function testSingleRecordFacadeStillWorks(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$hdr = $built['records']['HDR'];
		$validator = $hdr->getValidator();
		$this->assertTrue($validator->isValid());

		$built['transmission']->setSenderName('MATERIA WHATEVER');
		$validator->validate();
		$this->assertFalse($validator->isValid(), 'sender name must match the sender table');

		$validator->addRuleNumberSuppression('5');
		$this->assertTrue($validator->isValid());
		$validator->removeRuleNumberSuppression('5');
		$this->assertFalse($validator->isValid());
	}
}
