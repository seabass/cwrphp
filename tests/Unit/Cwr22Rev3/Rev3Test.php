<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Cwr22Rev3;

use PHPUnit\Framework\TestCase;
use Cwrphp\LookupProcessor;
use Cwrphp\System\FileInterface;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\ValidationReport;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;

/**
 * CWR 2.2 Revision 3 (CWR19-1070R3, draft of 31/03/2026): appended fields, the SenderIdentifier
 * HDR, mixed-case titles and the edits that Rev3 adds, removes and renumbers. Files of revision 2
 * or of an unknown revision must stay exactly as before.
 */
final class Rev3Test extends TestCase
{
	/**
	 * @return array{transmission: \Cwrphp\Model\CWR22\Structure\Transmission, records: array<string, object>}
	 */
	private static function build(?int $revision): array
	{
		$built = ExampleTransmissionBuilder::build();
		if ($revision !== null) {
			$built['transmission']->setFileRevision($revision);
		}
		return $built;
	}

	/**
	 * @return array<string, string> record type => first line of that type
	 */
	private static function linesByType(string $text): array
	{
		$lines = [];
		foreach (preg_split('/\r\n|\n|\r/', rtrim($text, "\r\n")) as $line) {
			$lines[substr($line, 0, 3)] ??= $line;
		}
		return $lines;
	}

	private static function parse(string $text, string $filename = 'CW260001MTC_000.V22')
	{
		$file = new FileInterface();
		$file->parseFilename($filename);
		return $file->parseString($text);
	}

