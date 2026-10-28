<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Support;

use Cwrphp\TransmissionApp;
use Cwrphp\LookupProcessor;

/**
 * Builds the "Megalovania" example transmission used by tests/example-01-basic.php,
 * with a fixed creation date so output is deterministic.
 */
final class ExampleTransmissionBuilder
{
	public const CREATION_DATE = '2025-09-30 15:14:10';

	/**
	 * @return array{app: TransmissionApp, transmission: \Cwrphp\Model\CWR22\Structure\Transmission, records: array<string, object>}
	 */
	public static function build(): array
	{
		$app = new TransmissionApp(2.2);
		$app->init();
		$fixed = date_create(self::CREATION_DATE);
		$app->setConfig([
			'defaultContactName' => "SEBASTIAN WOLFF",
			'defaultContactID' => 1,
			'CWR_VERSION' => 2.2,
			'CreationDate' => $fixed,
			'TransmissionDate' => $fixed,
		]);

		$Transmission = $app->Transmission;

		$Sender = (new LookupProcessor('SenderID'))->findValue("817344242");
		$Transmission
			->setSenderType('PB')
			->setSenderName($Sender['SenderName'])
			->setSenderID($Sender['SenderID'])
			->setSenderSocietyCode($Sender['Code'])
		;

		$Group = $Transmission->createGroup("NWR");
		$TransactionGroup = $Group->createTransactionGroup();

		$NWR = $TransactionGroup->getTransaction();
		$NWR
			->setWorkTitle("Megalovania")
			->setLanguageCode("en")
			->setSubmitterWorkNumber("MCMP-001-100")
			->setISWC("T-924.031.300-2")
			->setCopyrightDate("2017-04-27")
			->setCopyrightNumber("SR0000784995")
			->setDuration(600)
			->setRecordedIndicator("Y")
			->setMusicalWorkDistribution("POP")
			->setTextMusicRelationship("MUS")
			->setVersionType("ORI")
			->setMusicArrangement("ORI")
			->setLyricAdaptation("ORI")
			->setCWRWorkType("PP")
			->setGrandRightsIndicator(false)
			->setPriorityFlag(true)
		;

		$SocietyCodes = new LookupProcessor('SocietyCode');

		$SPU = $NWR->createSPURecord();
		$SPU
			->setPublisherSequenceNumber(1)
			->setInterestedPartyNumber(817344242)
			->setPublisherName("Materia Collections")
			->setPublisherType("E")
			->setPRAffiliationSocietyNumber($SocietyCodes->customSearch('findByCode', 'ASCAP'))
			->setPROwnershipShare(10000)
			->setMRSociety($SocietyCodes->customSearch('findByCode', 'HFA'))
			->setMROwnershipShare(10000)
		;

		$SPT = $SPU->createSPTRecord();
		$SPT
			->setPRCollectionShare(5000)
			->setMRCollectionShare(10000)
			->setSRCollectionShare(10000)
			->setTISNumericCode("810")
			->setInclusionExclusionIndicator("I")
		;

		$SWR = $NWR->createSWRRecord();
		$SWR
			->setInterestedPartyNumber(858132718)
			->setWriterLastName("Fox")
			->setWriterFirstName("Toby")
			->setWriterDesignationCode("C")
			->setWriterIPINameNumber(858132718)
			->setPRAffiliationSocietyNumber($SocietyCodes->customSearch('findByCode', 'ASCAP'))
			->setPROwnershipShare(5000)
			->setMRSociety($SocietyCodes->customSearch('findByCode', 'HFA'))
			->setMROwnershipShare(10000)
		;

		return [
			'app' => $app,
			'transmission' => $Transmission,
			'records' => [
				'HDR' => $Transmission->__getRecord('HDR'),
				'GRH' => $Group->__getRecord('GRH'),
				'NWR' => $NWR,
				'SPU' => $SPU,
				'SPT' => $SPT,
				'SWR' => $SWR,
				'GRT' => $Group->__getRecord('GRT'),
				'TRL' => $Transmission->__getRecord('TRL'),
			],
		];
	}

	/**
	 * Builds one instance of every record type the library knows, attached to a transmission.
	 *
	 * @return array<string, object> record type => record
	 */
	public static function buildEveryRecordType(): array
	{
		$app = new TransmissionApp(2.2);
		$app->init();
		$T = $app->Transmission;
		$records = [];

		$records['HDR'] = $T->__getRecord('HDR');
		$records['TRL'] = $T->__getRecord('TRL');

		$G = $T->createGroup('NWR');
		$records['GRH'] = $G->__getRecord('GRH');
		$records['GRT'] = $G->__getRecord('GRT');
		$NWR = $G->createTransactionGroup()->getTransaction();
		$records['NWR'] = $NWR;

		$SPU = $records['SPU'] = $NWR->createSPURecord();
		$records['NPN'] = $SPU->createNPNRecord();
		$records['SPT'] = $SPU->createSPTRecord();
		$records['OPT'] = $SPU->createOPTRecord();
		$records['OPU'] = $NWR->createOPURecord();
		$SWR = $records['SWR'] = $NWR->createSWRRecord();
		$records['NWN'] = $SWR->createNWNRecord();
		$records['SWT'] = $SWR->createSWTRecord();
		$records['PWR'] = $SWR->createPWRRecord();
		$OWR = $records['OWR'] = $NWR->createOWRRecord();
		$records['OWT'] = $OWR->createOWTRecord();
		$records['ALT'] = $NWR->createALTRecord();
		$records['NAT'] = $NWR->createNATRecord();
		$EWT = $records['EWT'] = $NWR->createEWTRecord();
		$records['NET'] = $EWT->createNETRecord();
		$records['NOW'] = $EWT->createNOWRecord();
		$VER = $records['VER'] = $NWR->createVERRecord();
		$records['NVT'] = $VER->createNVTRecord();
		$records['PER'] = $NWR->createPERRecord();
		$records['NPR'] = $NWR->createNPRRecord();
		$records['REC'] = $NWR->createRECRecord();
		$records['ORN'] = $NWR->createORNRecord();
		$INS = $records['INS'] = $NWR->createINSRecord();
		$records['IND'] = $INS->createINDRecord();
		$COM = $records['COM'] = $NWR->createCOMRecord();
		$records['NCT'] = $COM->createNCTRecord();
		$records['ARI'] = $NWR->createARIRecord();
		$records['XRF'] = $NWR->createXRFRecord();

		$GA = $T->createGroup('AGR');
		$AGR = $records['AGR'] = $GA->createTransactionGroup()->getTransaction();
		$records['TER'] = $AGR->createTERRecord();
		$IPA = $records['IPA'] = $AGR->createIPARecord();
		$records['NPA'] = $IPA->createNPARecord();

		$GK = $T->createGroup('ACK');
		$ACK = $records['ACK'] = $GK->createTransactionGroup()->getTransaction();
		$records['MSG'] = $ACK->createMSGRecord();

		foreach (['REV', 'ISW', 'EXC'] as $type) {
			$records[$type] = $T->createGroup($type)->createTransactionGroup()->getTransaction();
		}

		return $records;
	}
}
