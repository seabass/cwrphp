<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Data;

use PHPUnit\Framework\TestCase;
use Cwrphp\Data\DataElement;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Cwrphp\Exception\InvalidArgumentException;

final class DataElementTest extends TestCase
{
	private function element(string $format, int $size, array $extra = []): DataElement
	{
		return new DataElement(array_merge([
			'key' => 'Test',
			'Name' => 'Test',
			'Start' => 1,
			'Size' => $size,
			'Format' => $format,
			'Required' => RequiredData::REQUIRED_TYPE_OPTIONAL,
		], $extra));
	}

	// --- Time / duration: stored as seconds, written as HHMMSS

	public function testTimeAcceptsSecondsAndWritesHHMMSS(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_TIME, 6);
		$e->setValue(600);
		$this->assertSame(600, $e->getRawValue());
		$this->assertSame('001000', $e->getFormattedValue());

		$e->setValue(3723);
		$this->assertSame('010203', $e->getFormattedValue());
	}

	public function testTimeParsesHHMMSSFromFile(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_TIME, 6);
		$e->setValue('000129');
		$this->assertSame(89, $e->getRawValue());
		$this->assertSame('000129', $e->getFormattedValue());

		$e->setValue('045020');
		$this->assertSame(4 * 3600 + 50 * 60 + 20, $e->getRawValue());
		$this->assertSame('045020', $e->getFormattedValue());
	}

	public function testTimeParsesColonNotationAndIntervals(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_TIME, 6);
		$e->setValue('1:02:03');
		$this->assertSame(3723, $e->getRawValue());
		$e->setValue('4:05');
		$this->assertSame(245, $e->getRawValue());
		$e->setValue(new \DateInterval('PT1H30M'));
		$this->assertSame('013000', $e->getFormattedValue());
	}

	public function testEmptyTimeIsZeroFilled(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_TIME, 6);
		$this->assertSame('000000', $e->getFormattedValue());
		$e->setValue('      ');
		$this->assertNull($e->getRawValue());
		$this->assertSame('000000', $e->getFormattedValue());
	}

	// --- Dates

	public function testDateAcceptsVariousInputsAndWritesYYYYMMDD(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_DATE, 8);
		$e->setValue('2017-04-27');
		$this->assertSame('20170427', $e->getFormattedValue());
		$e->setValue('20170427');
		$this->assertInstanceOf(\DateTimeInterface::class, $e->getRawValue());
		$this->assertSame('20170427', $e->getFormattedValue());
		$e->setValue(new \DateTime('2001-01-02'));
		$this->assertSame('20010102', $e->getFormattedValue());
	}

	public function testEmptyDateIsZeroFilledNotToday(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_DATE, 8);
		$this->assertSame('00000000', $e->getFormattedValue());
		$e->setValue('');
		$this->assertNull($e->getRawValue());
		$e->setValue('00000000');
		$this->assertNull($e->getRawValue());
		$this->assertSame('00000000', $e->getFormattedValue());
	}

	public function testInvalidDateIsKeptForValidation(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_DATE, 8);
		$e->setValue('20171399');
		$this->assertSame('20171399', $e->getRawValue());
		$this->assertSame('20171399', $e->getFormattedValue());
	}

	// --- Boolean / Flag

	public function testBooleanAndFlag(): void
	{
		$b = $this->element(FormatData::FORMAT_TYPE_BOOLEAN, 1);
		$this->assertSame(' ', $b->getFormattedValue(), 'unset boolean is blank');
		$b->setValue(true);
		$this->assertSame('Y', $b->getFormattedValue());
		$b->setValue('N');
		$this->assertFalse($b->getRawValue());
		$this->assertSame('N', $b->getFormattedValue());
		$b->setValue('X');
		$this->assertSame('X', $b->getFormattedValue(), 'invalid value kept for validation');

		$f = $this->element(FormatData::FORMAT_TYPE_FLAG, 1);
		$f->setValue('u');
		$this->assertSame('U', $f->getFormattedValue());
		$f->setValue(false);
		$this->assertSame('N', $f->getFormattedValue());
		$f->setValue(null);
		$this->assertSame(' ', $f->getFormattedValue());
	}

	// --- Numeric

	public function testNumericIsRightJustifiedZeroFilled(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_NUMERIC, 5);
		$this->assertSame('00000', $e->getFormattedValue());
		$e->setValue(42);
		$this->assertSame('00042', $e->getFormattedValue());
		$e->setValue('00042');
		$this->assertSame(42, $e->getRawValue());
		$e->setValue(0);
		$this->assertSame(0, $e->getRawValue());
		$this->assertSame('00000', $e->getFormattedValue());
	}

	// --- Alphanumeric

	public function testAlphanumericIsUpperCaseAsciiLeftJustified(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_ALPHANUMERIC, 12);
		$e->setValue("  Héllo wörld ");
		$this->assertSame('HELLO WORLD ', $e->getFormattedValue());
		$e->setValue('This title is far too long');
		$this->assertSame(12, strlen($e->getFormattedValue()));
		$this->assertSame('THIS TITLE I', $e->getFormattedValue());
		$e->setValue("(SITTIN' ON) THE DOCK");
		$this->assertSame("(SITTIN' ON)", $e->getFormattedValue(), 'punctuation is preserved');
	}

	// --- Lookup

	public function testLookupKeepsCodeAndReportsMatch(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_LOOKUP, 2, ['LookupTable' => 'PublisherType']);
		$e->setValue('e');
		$this->assertSame('E', $e->getRawValue());
		$this->assertSame('E ', $e->getFormattedValue());
		$this->assertTrue($e->lookupMatches());
		$e->setValue('ZZ');
		$this->assertSame('ZZ', $e->getFormattedValue(), 'unknown code is kept, not dropped');
		$this->assertFalse($e->lookupMatches());
	}

	public function testNumericLookupIsZeroFilled(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_LOOKUP, 3, ['LookupTable' => 'SocietyCode', 'LookupNumeric' => true]);
		$e->setValue(10);
		$this->assertSame('010', $e->getFormattedValue());
		$this->assertTrue($e->lookupMatches());
		$e->setValue('010');
		$this->assertSame(10, $e->getRawValue());
		$this->assertSame('   ', $this->element(FormatData::FORMAT_TYPE_LOOKUP, 3, ['LookupTable' => 'SocietyCode'])->getFormattedValue());
		$this->assertSame('000', $e->setValue(null) ?? $e->getFormattedValue());
	}

	public function testDynamicValueIsParsedLikeSetValue(): void
	{
		$e = $this->element(FormatData::FORMAT_TYPE_TIME, 6, ['DynamicValue' => fn() => '000130']);
		$this->assertSame(90, $e->getRawValue());
		$e->disableDynamicValue();
		$e->setValue(5);
		$this->assertSame(5, $e->getRawValue());
	}

	public function testBadFormatThrows(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->element('Q', 1);
	}
}