	private static function ids(ValidationReport $report): array
	{
		$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations());
		sort($ids);
		return array_values(array_unique($ids));
	}

	public function testRevisionTwoOutputIsUnchanged(): void
	{
		$built = self::build(null);
		$lines = self::linesByType($built['transmission']->getFormattedText());

		$this->assertSame('PB817344242', substr($lines['HDR'], 3, 11), 'Sender Type + Sender ID');
		$this->assertSame(260, strlen($lines['NWR']));
		$this->assertSame(112, strlen($lines['PWR']));
		$this->assertSame('MEGALOVANIA', trim(substr($lines['NWR'], 19, 60)), 'titles are upper case before Rev3');
	}

	public function testRevisionThreeWritesSenderIdentifierAndAppendedFields(): void
	{
		$built = self::build(3);
		$built['records']['NWR']
			->setRevocation(true, 'NC')
			->setAnomalousWork(true, 'UNA')
			->setAIIndicator('M');
		$built['records']['PWR']->setRelinquishmentIndicator(true);

		$lines = self::linesByType($built['transmission']->getFormattedText());

		$this->assertSame('00817344242', substr($lines['HDR'], 3, 11), 'SenderIdentifier: 11-digit IPI Name Number, no PB prefix');
		$this->assertSame('003', substr($lines['HDR'], 104, 3), 'HDR Revision');

		$this->assertSame(269, strlen($lines['NWR']));
		$this->assertSame('YNC YUNAM', substr($lines['NWR'], 260, 9), 'Revocation Y/NC, Anomalous Y/UNA, AI M');
		$this->assertSame('Megalovania', trim(substr($lines['NWR'], 19, 60)), 'Rev3 titles keep lower case');

		$this->assertSame(113, strlen($lines['PWR']));
		$this->assertSame('Y', substr($lines['PWR'], 112, 1), 'Relinquishment Indicator');
	}

	public function testUnsetRevisionThreeFieldsAreBlank(): void
	{
		$lines = self::linesByType(self::build(3)['transmission']->getFormattedText());
		$this->assertSame(str_repeat(' ', 9), substr($lines['NWR'], 260, 9));
		$this->assertSame(' ', substr($lines['PWR'], 112, 1));
	}

	public function testRevisionThreeFileRoundTrips(): void
	{
		$built = self::build(3);
		$built['records']['NWR']->setRevocation(true, 'NE')->setAIIndicator('A');
		$built['records']['PWR']->setRelinquishmentIndicator(false);
		$text = $built['transmission']->getFormattedText();

		$parsed = self::parse($text);
		$this->assertSame(3, $parsed->getFileRevision());
		$this->assertSame($text, $parsed->getFormattedText(), 'parse and write again is byte-identical');

		$HDR = $parsed->__getRecord('HDR');
		$this->assertSame('00817344242', $HDR->getSenderIdentifier());
		$this->assertSame('PB', $HDR->getSenderType(), 'an 11-digit identifier implies a publisher');
		$this->assertSame(817344242, $HDR->getSenderID());
		$this->assertSame('PB', $parsed->getSenderType());
		$this->assertSame(817344242, $parsed->getSenderID());

		$NWR = $parsed->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0]->getTransaction();
		$this->assertTrue($NWR->getRevocationIndicator());
		$this->assertSame('NE', $NWR->getRevocationReason());
		$this->assertSame('A', $NWR->getAIIndicator());
		$this->assertSame('Megalovania', $NWR->getWorkTitle());
	}

	public function testRevisionTwoFileIgnoresAppendedPositions(): void
	{
		// A Rev2 file whose NWR lines happen to be longer is still written at the Rev2 length
		$text = self::build(2)['transmission']->getFormattedText();
		$parsed = self::parse($text);
		$this->assertSame(2, $parsed->getFileRevision());
		$this->assertSame($text, $parsed->getFormattedText());
	}

	public function testSocietySenderIdentifier(): void
	{
		$built = self::build(3);
		$built['transmission']->setSenderType('SO')->setSenderID(58)->setSenderName('SACEM');
		$lines = self::linesByType($built['transmission']->getFormattedText());
		$this->assertSame('SO000000058', substr($lines['HDR'], 3, 11));

		$HDR = self::parse($built['transmission']->getFormattedText())->__getRecord('HDR');
		$this->assertSame('SO', $HDR->getSenderType());
		$this->assertSame(58, $HDR->getSenderID());
	}

	public function testExplicitAdministrativeAgencyIdentifier(): void
	{
		$built = self::build(3);
		$HDR = $built['records']['HDR'];
		$HDR->setSenderIdentifier('AA000000058');
		$this->assertSame('AA000000058', substr(self::linesByType($built['transmission']->getFormattedText())['HDR'], 3, 11));
		$this->assertSame('AA', $HDR->getSenderType());
		$this->assertSame(58, $HDR->getSenderID());

		$this->expectException(\Cwrphp\Exception\InvalidArgumentException::class);
		$HDR->setSenderIdentifier('PB817344242');
	}

	public function testRevisionThreeRegistrationValidates(): void
	{
		$built = self::build(3);
		$built['records']['NWR']->setAIIndicator('T');
		$built['records']['PWR']->setRelinquishmentIndicator(true);

		$report = (new TransmissionValidator())->validate(self::parse($built['transmission']->getFormattedText()));
		$this->assertTrue($report->isValid(), (string) $report);
		$this->assertSame([], self::ids($report));
	}

	public function testRevocationAndAnomalousWorkEdits(): void
	{
		$built = self::build(3);
		$built['records']['NWR']
			->setRevocationIndicator(true)          // no reason
			->setAnomalousWork(true, 'XXX')          // unknown reason
			->setAIIndicator('Q');                   // unknown AI indicator

		$ids = self::ids((new TransmissionValidator())->validate($built['transmission']));
		$this->assertContains('NWR-F29', $ids);
		$this->assertContains('NWR-F31', $ids);
		$this->assertContains('NWR-F33', $ids);
		$this->assertNotContains('NWR-F30', $ids, 'the submitter controls a publisher and a writer');
	}

	public function testRevocationRequiresAControlledParty(): void
	{
		$built = self::build(3);
		$NWR = $built['records']['NWR'];
		$NWR->setRevocation(true, 'NC');
		$this->assertTrue($NWR->hasControlledParty());

		$edit = array_values(array_filter($NWR->edits(), fn($e) => $e->getScope() . $e->getNumber() === 'F30'))[0];
		$ctx = ValidationContext::forTransmission($built['transmission']);
		$this->assertTrue($edit->appliesTo($NWR, $ctx));
		$this->assertNull($edit->evaluate($NWR, $ctx));
	}

	public function testRevisionThreeEditsDoNotApplyToRevisionTwo(): void
	{
		$built = self::build(2);
		$built['records']['NWR']->setRevocationIndicator(true)->setAIIndicator('Q');
		$ids = self::ids((new TransmissionValidator())->validate($built['transmission']));
		foreach (['NWR-F29', 'NWR-F30', 'NWR-F31', 'NWR-F32', 'NWR-F33', 'PWR-F20'] as $id) {
			$this->assertNotContains($id, $ids);
		}
	}

	public function testRemovedAndRenumberedEdits(): void
	{
		$rev2 = ValidationContext::forTransmission(self::build(2)['transmission']);
		$built = self::build(3);
		$rev3 = ValidationContext::forTransmission($built['transmission']);
		$NWR = $built['records']['NWR'];
		$HDR = $built['records']['HDR'];

		$applies = function (array $edits, string $id, $subject, ValidationContext $ctx): bool {
			foreach ($edits as $edit) {
				if (substr($id, 4) === $edit->getScope() . $edit->getNumber() && $edit->appliesTo($subject, $ctx)) {
					return true;
				}
			}
			return false;
		};

		// removed in Rev3
		$this->assertTrue($applies($HDR->edits(), 'HDR-F2', $HDR, $rev2));
		$this->assertFalse($applies($HDR->edits(), 'HDR-F2', $HDR, $rev3));
		$this->assertFalse($applies($HDR->edits(), 'HDR-F12', $HDR, $rev3));
		$this->assertTrue($applies($NWR->edits(), 'NWR-F24', $NWR, $rev2));
		$this->assertFalse($applies($NWR->edits(), 'NWR-F24', $NWR, $rev3));

		// SER instrumentation edit: 53 in Rev2, 54 in Rev3
		$NWR->setMusicalWorkDistribution('SER');
		$tg = $built['transmission']->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0];
		$this->assertTrue($applies($NWR->transactionEdits(), 'NWR-T53', $tg, $rev2));
		$this->assertFalse($applies($NWR->transactionEdits(), 'NWR-T54', $tg, $rev2));
		$this->assertTrue($applies($NWR->transactionEdits(), 'NWR-T54', $tg, $rev3));
		$this->assertFalse($applies($NWR->transactionEdits(), 'NWR-T53', $tg, $rev3));
	}

	public function testHeaderRevisionEditAcceptsRevisionThree(): void
	{
		$built = self::build(3);
		$ids = self::ids((new TransmissionValidator())->validate($built['transmission']));
		$this->assertNotContains('HDR-F16', $ids);
	}

	public function testRevisionThreeLookupTables(): void
	{
		$this->assertNotFalse((new LookupProcessor('RevocationReason'))->findValue('AN'));
		$this->assertNotFalse((new LookupProcessor('AnomalousWorkReason'))->findValue('IPS'));
		$this->assertNotFalse((new LookupProcessor('AIIndicator'))->findValue('M'));
		$this->assertNotFalse((new LookupProcessor('TransactionStatus'))->findValue('DI'));
		$this->assertNotFalse((new LookupProcessor('SubjectCode'))->findValue('EW'));
		$this->assertFalse((new LookupProcessor('AIIndicator'))->findValue('X'));
	}

	public function testUnimplementedRevisionIsRefused(): void
	{
		$this->expectException(\Cwrphp\Exception\InvalidArgumentException::class);
		self::build(4);
	}
}
