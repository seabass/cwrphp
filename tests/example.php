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
$app->Transmission->setSenderType('PB');
$app->Transmission->setSenderName('MATERIA COLLECTIONS');
$app->Transmission->setSenderID(123456789);


/**
 * Create a new TransmissionGroup
 */

$Transmission = $app->createTransmission();
$Group = $Transmission->createGroup("NWR");
$TransactionGroup = $Group->createTransactionGroup();

$NWR = $TransactionGroup->createRecord();
$NWR->setISWC(12345);

echo $Transmission->countRecords();



echo $app->Transmission->toString();