<?php

/**
 * This file is part of the CwrPHP package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require(dirname(__FILE__, 2) . '/bootstrap.php');
Cwrphp\Bootstrap::init();


use Cwrphp\TransmissionApp;
use Cwrphp\LookupProcessor;

/**
 * =================================================================
 * Transmission
 * =================================================================
 *
 * Create the Transmission application and initialize
 *
 * */
$app = new TransmissionApp();
$app->init();

$app->setConfig([
	'defaultContactName' => "SEBASTIAN WOLFF",
	'defaultContactID' => 1,
	'CWR_VERSION' => 2.2,
]);
/*
$Contact = new Cwrphp\Contact;
$app->setDefaultContact($Contact); ?
$Sender = new Cwrphp\Sender; // Sender is an abstraction of an interested party
$Recipient = new Cwrphp\Recipient; // Recipient is an abstraction of an interested party
*/

$Transmission = $app->Transmission;



/**
 * =================================================================
 * Sender
 * =================================================================
 *
 * Materia Music Publishing, sending to ASCAP
 *
 * */
$Sender = (new LookupProcessor('SenderID'))->findValue("817344242");

$Transmission
	->setSenderType('PB')
	->setSenderName($Sender['SenderName'])
	->setSenderID($Sender['SenderID'])
	->setSenderSocietyCode($Sender['Code'])
;





/**
 * =================================================================
 * NWR / New Work Registration
 * =================================================================
 * */
$Group = $Transmission->createGroup("NWR");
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
	->setGrandRightsIndicator(false)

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


$SocietyCode_LookupProcessor = new LookupProcessor('SocietyCode');

$SPU_1 = $NWR->createSPURecord();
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

$SPT_1 = $SPU_1->createSPTRecord();
$SPT_1
	->setPRCollectionShare(5000)
	->setMRCollectionShare(10000)
	->setSRCollectionShare(10000)

	->setTISNumericCode("810")
	->setInclusionExclusionIndicator("I")
;

$SWR_1 = $NWR->createSWRRecord();
$SWR_1
	->setInterestedPartyNumber(858132718)
	->setWriterLastName("Fox")
	->setWriterFirstName("Toby")
	->setWriterUnknownIndicator(false)
	->setWriterDesignationCode("C")
	->setTaxIDNumber()
	->setWriterIPINameNumber(858132718)

	// Performance
	->setPRAffiliationSocietyNumber($SocietyCode_LookupProcessor->customSearch('findByCode', 'ASCAP'))
	->setPROwnershipShare(50)

	// Mechanical
	->setMRSociety($SocietyCode_LookupProcessor->customSearch('findByCode', 'HFA'))
	->setMROwnershipShare(100)

	// Sync
	->setSRSociety()
	->setSROwnershipShare()

	/*
	->setReversionaryIndicator()
	->setFirstRecordingRefusalIndicator()
	->setWorkForHireIndicator()
	*/
;
