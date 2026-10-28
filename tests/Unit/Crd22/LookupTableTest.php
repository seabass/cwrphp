<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Crd22;

use PHPUnit\Framework\TestCase;
use Cwrphp\LookupProcessor;
use Cwrphp\Model\CRD22\LookupTable\DistributionCategory;
use Cwrphp\Model\CRD22\LookupTable\IpiRightCode;

final class LookupTableTest extends TestCase
{
	public function testNamespacedTablesResolveWithSharedFallback(): void
	{
		$this->assertInstanceOf(DistributionCategory::class, (new LookupProcessor('CRD22\\DistributionCategory'))->getLookupTable());
		$this->assertInstanceOf(\Cwrphp\Model\CWR22\LookupTable\Currency::class, (new LookupProcessor('CRD22\\Currency'))->getLookupTable(), 'falls back to the shared table');
		$this->assertInstanceOf(\Cwrphp\Model\CWR22\LookupTable\Tis::class, (new LookupProcessor('CRD22\\Tis'))->getLookupTable());
		$this->assertTrue(LookupProcessor::exists('CRD22\\SaleType'));
		$this->assertFalse(LookupProcessor::exists('CRD22\\NoSuchTable'));
	}

	public function testUnknownTableThrows(): void
	{
		$this->expectException(\Cwrphp\Exception\LookupException::class);
		new LookupProcessor('CRD22\\NoSuchTable');
	}

	public function testDistributionCategories(): void
	{
		$table = new DistributionCategory();
		$this->assertSame('Radio', $table->findValue('20')['description']);
		$this->assertSame('Radio', $table->findValue(20)['description']);
		$this->assertNotContains('48', $table->codesFor(2.2), 'user generated content is a 3.0 category');
		$this->assertContains('48', $table->codesFor(3.0));
		$this->assertContains('10', $table->codesFor(2.2));
		$this->assertSame('20', $table->currentCode('22'), 'satellite radio merged into radio');
		$this->assertSame('45', $table->currentCode('44'));
		$this->assertSame('10', $table->currentCode('10'));
		$this->assertNull($table->currentCode('43'), 'withdrawn without replacement');
		$this->assertNull($table->currentCode('99'));
	}

	public function testIpiRightCodes(): void
	{
		$table = new IpiRightCode();
		$this->assertSame('PER', $table->findValue('PR')['category']);
		$this->assertContains('MR', $table->codesForCategory('MEC'));
		$this->assertNotContains('MR', $table->codesForCategory('PER'));
		$both = $table->codesForCategory('BOT');
		$this->assertContains('MR', $both);
		$this->assertContains('PR', $both);
		$this->assertNotContains('SY', $both);
	}

	public function testErrorTypeAcceptsRuleNumbers(): void
	{
		$table = (new LookupProcessor('CRD22\\ErrorType'))->getLookupTable();
		$this->assertNotFalse($table->findValue('REQ'));
		$this->assertStringContainsString('rule number 14', $table->findValue('V14'));
		$this->assertFalse($table->findValue('V1'));
	}
}
