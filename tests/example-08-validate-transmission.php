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
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Society;
use Cwrphp\Validation\Edit;

$climate = new CLImate();
$validator = new TransmissionValidator();


/**
 * =================================================================
 * Validate a whole transmission
 * =================================================================
 * Every edit of the CWR 2.2 specification is evaluated: field, record,
 * transaction, group and file level. The receiving society is taken from
 * the transmission (setReceiverSocietyCode), which activates that society's
 * specific edits.
 * */
$climate->border();
$climate->out('Whole transmission, receiver taken from the transmission (ASCAP)');
$climate->border();

$report = $validator->validate($Transmission);
$climate->out($report->getSummary());
foreach ($report as $violation) {
	$climate->error((string) $violation);
}
foreach ($report->getUnverifiable() as $violation) {
	// edits that need the IPI database or the society's own records
	$climate->comment('unverifiable: ' . $violation->getEdit()->getId() . ' - ' . $violation->getEdit()->getDescription());
}
$climate->br();


/**
 * =================================================================
 * Validate for another receiver
 * =================================================================
 * */
$climate->border();
$climate->out('Same transmission validated for GEMA (035)');
$climate->border();

$ctx = ValidationContext::forTransmission($Transmission)
	->setReceivingSocieties(Society::GEMA)
	->setReportUnverifiable(false);
$report = $validator->validate($Transmission, $ctx);
$climate->out($report->getSummary());
foreach ($report as $violation) {
	$climate->error((string) $violation);
}
$climate->br();


/**
 * =================================================================
 * Introduce errors, inspect the report
 * =================================================================
 * */
$climate->border();
$climate->out('Publisher owning 100% PR, territory record with an invalid Shares Change flag');
$climate->border();

$SPU_1->setPROwnershipShare(10000);
$SPT_1->setSharesChange('X');

$report = $validator->validate($Transmission);
$climate->out($report->getSummary());
foreach ($report->getRejections() as $violation) {
	$climate->error((string) $violation);
}
foreach ($report->getFieldRejections() as $violation) {
	$climate->comment((string) $violation);
}

// FR edits name the default the receiving society would apply; apply them locally
$changed = $validator->applyDefaults($report);
$climate->info("Applied {$changed} default(s); Shares Change is now \"" . $SPT_1->field('SharesChange')->getFormattedValue() . '"');
$climate->br();


/**
 * =================================================================
 * Suppress edits, add your own
 * =================================================================
 * Edits are addressed by id: record type, scope letter (F field, R record,
 * T transaction, G group, E file) and the number from the specification.
 * */
$climate->border();
$climate->out('Suppressing SPU-F13 / NWR-T4 / NWR-T11 / NWR-T27 and adding a house rule');
$climate->border();

$ctx = ValidationContext::forTransmission($Transmission)
	->suppress('SPU-F13', 'NWR-T4', 'NWR-T11', 'NWR-T27')
	->setReportUnverifiable(false)
	->addEdit('NWR', Edit::field(900, 'WorkTitle')->tr()
		->describe('House rule: work titles must mention UNDERTALE')
		->check(fn($nwr) => str_contains(strtoupper((string) $nwr->getWorkTitle()), 'UNDERTALE')));

$report = $validator->validate($Transmission, $ctx);
$climate->out($report->getSummary());
foreach ($report as $violation) {
	$climate->error((string) $violation);
}
$climate->br();

// Machine readable
// echo json_encode($report, JSON_PRETTY_PRINT);
