<?php

declare(strict_types=1);

namespace Cwrphp\Tests\System;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\FileInterface;
use Cwrphp\Exception\ParseException;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;

final class FileInterfaceTest extends TestCase
{
	public function testParseFilename(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW060001EMI_044.V21');
		$this->assertSame(6, $fi->getYear());
		$this->assertSame(1, $fi->getSequenceNumber());
		$this->assertSame('EMI', $fi->getSenderSocietyCode());
		$this->assertSame('044', $fi->getReceiverSocietyCode());
		$this->assertSame(2.1, $fi->getVersion());
		$this->assertSame('CW060001EMI_044.V21', $fi->getFilename());
	}

	public function testParseFilenameToleratesPathsAndLowerCase(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('/some/dir/cw250041rmm_000_redacted.v22');
		$this->assertSame(25, $fi->getYear());
		$this->assertSame(41, $fi->getSequenceNumber());
		$this->assertSame('RMM', $fi->getSenderSocietyCode());
		$this->assertSame('000', $fi->getReceiverSocietyCode());
		$this->assertSame(2.2, $fi->getVersion());
	}

	public function testFilenameFromTransmission(): void
	{
		$built = ExampleTransmissionBuilder::build();
		$fi = new FileInterface();
		$fi->setTransmission($built['transmission']);
		$fi->setSequenceNumber(1);
		$this->assertSame('CW250001MTC_000.V22', $fi->setFilenameFromTransmission());

		$fi->setReceiverSocietyCode('10');
		$this->assertSame('CW250001MTC_010.V22', $fi->setFilenameFromTransmission(), 'receiver society codes are 3 digits');
	}

	public function testUnknownRecordTypeThrowsInStrictMode(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW250001MTC_000.V22');
		$this->expectException(ParseException::class);
		$fi->parseString("HDRPB817344242MATERIA COLLECTIONS\nXYZ garbage\n");
	}

	public function testUnknownRecordTypeIsCollectedInLenientMode(): void
	{
		$fi = (new FileInterface())->setStrict(false);
		$fi->parseFilename('CW250001MTC_000.V22');
		$fi->parseString("HDRPB817344242MATERIA COLLECTIONS\n\nXYZ garbage\nGRHNWR0000102.200000000000\n");
		$errors = $fi->getParseErrors();
		$this->assertCount(1, $errors);
		$this->assertSame(3, $errors[0]->getLineNumber());
		$this->assertStringContainsString('XYZ', $errors[0]->getMessage());
	}

	public function testDetailRecordOutsideTransactionIsAnError(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW250001MTC_000.V22');
		$this->expectException(ParseException::class);
		$this->expectExceptionMessage('outside of a transaction');
		$fi->parseString("HDRPB817344242MATERIA COLLECTIONS\nGRHNWR0000102.200000000000\nSPU0000000000000001\n");
	}

	public function testEachImplementedVersionGetsItsOwnModel(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW140001UN_LOU.V21');
		$this->assertInstanceOf(\Cwrphp\Model\CWR21\Structure\Transmission::class, $fi->createTransmission());
		$this->assertNull($fi->getModelVersionFallback());

		$fi = new FileInterface();
		$fi->parseFilename('CW250041RMM_000.V22');
		$this->assertInstanceOf(\Cwrphp\Model\CWR22\Structure\Transmission::class, $fi->createTransmission());
		$this->assertNull($fi->getModelVersionFallback());
	}

	public function testOlderFileVersionFallsBackToTheOldestNewerModel(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW060001EMI_044.V20');
		$this->assertInstanceOf(\Cwrphp\Model\CWR21\Structure\Transmission::class, $fi->createTransmission());
		$this->assertSame(2.1, $fi->getModelVersionFallback());
	}
}
