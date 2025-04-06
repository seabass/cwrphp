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
		__DIR__ . "/src/Cwrphp",
		/*
		__DIR__ . "/src/Cwrphp/Data",
		__DIR__ . "/src/Cwrphp/Formatter",
		__DIR__ . "/src/Cwrphp/LookupTable",
		__DIR__ . "/src/Cwrphp/Model",
		__DIR__ . "/src/Cwrphp/Output",
		__DIR__ . "/src/Cwrphp/System",
		__DIR__ . "/src/Cwrphp/Trait",
		__DIR__ . "/src/Cwrphp/Validation",
		*/

		// Tests
		//__DIR__ . "/tests",
	])

	->withSkip([
		// Legacy
		__DIR__ . '/src/Cwrphp/LookupTable/Tis.php',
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
