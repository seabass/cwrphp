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
Cwrphp\Bootstrap::init();

use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;
use League\Flysystem\ZipArchive\ZipArchiveAdapter;
use League\Flysystem\ZipArchive\FilesystemZipArchiveProvider;
/*
// sftp
use League\Flysystem\PhpseclibV3\SftpConnectionProvider;
use League\Flysystem\PhpseclibV3\SftpAdapter;
use League\Flysystem\UnixVisibility\PortableVisibilityConverter;
*/


/**
 * All of this goes into the second layer
 */
use Cwrphp\TransmissionApp;
use Cwrphp\Trait\RecordTypeTrait;
use Cwrphp\LookupProcessor;
use Cwrphp\System\FileInterface;

$app = new TransmissionApp();
$app->init();

$a = $app->setConfig([
	'defaultContactName' => "SEBASTIAN WOLFF",
	'defaultContactID' => 1,
	'CWR_VERSION' => 2.1,
]);
/*
$Contact = new Cwrphp\Contact;
$app->setDefaultContact($Contact); ?
$Sender = new Cwrphp\Sender; // Sender is an abstraction of an interested party
$Recipient = new Cwrphp\Recipient; // Recipient is an abstraction of an interested party
*/

// Create the Transmission
$Transmission = $app->Transmission;

$Sender = (new LookupProcessor('SenderID'))->findValue("817344242");

echo $app->getConfig('CWR_VERSION');
exit;
echo $app->getConfig('CWR_VERSION');
$Transmission
	->setSenderType('PB')
	->setSenderName($Sender['SenderName'])
	->setSenderID($Sender['SenderID'])
	->setSenderSocietyCode($Sender['Code'])
;
echo $Transmission->getConfig('defaultContactName');exit;

/**
 * Create an Agreement
 */
$AGR_Group = $Transmission->createGroup("AGR");
$AGR_TransactionGroup = $AGR_Group->createTransactionGroup();

$AGR = $AGR_TransactionGroup->getTransaction();
$AGR
	->setSubmitterAgreementNumber(1525)
	->setInternationalStandardAgreementCode()
	->setAgreementType("OS")
	->setAgreementDateStart("2015-09-15")
	->setAgreementDateEnd()
	->setRetentionDateEnd()
	->setPriorRoyaltyStatus("A")
	->setPriorRoyaltyStartDate()
	->setPostTermCollectionStatus("O")
	->setPostTermCollectionEndDate()
	->setDateOfSignatureOfAgreement()
	->setNumberOfWorks(101)
	->setSalesAndManufactureClause()
	->setCopyrightNumber("SR0000784995")
	->setSharesChange()
	->setAdvanceGiven()
	->setSocietyAssignedAgreementNumber()
;



$TER_1 = $AGR->createTERRecord();
$TER_1
	->setInclusionExclusionIndicator("I")
	->setTISNumericCode(2136)
;

$IPA_1 = $TER_1->createIPARecord();
$IPA_1
	->setAgreementRoleCode("AS")
	->setInterestedPartyIPINameNumber(858132718)
	->setInterestedPartyIPIBaseNumber()
	->setInterestedPartyNumber(323)
	->setInterestedPartyLastName('FOX')
	->setInterestedPartyFirstName("TOBY")
	->setPRAffiliationSociety((new LookupProcessor('SocietyCode'))->customSearch('findByCode', 'ASCAP'))
	->setPRShare(100)
	->setMRAffiliationSociety((new LookupProcessor('SocietyCode'))->customSearch('findByCode', 'HFA'))
	->setMRShare(100)
	->setSRAffiliationSociety()
	->setSRShare()
;

$IPA_2 = $TER_1->createIPARecord();
$IPA_2
	->setAgreementRoleCode("AC")
	->setInterestedPartyIPINameNumber(817344242)
	->setInterestedPartyIPIBaseNumber()
	->setInterestedPartyNumber(540)
	->setInterestedPartyLastName('FOX')
	->setInterestedPartyFirstName("TOBY")
	->setPRAffiliationSociety((new LookupProcessor('SocietyCode'))->customSearch('findByCode', 'ASCAP'))
	->setPRShare(100)
	->setMRAffiliationSociety((new LookupProcessor('SocietyCode'))->customSearch('findByCode', 'HFA'))
	->setMRShare(100)
	->setSRAffiliationSociety()
	->setSRShare()
;


/**
 * Create a New Work
 */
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

$NPN_1 = $SPU_1->createNPNRecord();
$NPN_1
	->setInterestedPartyNumber(999999999)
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


$NWN_1 = $SWR_1->createNWNRecord();
$NWN_1
	->setInterestedPartyNumber(999999999)
	->setWriterLastName('F O X')
	->setWriterFIRSTName('R O B E R T')
	->setLanguageCode('DE')
;

$SWT_1 = $SWR_1->createSWTRecord();
$SWT_1
	->setInterestedPartyNumber(858132718)
	->setPRCollectionShare(10000)
	->setMRCollectionShare(10000)
	->setSRCollectionShare(10000)
	->setInclusionExclusionIndicator("I")
	->setTISNumericCode(810)
	//->setSharesChange()
