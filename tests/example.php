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

$app->Transmission
	->setReceiverType('PB')
	->setReceiverName('MATERIA COLLECTIONS')
	->setReceiverID(817344242)
	->setReceiverSocietyCode('MTC')
	;



/**
 * Create a new TransmissionGroup
 */

$Group = $app->Transmission->createGroup("NWR");
$TransactionGroup = $Group->createTransactionGroup();


$NWR = $TransactionGroup->getTransaction();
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
	->setLyricAdaptation("ORI")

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
	/*
	->setOpusNumber()
	->setCatalogueNumber()
	*/
	->setPriorityFlag(true)


	;
	var_dump($NWR->getPriorityFlag());


$SocietyCode_LookupProcessor = new LookupProcessor('SocietyCode');

$SPU_1 = $TransactionGroup->createDetailRecord('SPU');
$SPU_1
	->setPublisherSequenceNumber("00")
	->setInterestedPartyNumber(817344242)
	->setPublisherName("Materia Collections")
	->setPublisherUnknownIndicator("N")
	->setPublisherType("E")

	/*
	->setTaxIDNumber("AAAAAAAAAAAAA")
	->setPublisherIPINameNumber("AAAAAAAAAAAAA")
	->setSubmitterAgreementNumber("AAAAAAAAAAAAA")
	*/
	// Performance
	->setPRAffiliationSocietyNumber($SocietyCode_LookupProcessor->customSearch('findByCode', 'ASCAP'))
	->setPROwnershipShare(10000)

	// Mechanical
	->setMRSociety($SocietyCode_LookupProcessor->customSearch('findByCode', 'HFA'))
	->setMROwnershipShare(10000)

	// Sync
	->setSRSociety()
	->setSROwnershipShare()

	/*
	->setSpecialAgreementsIndicator()
	->setFirstRecordingRefusalIndicator()
	*/

	->setPublisherIPIBaseNumber()
	/*
	->setInternationalStandardAgreementCode()
	->setSocietyassignedAgreementNumber()
	->setAgreementType()
	->setUSALicenseIndicator()
	*/
	;

$NPN = $SPU_1->createNPNRecord();
$NPN
	->setInterestedPartyNumber(0)
	->setPublisherName('MATERIA DEUTSCHLAND')
	->setLanguageCode('DE')
	;


$SPT_1 = $SPU_1->createSPTRecord();
$SPT_1
	->setInterestedPartyNumber(817344242)
	->setPRCollectionShare(10000)
	->setMRCollectionShare(10000)
	->setSRCollectionShare(10000)
	->setInclusionExclusionIndicator("I")
	->setTISNumericCode(810)
	//->setSharesChange()
	;

$SPT_2 = $SPU_1->createSPTRecord();
$SPT_2
	->setInterestedPartyNumber(817344242)
	->setPRCollectionShare(75000)
	->setMRCollectionShare(75000)
	->setSRCollectionShare(75000)
	->setInclusionExclusionIndicator("E")
	->setTISNumericCode(276)
	//->setSharesChange()
	;

$OPT_1 = $SPU_1->createOPTRecord();
$OPT_1
	->setInterestedPartyNumber(123456789)
	->setPRCollectionShare(25000)
	->setMRCollectionShare(25000)
	->setSRCollectionShare(25000)
	->setInclusionExclusionIndicator("I")
	->setTISNumericCode(276)
	//->setSharesChange()
	;


echo ''
	. $app->Transmission->_data['Content']['HDR_TransmissionHeader']->toString()
	. $app->Transmission->_data['Content']['Groups'][0]->_data['Content']['GRH_GroupHeader']->toString()
	. $NWR->toString()
		. $SPU_1->toString()
			. $NPN->toString()
				. $SPT_1->toString()
				. $SPT_2->toString()
		. $OPT_1->toString()
	. $app->Transmission->_data['Content']['Groups'][0]->_data['Content']['GRT_GroupTrailer']->toString()
	. $app->Transmission->_data['Content']['TRL_TransmissionTrailer']->toString()
	;

echo PHP_EOL;


echo ''
	. $app->Transmission->_data['Content']['HDR_TransmissionHeader']->toColorString()
	. $app->Transmission->_data['Content']['Groups'][0]->_data['Content']['GRH_GroupHeader']->toColorString()
	. $NWR->toColorString()
		. $SPU_1->toColorString()
			. $NPN->toColorString()
				. $SPT_1->toColorString()
				. $SPT_2->toColorString()
		. $OPT_1->toColorString()
	. $app->Transmission->_data['Content']['Groups'][0]->_data['Content']['GRT_GroupTrailer']->toColorString()
	. $app->Transmission->_data['Content']['TRL_TransmissionTrailer']->toColorString()
	;
exit;





$TER_1 = $TransactionGroup->createDetailRecord('TER');
$TER_1
	->setInclusionExclusionIndicator("I")
	->setTISNumericCode(840)
	;

var_dump($NWR->getValues());
echo $NWR->toString();
exit;

/*
$IPA_1 = $TransactionGroup->createDetailRecord();
$IPA_1->
	setAasfd('')
	;

*/

$LookupTable = new LookupProcessor('Tis');
var_dump($LookupTable->findValue('840'));
exit;


var_dump($NWR->getValues());
echo $NWR->toString();
exit;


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