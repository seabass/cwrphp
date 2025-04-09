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


use \League\CLImate\CLImate;
use Cwrphp\Validation\ModelValidator;

// Only needed if adding new Rules
use Respect\Validation\Rules;


// non-essential; used for CLI output / debugging
$climate = new \League\CLImate\CLImate;


/**
 * =================================================================
 * Setup
 * =================================================================
 * */

// Template for looping through results
$loop_through_ModelValidatorResult_list = function($ModelValidatorResult_list)
{

	$climate = new \League\CLImate\CLImate;

	foreach($ModelValidatorResult_list as $ModelValidatorResult)
	{
		// using CLImate for demonstration. These should all pass.
		$climate->comment('Validating model ' . $ModelValidatorResult->getFieldLevelValidationRule()->getRecord()->getRecordType());


		$climate->tab()->out(
			'Rule ' 
			. $ModelValidatorResult->getFieldLevelValidationRule()->getRuleNumber()
			. ' ' . '(' . $ModelValidatorResult->getFieldLevelValidationRule()->getErrorLevel() . ')'
			. ': '
			. $ModelValidatorResult->getFieldLevelValidationRule()->getDescription()
		);

		$climate->tab()->out(
			'Testing value ' 
			. '"'
			. $ModelValidatorResult->getFieldLevelValidationRule()->getFormattedValue() 
			. '"'
		);
		if($ModelValidatorResult->getValidationResult())
		{
			$climate->tab()->info('Valid');
		} else {
			$climate->tab()->error('Fail!');
		}
	}

	$climate->br();
	$climate->br();
};



// Our test record is a Transmission/HDR
$HDR_Record = $Transmission->__getRecord('HDR');

// The validator is already set; let's save it here for ease
$ModelValidator = $HDR_Record->getValidator();


// We introduce a data bug
$Transmission->setSenderName('MATERIA WHATEVER');






/**
 * =================================================================
 * Full Validation Results
 * =================================================================
 * We can get complete validation results.
 * This returns an array of ModelValidatorResult objects
 *
 * */

$climate->border();
$climate->out('Full Validation Results');
$climate->border();



$ModelValidatorResult_list = $ModelValidator->validate();
$loop_through_ModelValidatorResult_list($ModelValidatorResult_list);


/**
 * =================================================================
 * Simple Validation Results Example
 * =================================================================
 * Shortcut, will return (bool) whether an entire model passes validation testing
 * */


$climate->border();
$climate->out('Simple Validation Results Example');
$climate->border();

$isValid = $ModelValidator->isValid();

if($isValid)
{
	$climate->info('Record is valid.');
} else {
	$climate->error('Record fails validation!');
}
$climate->br();
$climate->br();


/**
 * =================================================================
 * Error Suppression Example
 * =================================================================
 * Too many errors? It's understandable. 
 * Suppress them by providing a rule number.
 * 
 * In this example, we are suppressing CWR 2.2 HDR rule 5:
 * Rule 5 (ER): If Sender Type is equal to PB, 
 * Sender Name must match the name on the corresponding entry in the Cwr Sender ID and Codes Table. (ER)
 * 
 * We introduced a data error above, but by suppressing the error, the Record will validate
 * */

$climate->border();
$climate->out('Error Suppression Example');
$climate->border();

$ModelValidator->addRuleNumberSuppression(5);


$ModelValidatorResult_list = $ModelValidator->validate();
//$loop_through_ModelValidatorResult_list($ModelValidatorResult_list);


$isValid = $ModelValidator->isValid();
if($isValid)
{
	$climate->info('Record is valid.');
} else {
	$climate->error('Record fails validation!');
}
$climate->br();
$climate->br();




$climate->border();
$climate->out('Error Suppression Removal Example');
$climate->border();

// Remove the suppression
$ModelValidator->removeRuleNumberSuppression(5);

$ModelValidatorResult_list = $ModelValidator->validate();
//$loop_through_ModelValidatorResult_list($ModelValidatorResult_list);


$isValid = $ModelValidator->isValid();
if($isValid)
{
	$climate->info('Record is valid.');
} else {
	$climate->error('Record fails validation!');
}
$climate->br();
$climate->br();



/**
 * =================================================================
 * Custom validation rules (FieldLevelValidationRule)
 * =================================================================
 * Add custom validation rules, because who the fuck cares about standards
 * 
 * use Respect\Validation\Rules;
 * https://respect-validation.readthedocs.io/en/2.4/
 * 
 *
 * */

//$ModelValidator->addRuleNumberSuppression(5);

$climate->border();
$climate->out('Custom validation rules');
$climate->border();


$ModelValidator->addFieldLevelValidationRule(999, [
	"FieldName"		=> "SenderName",
	"ErrorLevel"	=> "ER",
	"Description"	=> "Custom Rule because fuckit. SenderName must be 'MATERIA WHATEVER'",
	"Rules"			=> new Rules\AllOf(
		new Rules\Identical('MATERIA WHATEVER'),
	),
]);


$ModelValidatorResult_list = $ModelValidator->validate();
$loop_through_ModelValidatorResult_list($ModelValidatorResult_list);


$isValid = $ModelValidator->isValid();
if($isValid)
{
	$climate->info('Record is valid.');
} else {
	$climate->error('Record fails validation!');
}
$climate->br();
$climate->br();

