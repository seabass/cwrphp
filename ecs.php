<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\ArrayNotation\ArraySyntaxFixer;
use PhpCsFixer\Fixer\Comment\MultilineCommentOpeningClosingFixer;
use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use PhpCsFixer\Fixer\ControlStructure\TrailingCommaInMultilineFixer;
use PhpCsFixer\Fixer\Whitespace\LineEndingFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;
use Symplify\EasyCodingStandard\ValueObject\Option;

return ECSConfig::configure()
	->withPaths([
		// Dev
		__DIR__ . '/ecs.php',
		__DIR__ . '/rector.php',

		// App
		__DIR__ . "/src/Cwrphp/",

		// Tests
		__DIR__ . "/tests",
	])

	->withSkip([
		// Line endings are git's job (core.autocrlf): checkouts differ per platform
		LineEndingFixer::class,
		// Generated lookup tables (see lib/generators; Tis.php is data from the CISAC TIS database)
		__DIR__ . '/src/Cwrphp/Model/CWR22/LookupTable/Tis.php',
		__DIR__ . '/src/Cwrphp/Model/CWR22/LookupTable/SenderID.php',
		__DIR__ . '/src/Cwrphp/Model/CWR22/LookupTable/SocietyCode.php',
	])


	// add a single rule
	->withRules([
		//NoUnusedImportsFixer::class,
		ArraySyntaxFixer::class,
		MultilineCommentOpeningClosingFixer::class,
	])

	->withPhpCsFixerSets(
		perCS20: true,
		doctrineAnnotation: true,
	)
	// PHP 7.4 has no trailing commas in parameter lists: keep them to arrays and call arguments
	->withConfiguredRule(TrailingCommaInMultilineFixer::class, ['elements' => ['arrays', 'arguments']])

	->withSpacing(
		indentation: Option::INDENTATION_TAB,
		lineEnding: PHP_EOL,
		//lineEnding: '\r\n',
	)

	->withParallel(
		timeoutSeconds: 120,
		maxNumberOfProcess: 32,
		jobSize: 20,
	)

	// add sets - group of rules
	->withPreparedSets(
		psr12: true,
		docblocks: true,
	)
		// arrays: true,
		// namespaces: true,
		// spaces: true,
		// docblocks: true,
		// comments: true,
	// )

;