;



$ALT_1 = $NWR->createALTRecord();
$ALT_1
	->setAlternateTitle('MEGALOVANIA (FR UNDERTALE)')
	->setTitleType('AT')
	//->setLanguageCode()
;
$ALT_2 = $NWR->createALTRecord();
$ALT_2
	->setAlternateTitle('UNDERTALE')
	->setTitleType('ET')
	//->setLanguageCode()
;
$ALT_3 = $NWR->createALTRecord();
$ALT_3
	->setAlternateTitle('DAS MEGALOVANIA')
	->setTitleType('OL')
	->setLanguageCode("DE")
;
$NAT = $NWR->createNATRecord();
$NAT
	->setTitle('Megarobania')
	->setTitleType('OL')
	->setLanguageCode("JA")
;


$EWT_1 = $NWR->createEWTRecord();
$EWT_1
	->setWorkTitle("MEGALOVANIA")
	->setISWC("T-924.031.300-2")
	->setLanguageCode('EN')
	->setWriter1LastName('TOBY')
	->setWriter1FirstName('FOX')
	->setSource('UNDERTALE')
	->setWriter1IPINameNumber('999999999')
	/*
	->setWriter1IPIBaseNumber()
	->setWriter2LastName()
	->setWriter2FirstName()
	->setWriter2IPINameNumber()
	->setWriter2IPIBaseNumber()
	*/
	->setSubmitterWorkNumber(3);


// EWT>NET
// EWT>NOW

$EWT = $NWR->createEWTRecord();
$EWT
	->setWorkTitle("MEGALOVANIA")
	->setISWC("T-924.031.300-2")
	->setLanguageCode('EN')
	->setWriter1LastName('TOBY')
	->setWriter1FirstName('FOX')
	->setSource('UNDERTALE')
	->setWriter1IPINameNumber('999999999')
	/*
	->setWriter1IPIBaseNumber()
	->setWriter2LastName()
	->setWriter2FirstName()
	->setWriter2IPINameNumber()
	->setWriter2IPIBaseNumber()
	*/
	->setSubmitterWorkNumber(3);

// VER

// PER
$PER_1 = $NWR->createPERRecord();
$PER_1
	->setPerformingArtistLastName('Fox')
	->setPerformingArtistFirstName('Toby')
	->setPerformingArtistIPI()
	->setPerformingArtistIPIBaseNumber()
;


// REC
$REC_1 = $NWR->createRECRecord();
$REC_1
	->setReleaseDate('2008-11-01')
	->setReleaseDuration(119)
	->setAlbumTitle("Megalovania")
	->setAlbumLabel("Toby Fox")
	->setReleaseCatalogNumber()
	->setEAN()
	->setISRC()
	->setRecordingFormat('A')
	->setRecordingTechnique('D')
	->setMediaType('DW')
	->setRecordingTitle('Megalovania')
	->setVersionTitle()
	->setDisplayArtist('Toby Fox')
	->setRecordLabel('Toby Fox')
	->setISRCValidity('')
	//->setSubmitterRecordingIdentifier('R1000000000100')
;

$REC_2 = $NWR->createRECRecord();
$REC_2
	->setReleaseDate('2015-09-15')
	->setReleaseDuration(216)
	->setAlbumTitle("undertale soundtrack")
	->setAlbumLabel("Materia collective")
	->setReleaseCatalogNumber("MCOL-0004")
	->setEAN("0-08-41787-18153-3")
	->setISRC("US-E83-15-69698")
	->setRecordingFormat('A')
	->setRecordingTechnique('D')
	->setMediaType('DW')
	->setRecordingTitle('Megalovania')
	->setVersionTitle()
	->setDisplayArtist('Toby Fox')
	->setRecordLabel('Materia Collective')
	->setISRCValidity('Y')
	->setSubmitterRecordingIdentifier('R1000000000100')
;



// ORN
$ORN = $NWR->createORNRecord();
$ORN
	->setIntendedPurpose('MUL')
	->setProductionTitle('UNDERTALE')
	->setCDIdentifier()
	->setCutNumber()
	->setLibrary()
	->setBLTVR()
	->setProductionNumber()
	->setEpisodeTitle()
	->setEpisodeNumber()
	->setYearofProduction()
	->setAVISocietyCode()
	->setAudioVisualNumber()
	->setISAN()
	->setVISANEpisode()
	->setVISANCheckDigit1()
	->setVISANVersion()
	->setVISANCheckDigit2()
	->setEIDR()
	->setEIDRCheckDigit()
;

// INS
$INS_1 = $NWR->createINSRecord();
$INS_1
	->setStandardInstrumentationType('Com')
	->setInstrumentationDescription('puter')
;

// IND
$IND_1 = $INS_1->createINDRecord();
$IND_1
	->setInstrumentCode('Com')
	->setNumberOfPlayers('1')
;

// COM


