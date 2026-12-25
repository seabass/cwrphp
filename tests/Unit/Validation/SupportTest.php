<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Validation;

use PHPUnit\Framework\TestCase;
use Cwrphp\Validation\Support\Identifiers;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\Validation\Support\Territories;
use Cwrphp\Validation\Support\CharacterSets;
use Cwrphp\Validation\Society;

final class SupportTest extends TestCase
{
	public function testIswc(): void
	{
		$this->assertTrue(Identifiers::isValidIswc('T-034.524.680-1'));
		$this->assertTrue(Identifiers::isValidIswc('T0345246801'));
		$this->assertFalse(Identifiers::isValidIswc('T0345246802'), 'wrong check digit');
		$this->assertFalse(Identifiers::isValidIswc('X0345246801'));
		$this->assertFalse(Identifiers::isValidIswc(''));
	}

	public function testIsrcAndEan(): void
	{
		$this->assertTrue(Identifiers::isValidIsrc('USRC17607839'));
		$this->assertTrue(Identifiers::isValidIsrc('US-RC1-76-07839'));
		$this->assertFalse(Identifiers::isValidIsrc('USRC1760783'));
		$this->assertTrue(Identifiers::isValidEan('4006381333931'));
		$this->assertFalse(Identifiers::isValidEan('4006381333932'));
	}

	public function testMod3736(): void
	{
		// Published EIDR example: 10.5240/7791-8534-2C23-9030-8610-5
		$this->assertSame('5', Identifiers::mod3736CheckCharacter('779185342C2390308610'));
		$this->assertTrue(Identifiers::isValidEidr('779185342C2390308610', '5'));
		$body = '0000000012345678ABCD';
		$check = Identifiers::mod3736CheckCharacter($body);
		$this->assertTrue(Identifiers::isValidEidr($body, $check));
		$this->assertFalse(Identifiers::isValidEidr($body, $check === 'A' ? 'B' : 'A'));

		$root = '000000018947';
		$episode = '0000';
		$check1 = Identifiers::mod3736CheckCharacter($root . $episode);
		$this->assertTrue(Identifiers::isValidIsan($root, $episode, $check1));
		$version = '00000000';
		$this->assertTrue(Identifiers::isValidIsan($root, $episode, $check1, $version, Identifiers::mod3736CheckCharacter($root . $episode . $version)));
		$this->assertFalse(Identifiers::isValidIsan($root, $episode, $check1, $version, '?'));
	}

	public function testShares(): void
	{
		$this->assertTrue(Shares::equalsWithinTolerance(10006, Shares::FULL));
		$this->assertFalse(Shares::equalsWithinTolerance(10007, Shares::FULL));
		$this->assertTrue(Shares::zeroOrAtLeast(0, Shares::HALF));
		$this->assertTrue(Shares::zeroOrAtLeast(4994, Shares::HALF));
		$this->assertFalse(Shares::zeroOrAtLeast(4993, Shares::HALF));
		$this->assertSame('50.00%', Shares::percent(5000));
	}

	public function testTerritories(): void
	{
		$world = Territories::expand(Territories::WORLD);
		$this->assertContains(Territories::UNITED_STATES, $world);
		$this->assertContains(Territories::GERMANY, $world);
		$this->assertGreaterThan(150, count($world));
		$this->assertSame([Territories::UNITED_STATES], Territories::expand(Territories::UNITED_STATES));
		$this->assertTrue(Territories::isKnown(2136));
		$this->assertFalse(Territories::isKnown(9999));

		$records = [
			new FakeTerritory('I', 2136, 5000),
			new FakeTerritory('E', 840, 0),
		];
		$covered = Territories::coveredCountries($records);
		$this->assertNotContains(Territories::UNITED_STATES, $covered);
		$this->assertContains(Territories::GERMANY, $covered);
		$shares = Territories::sharesByCountry($records);
		$this->assertSame(5000, $shares[Territories::GERMANY]['PR']);
		$this->assertArrayNotHasKey(Territories::UNITED_STATES, $shares);
	}

	public function testCharacterSets(): void
	{
		$this->assertTrue(CharacterSets::isValidTitle("(SITTIN' ON) THE DOCK OF THE BAY"));
		$this->assertTrue(CharacterSets::isValidTitle('A TITLE: WITH "QUOTES" & [BRACKETS]'));
		$this->assertFalse(CharacterSets::isValidTitle('DRAMATIZED||| - YOUR LIFE'));
		$this->assertTrue(CharacterSets::isValidName("O'NEILL, JOHN-PAUL"));
		$this->assertFalse(CharacterSets::isValidName('SMITH*'));
	}

	public function testSocietyCodes(): void
	{
		$this->assertSame(10, Society::code('010'));
		$this->assertSame(35, Society::code(35));
		$this->assertNull(Society::code('MTC'));
		$this->assertSame('ASCAP', Society::name(Society::ASCAP));
		$this->assertSame('GEMA', Society::name(Society::GEMA));
	}
}

final class FakeTerritory
{
	private string $ie;
	private int $tis;
	private int $pr;

	public function __construct(string $ie, int $tis, int $pr)
	{
		$this->ie = $ie;
		$this->tis = $tis;
		$this->pr = $pr;
	}
	public function getInclusionExclusionIndicator()
	{
		return $this->ie;
	}
	public function getTISNumericCode()
	{
		return $this->tis;
	}
	public function getPRCollectionShare()
	{
		return $this->pr;
	}
	public function getMRCollectionShare()
	{
		return 0;
	}
	public function getSRCollectionShare()
	{
		return 0;
	}
}
