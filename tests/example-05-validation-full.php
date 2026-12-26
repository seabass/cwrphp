<?php

/**
 * This file is part of the CwrPHP package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */


// Import Transmission from example 01
require('example-01-basic.php');


use League\CLImate\CLImate;
use Cwrphp\Validation\ModelValidator;
// Only needed if adding new Rules
use Respect\Validation\Rules;

// non-essential; used for CLI output / debugging
$climate = new \League\CLImate\CLImate();


/**
 * =================================================================
 * Setup
 * =================================================================
 * */

// Template for looping through results
$loop_through_ModelValidatorResult_list = function ($ModelValidatorResult_list) {

	$climate = new \League\CLImate\CLImate();

	foreach ($ModelValidatorResult_list as $ModelValidatorResult) {
		// using CLImate for demonstration. These should all pass.
		$climate->comment('Validating model ' . $ModelValidatorResult->getFieldLevelValidationRule()->getRecord()->getRecordType());


		$climate->tab()->out(
			'Rule '
			. $ModelValidatorResult->getFieldLevelValidationRule()->getRuleNumber()
			. ' '
			. '(' . $ModelValidatorResult->getFieldLevelValidationRule()->getErrorLevel() . ')'
			. ': '
			. $ModelValidatorResult->getFieldLevelValidationRule()->getDescription(),
		);

		$climate->tab()->out(
			'Testing value: '
			. '"'
			. $ModelValidatorResult->getFieldLevelValidationRule()->getFormattedValue()
			. '"',
		);
		if ($ModelValidatorResult->getValidationResult()) {
			$climate->tab()->info('Valid');
		} else {
			$climate->tab()->error('Fail! Rules:');

			$climate->out(
				//. ($ModelValidatorResult->getValidationResultMessages() ? implode(',', $ModelValidatorResult->getValidationResultMessages()) : null)
				($ModelValidatorResult->getValidationResultMessages()),
			);
		}
	}

	$climate->br();
	$climate->br();
};




/**
 * =================================================================
 * Full Transmission Validation
 * =================================================================
 * Add custom validation rules, because who the fuck cares about standards
 *
 * use Respect\Validation\Rules;
 * https://respect-validation.readthedocs.io/en/2.4/
 *
 *
 * */


// Our test record is a Transmission/HDR
$HDR_Record = $Transmission->__getRecord('HDR');


$climate->border();
$climate->out('Full Transmission Validation');
$climate->border();


$ModelValidator = $SPU_1->getValidator();

$ModelValidatorResult_list = $ModelValidator->validate();
$loop_through_ModelValidatorResult_list($ModelValidatorResult_list);


$isValid = $ModelValidator->isValid();
if ($isValid) {
	$climate->info('Record is valid.');
} else {
	$climate->error('Record fails validation!');
}
$climate->br();
$climate->br();
