<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require(dirname(dirname(__FILE__)) . '/bootstrap.php');
Cwr\Bootstrap::init();






/**
 * All of this goes into the second layer
 * 
 */ 
use Cwr\TransmissionApp;
use Cwr\Model\TransmissionGroup;
use Cwr\Model\Record;


$app = new TransmissionApp();

$a = $app->setConfig([
	'defaultContactName' => "SEBASTIAN WOLFF",
	'defaultContactID' => 1,
]);


/*
$Contact = new Cwr\Contact;
$app->setDefaultContact($Contact); ?
$Sender = new Cwr\Sender; // Sender is an abstraction of an interested party
$Recipient = new Cwr\Recipient; // Recipient is an abstraction of an interested party
*/

// Create the Transmission

$app->Transmission
	->setSenderType('PB')
	->setSenderName('MATERIA COLLECTIONS')
	->setSenderID(817344242)
	->setSenderSocietyCode('MTC')
	;



/**
 * Create a new TransmissionGroup
 */

$Group = $app->Transmission->createGroup("NWR");
$TransactionGroup = $Group->createTransactionGroup();


$NWR = $TransactionGroup->createRecord();
$NWR->setISWC(12345);


echo $app->Transmission->toString();

// File handling


exit;

/**
 * Public interface, third layer
 * 
 */ 
/*
$WorkRegistration = new Cwr\Common\WriteCWRInterface;

$WorkRegistration->setConfig([
	'defaultContactName' => "SEBASTIAN WOLFF",
	'defaultContactID' => 1,
]);

$WorkRegistration
	->setSenderType('PB')
	->setSenderName('MATERIA COLLECTIONS')
	->setSenderID(817344242)
	->setSenderSocietyCode('MTC')

	
	;

// foreach database pulled works
$NWR = $WorkRegistration->newWork();
$NWR->setISWC(12345);


$WorkRegistration->writeFile();

*/