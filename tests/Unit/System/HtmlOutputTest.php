<?php

declare(strict_types=1);

namespace Cwrphp\Tests\System;

use PHPUnit\Framework\TestCase;
use Cwrphp\Tests\Support\ExampleTransmissionBuilder;

/**
 * The HTML rendering of a transmission (field-by-field spans with data attributes).
 */
final class HtmlOutputTest extends TestCase
{
	public function testTransmissionRendersAsHtml(): void
	{
		$built = ExampleTransmissionBuilder::build();

		$html = $built['transmission']->getFormattedTextHtml();

		$this->assertStringContainsString('class="cwr cwr-field', $html);
		$this->assertStringContainsString('data-cwr-DataElement-Key="WorkTitle"', $html);
		$this->assertSame(
			substr_count($built['transmission']->getFormattedText(), "\r\n"),
			substr_count($html, '<div class="cwr cwr-record">'),
			'one div per record',
		);
	}

	public function testAttributeValuesAreEscaped(): void
	{
		$built = ExampleTransmissionBuilder::build();

		$html = $built['transmission']->getFormattedTextHtml();

		// field descriptions contain quotes and ampersands; none may break out of an attribute
		$this->assertDoesNotMatchRegularExpression('/data-cwr-DataElement-Description="[^"]*"[^ >]/', $html);
	}
}
