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
use \Cwr\LookupProcessor;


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
$NWR
	->setWorkTitle("Megalovania")
	->setLanguageCode("en")

	->setSubmitterWorkNumber("MCMP-001-100")
	->setISWC("T-924.031.300-2")

	// Copyright
	->setCopyrightDate("2017-04-27")
	->setCopyrightNumber("SR0000784995")

	// Recording

	->setDuration(600)
	->setRecordedIndicator("Y")

	// Type
	->setMusicalWorkDistribution("POP")
	->setTextMusicRelationship("MUS")
	->setVersionType("ORI")
	->setMusicArrangement("ORI")
	->setLyricAdaptation("NON")

	/* Contact override
	->setContactName("aaaaaaaaaaaaaa")
	->setContactID("aaaaaaaaaaaaaa")
	*/

	->setCWRWorkType("PP")
	->setGrandRightsIndicator(FALSE)

	//
	->setExcerptType()
	->setCompositeType()
	->setCompositeComponentCount()

	// GEMA
	/*
	->setPrintedEditionDate("aaaaaaaaaaaaaa")
	->setExceptionalClause("aaaaaaaaaaaaaa")
	*/

	// Classical
	->setOpusNumber()
	->setCatalogueNumber()
	->setPriorityFlag(true)


	;

var_dump($NWR->getValues());
echo $NWR->toString();
exit;

$NWR->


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