// ARI
$ARI_1 = $NWR->createARIRecord();
$ARI_1
	->setSocietyNumber("000")
	->setWorkNumber("")
	->setTypeOfRight("ALL")
	->setSubjectCode("DL")
	->setNote("You're gonna have a bad time at infO@materiamusicpub.com")
;
$ARI_2 = $NWR->createARIRecord();
$ARI_2
	->setSocietyNumber("000")
	->setWorkNumber("")
	->setTypeOfRight("ALL")
	->setSubjectCode("DW")
	->setNote("Disambiguation notice")
;


$XRF_1 = $NWR->createXRFRecord();
$XRF_1
	->setOrganisationCode("000")
	->setIdentifier("")
	->setIdentifierType("W")
	->setValidity("Y")
;



// cli export
echo ''
	//. $Transmission->getFormattedText();
	. $Transmission->getFormattedTextColored()
;




/**
 * =================================================================
 * File handling
 * =================================================================
 *
 * We recommend using Flysystem for any file handling
 * .v22 and zip example below
 *
 * SFTP: https://flysystem.thephpleague.com/docs/adapter/sftp-v3/
 * FTP: https://flysystem.thephpleague.com/docs/adapter/ftp/
 *
 * */

$FileInterface = new FileInterface();
$FileInterface->loadTransmission($Transmission);
$FileInterface->setSequenceNumber(1);

// Update
//$FileInterface->setFileBaseNameFromTransmission();

$cwr_filename = $FileInterface->setFilenameFromTransmission();

// File content
$FormattedText = $Transmission->getFormattedText();



// Write regular file
$LocalFilesystemAdapter = new League\Flysystem\Local\LocalFilesystemAdapter(
	__DIR__ . DIRECTORY_SEPARATOR . 'generated' . DIRECTORY_SEPARATOR,
);
$LocalFilesystemAdapterFilesystem = new Filesystem($LocalFilesystemAdapter);
try {
	$LocalFilesystemAdapterFilesystem->write($cwr_filename, $FormattedText);
} catch (FilesystemException | UnableToWriteFile $exception) {
	die($exception);
}




// Write ZIP file
$ZipArchiveAdapter = new League\Flysystem\ZipArchive\ZipArchiveAdapter(
	new FilesystemZipArchiveProvider(
		__DIR__ . DIRECTORY_SEPARATOR . 'generated' . DIRECTORY_SEPARATOR . $FileInterface->getFilenameBase() . '.zip',
	),
);
$ZipArchiveAdapterFilesystem = new Filesystem($ZipArchiveAdapter);
try {
	$ZipArchiveAdapterFilesystem->write($cwr_filename, $FormattedText);
} catch (FilesystemException | UnableToWriteFile $exception) {
	die($exception);
}

exit;

echo ''
	. $Transmission->_data['Records']['HDR_TransmissionHeader']->toColorString()
	. $Transmission->_data['Structure']['Groups'][0]->_data['Records']['GRH_GroupHeader']->toColorString()

	. $AGR->toColorString()
		. $TER_1->toColorString()
			. $IPA_1->toColorString()
			. $IPA_2->toColorString()

	. $NWR->toColorString()
		. $SPU_1->toColorString()
			. $NPN_1->toColorString()
				. $SPT_1->toColorString()
				. $SPT_2->toColorString()
		. $OPT_1->toColorString()
		. $SWR_1->toColorString()
			. $NWN_1->toColorString()
				. $SWT_1->toColorString()
		. $ALT_1->toColorString()
		. $ALT_2->toColorString()
		. $ALT_3->toColorString()
		. $NAT->toColorString()
		. $EWT->toColorString()
		. $PER_1->toColorString()
		. $REC_1->toColorString()
		. $REC_2->toColorString()
		. $ORN->toColorString()
		. $INS_1->toColorString()
			. $IND_1->toColorString()
		. $ARI_1->toColorString()
		. $ARI_2->toColorString()
		. $XRF_1->toColorString()

	. $Transmission->_data['Structure']['Groups'][0]->_data['Records']['GRT_GroupTrailer']->toColorString()
	. $Transmission->_data['Records']['TRL_TransmissionTrailer']->toColorString()
;
//exit;



exit;

// Validation testing

$Transmission->_data['Content']['HDR_TransmissionHeader']->setFieldLevelValidationRules();
$ValidationRules = $Transmission->_data['Content']['HDR_TransmissionHeader']->getFieldLevelValidationRules();

var_dump($Transmission->_data['Content']['HDR_TransmissionHeader']->__getContentFormattedValue('Version'));

foreach ($ValidationRules as $ValidationRule) {
	echo 'Validating '
		. $ValidationRule->getRecord()->RecordType
		. ' Rule ' . $ValidationRule->getRuleNumber()
		. ': ' . $ValidationRule->getDescription()
		. ' for value "' . $ValidationRule->getFormattedValue() . '"'
		. ':' . PHP_EOL
		. '  ' . ($ValidationRule->validate() ? 'true' : 'false') . PHP_EOL
	;
}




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


echo $Transmission->toString();

// File handling


exit;

/**
 * Public interface, third layer
 */
/*
$WorkRegistration = new Cwrphp\Common\WriteCWRInterface;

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
