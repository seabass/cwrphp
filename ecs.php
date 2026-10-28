<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\ArrayNotation\ArraySyntaxFixer;
use PhpCsFixer\Fixer\Comment\MultilineCommentOpeningClosingFixer;
use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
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
		// Generated lookup tables (see lib/generators, lib/tis)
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
