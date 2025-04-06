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
		//__DIR__ . "/tests",
	])

	->withPreparedSets(
		deadCode: true,
	)

	->withSkip([

		//__DIR__ . '/vendor/',
		__DIR__ . '/src/Cwrphp/LookupTable/Tis.php',

		LongArrayToShortArrayRector::class,
		RemoveParentCallWithoutParentRector::class,
	])

	->withPhpSets(
		php74: true,
	)

;
