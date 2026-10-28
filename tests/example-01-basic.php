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
	->setReceiverSocietyCode('010') // ASCAP; activates ASCAP-specific edits when validating
;



/**
 * =================================================================
 * NWR / New Work Registration
 * =================================================================
 *
 * A spec-valid registration: the writer keeps 50% of the performing right,
 * the original publisher owns the other 50% PR and 100% MR and collects
 * worldwide; a PWR links the writer to the publisher.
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

	// Recording. Durations are given in seconds and written as HHMMSS
	->setDuration(600)
	->setRecordedIndicator("Y")

	// Type
	->setMusicalWorkDistribution("POP")
	->setTextMusicRelationship("MUS")
	->setVersionType("ORI")

	/* Contact override
	->setContactName("aaaaaaaaaaaaaa")
	->setContactID("aaaaaaaaaaaaaa")
	*/

	->setCWRWorkType("PP")
	->setGrandRightsIndicator(false)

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
$ASCAP = $SocietyCode_LookupProcessor->customSearch('findByCode', 'ASCAP');
$HFA = $SocietyCode_LookupProcessor->customSearch('findByCode', 'HFA');

// Original publisher (publisher chain 1)
$SPU_1 = $NWR->createSPURecord();
$SPU_1
	->setPublisherSequenceNumber(1)
	->setInterestedPartyNumber(817344242)
	->setPublisherName("Materia Collections")
	->setPublisherType("E")
	->setPublisherIPINameNumber(817344242) // mandatory for the collecting publisher

	// Performance: a publisher may own at most 50%
	->setPRAffiliationSocietyNumber($ASCAP)
	->setPROwnershipShare(5000)

	// Mechanical
	->setMRSociety($HFA)
	->setMROwnershipShare(10000)

	/*
	->setTaxIDNumber("AAAAAAAAAAAAA")
	->setSubmitterAgreementNumber("AAAAAAAAAAAAA")
	->setSpecialAgreementsIndicator()
	->setFirstRecordingRefusalIndicator()
	->setPublisherIPIBaseNumber()
	->setInternationalStandardAgreementCode()
	->setSocietyassignedAgreementNumber()
	->setAgreementType()
	->setUSALicenseIndicator()
	*/
;

// Territory of control: collects worldwide (TIS 2136) what it owns
$SPT_1 = $SPU_1->createSPTRecord();
$SPT_1
	->setPRCollectionShare(5000)
	->setMRCollectionShare(10000)
	->setSRCollectionShare(0)

	->setTISNumericCode(2136)
	->setInclusionExclusionIndicator("I")
;

// Controlled writer
$SWR_1 = $NWR->createSWRRecord();
$SWR_1
	->setInterestedPartyNumber(858132718)
	->setWriterLastName("Fox")
	->setWriterFirstName("Toby")
	->setWriterDesignationCode("C")
	->setWriterIPINameNumber(858132718)

	// Performance: writers keep their share of the performing right
	->setPRAffiliationSocietyNumber($ASCAP)
	->setPROwnershipShare(5000)

	// Mechanical: all assigned to the publisher
	->setMRSociety($HFA)
	->setMROwnershipShare(0)

	/*
	->setReversionaryIndicator()
	->setFirstRecordingRefusalIndicator()
	->setWorkForHireIndicator()
	*/
;

// Writer territory of control
$SWT_1 = $SWR_1->createSWTRecord();
$SWT_1
	->setPRCollectionShare(5000)
	->setMRCollectionShare(0)
	->setSRCollectionShare(0)
	->setTISNumericCode(2136)
	->setInclusionExclusionIndicator("I")
;

// Publisher for writer: links the writer to publisher chain 1
$PWR_1 = $SWR_1->createPWRRecord();
$PWR_1->setPublisher($SPU_1);
