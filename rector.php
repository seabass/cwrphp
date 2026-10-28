<?php

require('vendor/autoload.php');

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromStrictConstructorRector;
use Rector\TypeDeclaration\Rector\ClassMethod\ArgumentAdderRector;
//use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedConstructorParamRector;
use Rector\DeadCode\Rector\StaticCall\RemoveParentCallWithoutParentRector;
use Rector\Php54\Rector\Array_\LongArrayToShortArrayRector;

return RectorConfig::configure()
	->withPaths([
		__DIR__ . "/src/Cwrphp",
		__DIR__ . "/tests",
	])

	->withPreparedSets(
		deadCode: true,
	)

	->withPhpVersion(Rector\ValueObject\PhpVersion::PHP_84)

	->withRules([
		Rector\Php84\Rector\Param\ExplicitNullableParamTypeRector::class,
	])

	->withSkip([

		//__DIR__ . '/vendor/',
		// Generated lookup tables (see lib/generators, lib/tis)
		__DIR__ . '/src/Cwrphp/Model/CWR22/LookupTable/Tis.php',
		__DIR__ . '/src/Cwrphp/Model/CWR22/LookupTable/SenderID.php',
		__DIR__ . '/src/Cwrphp/Model/CWR22/LookupTable/SocietyCode.php',

		LongArrayToShortArrayRector::class,
		RemoveParentCallWithoutParentRector::class,
		RemoveParentCallWithoutParentRector::class,
	])

;
