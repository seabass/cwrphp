<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Support;

use Cwrphp\Model\CRD30\Structure\Transmission;

/**
 * The CRD 3.0 Rev5 counterpart of ExampleCrdTransmissionBuilder: the same APRA to PRS
 * distribution, using the fields 3.0 added (MDR/MDT sequence links, commission rates,
 * sound carrier and track artists, the extended ICC, AHP signs and the longer RGT).
 *
 *   SDN group  SDN, CCR, ESI x3, IPI x3, API, RPI
 *   MWN group  MWN "Megalovania": MDS, MDR x2, MDT, MIP x2, WEP, WEA, WER, WBI, ICC
 *              MWN "Hopes and Dreams": MDS, MDR, MDT, MIP x2, ADJ
 *   AHP group  one ad hoc payment
 *   RGT group  grand totals
 */
final class ExampleCrd30TransmissionBuilder
{
	public const CREATION_DATE = '2025-09-30 15:14:10';

	/**
	 * @return array{transmission: Transmission, records: array<string, object>}
	 */
	public static function build(?int $revision = null): array
	{
		$T = new Transmission($revision);
		$fixed = date_create(self::CREATION_DATE);
		$T->setConfig(['CreationDate' => $fixed, 'TransmissionDate' => $fixed]);

		$T->setSenderType('SO')->setSenderID(8)->setSenderName('APRA')->setSenderSocietyCode('008');
		$T->setReceiverSocietyCode('052');

		$records = [];
		$records['HDR'] = $T->__getRecord('HDR');
		$records['TRL'] = $T->__getRecord('TRL');

		// ---------------------------------------------------------------- SDN
		$G = $T->createGroup('SDN');
		$records['GRH'] = $G->__getRecord('GRH');
		$records['GRT'] = $G->__getRecord('GRT');
		$SDN = $records['SDN'] = $G->createTransaction();
		$SDN
			->setRemittingSocietyDistributionIdentifier('2025H2')
			->setTypeOfRightCategory('BOT')
			->setAccountingPeriodStart('2025-01-01')
			->setAccountingPeriodEnd('2025-06-30')
			->setRecipientCode(52)
			->setNameOfRecipient('PRS')
			->setBankPaymentDate('2025-09-25')
			->setAmountDecimalPlaces(4)
			->setPercentageDecimalPlaces(2)
			->setRemittanceCurrency('GBP');

		$records['CCR'] = $SDN->createCCRRecord()->setCurrencyCode('AUD')->setDecimal('Rate', '0.512345');

		$records['ESI'] = $SDN->createESIRecord()
			->setExploitationSourceIdentifier('RADIO-2JJJ')->setExploitationSourceName('Triple J')->setExploitationSourceType('01')
			->setExploitationTerritoryCode(36)->setExploitationTerritoryAbbreviatedName('AUSTRALIA');
		$SDN->createESIRecord()
			->setExploitationSourceIdentifier('TV-ABC1')->setExploitationSourceName('ABC TV')->setExploitationSourceType('02')
			->setExploitationTerritoryCode(36)->setExploitationTerritoryAbbreviatedName('AUSTRALIA');
		$SDN->createESIRecord()
			->setExploitationSourceIdentifier('LABEL-MATERIA')->setExploitationSourceName('Materia Collective')->setExploitationSourceType('10')
			->setExploitationTerritoryCode(36)->setExploitationTerritoryAbbreviatedName('AUSTRALIA');

		$records['IPI'] = $SDN->createIPIRecord()->setInterestedPartyNumber('858132718')->setGenericTypeOfIP('C')->setIPNameNumber(858132718)->setIPName('FOX')->setIPFirstName('TOBY');
		$SDN->createIPIRecord()->setInterestedPartyNumber('817344242')->setGenericTypeOfIP('P')->setIPNameNumber(817344242)->setIPName('MATERIA COLLECTIONS');
		$SDN->createIPIRecord()->setInterestedPartyNumber('00216156786')->setGenericTypeOfIP('P')->setIPNameNumber(216156786)->setIPName('INCONNU EDITEUR');

		$records['API'] = $SDN->createAPIRecord()
			->setSocietyAVWorkIdentifier('AV-0001')->setAVWorkCategory('S')->setAVWorkTitle('Good Game')
			->setOriginalEpisodeTitle('The Undertale Episode')->setOriginalEpisodeNumber('S12E03')
			->setTotalDuration(1800)->setMusicDuration(600)->setProtectedMusicDuration(240)
			->setCountryOfOriginTerritoryCode(36)->setCountryOfOriginTerritoryAbbreviatedName('AUSTRALIA')->setYearOfProduction(2024);

		$records['RPI'] = $SDN->createRPIRecord()
			->setRecordedProductIdentifier('UNDERTALE-OST')->setEANUPCCode(859717915424)->setProductCatalogueNumber('MC-UT-001')
			->setSoundCarrierType('CD')->setSoundCarrierTitle('Undertale Soundtrack')
			->setSoundCarrierCountryOfOriginTerritoryCode(840)->setSoundCarrierCountryOfOriginTerritoryAbbreviatedName('UNITED STATES')
			->setProductTracks(101)->setPackQuantity(2)->setItemTracks(51)->setTrackProrateBasis('T')
			->setProductTotalDuration(2 * 3600 + 23 * 60)->setProductMusicDuration(2 * 3600 + 23 * 60)->setReleaseDate('2015-09-15')
			->setSoundCarrierArtist('Toby Fox');

		// ---------------------------------------------------------------- MWN
		$G = $T->createGroup('MWN');
		$MWN = $records['MWN'] = $G->createTransaction();
		$MWN->setSocietyWorkIdentifier('GW12345678')->setOriginalWorkTitle('Megalovania')->setISWC('T9240313002')
			->setCompositeWorkIndicator(1)->setInstrumentalOrVocalUse('I')->setMusicalWorkDistributionCategory('POP');

		$records['MDS'] = $MWN->createMDSRecord()->setMDSIdentifier(1)->setTypeOfShareStructure(1);   // record sequence 1
		$records['MDR'] = $MWN->createMDRRecord()->setRightCode('PR')->setTypeOfRightCategory('PER');  // 2
		$MWN->createMDRRecord()->setRightCode('MR')->setTypeOfRightCategory('MEC');                    // 3
		$records['MDT'] = $MWN->createMDTRecord()->setInterestTerritoryTISN(2136)->setInterestTerritoryTISAN('WORLD')->setIncludeExclude('+'); // 4

		$records['MIP'] = $MWN->createMIPRecord()->setInterestedPartyNumber('858132718')->setIPSociety(10)->setIPRole('C')->setDecimal('SharePercentage', '50.00')->setContractIndicator('A');
		$MWN->createMIPRecord()->setInterestedPartyNumber('817344242')->setIPSociety(52)->setIPRole('E')->setDecimal('SharePercentage', '50.00')->setContractIndicator('A');

		$records['WEP'] = $MWN->createWEPRecord()
			->setReferenceIdentifier('WEP-000001')->setDistributionCategory(20)->setExploitationSourceIdentifier('RADIO-2JJJ')
			->setQuantity(12)->setAggregationPeriodType('Q')->setExploitationDate('2025-01-01')->setSurveyType('C')->setDayOfWeekCode(0)
			->setBasisOfRateCalculation('S')->setDecimal('MinuteSecondPointValue', '1.4530')->setCurrency('AUD')
			->setDecimal('GrossRoyaltyAmount', '120.00')->setDecimal('TaxRate', '0')->setDecimal('TaxAmount', '0')
			->setDecimal('CommissionAmount', '12.00')->setDecimal('SourceSocietyTaxAmount', '0')->setDecimal('SourceSocietyCommissionAmount', '0')
			->setDecimal('RemittedRoyaltyAmount', '55.3333')->setDecimal('CommissionRate', '10.00')
			->setMDRSequenceNumber(2)->setMDTSequenceNumber(4);

		$records['WEA'] = $MWN->createWEARecord()
			->setReferenceIdentifier('WEA-000001')->setDistributionCategory(21)->setExploitationSourceIdentifier('TV-ABC1')
			->setQuantity(1)->setAggregationPeriodType('I')->setExploitationDate('2025-03-14')->setExploitationTime(20 * 3600 + 30 * 60)
			->setSocietyAVWorkIdentifier('AV-0001')->setDayOfWeekCode(1)->setOrigin('B')->setCueSequence(7)->setDuration(95)
			->setSurveyType('C')->setBasisOfRateCalculation('B')->setCurrency('AUD')
			->setDecimal('GrossRoyaltyAmount', '48.20')->setDecimal('TaxRate', '0')->setDecimal('TaxAmount', '0')
			->setDecimal('CommissionAmount', '4.82')->setDecimal('SourceSocietyTaxAmount', '0')->setDecimal('SourceSocietyCommissionAmount', '0')
			->setDecimal('RemittedRoyaltyAmount', '22.2300')->setRecordedProductNumber('UNDERTALE-OST')->setDecimal('CommissionRate', '10.00')
			->setMDRSequenceNumber(2)->setMDTSequenceNumber(4);

		$records['WER'] = $MWN->createWERRecord()
			->setReferenceIdentifier('WER-000001')->setDistributionCategory(10)->setExploitationSourceIdentifier('LABEL-MATERIA')
			->setQuantity(350)->setRecordedProductNumber('UNDERTALE-OST')->setISRC('USMC18411029')
			->setBasePriceType('P')->setSaleType('01')->setSalesPeriodStart('2025-01-01')->setSalesPeriodEnd('2025-06-30')
			->setDecimal('RoyaltyBasisPrice', '19.99')->setDuration(154)->setDecimal('TrackSharePercentage', '0.99')->setDecimal('CommissionRate', '10.00')
			->setCurrency('AUD')
			->setDecimal('GrossRoyaltyAmount', '70.00')->setDecimal('TaxRate', '0')->setDecimal('TaxAmount', '0')
			->setDecimal('CommissionAmount', '7.00')->setDecimal('SourceSocietyTaxAmount', '0')->setDecimal('SourceSocietyCommissionAmount', '0')
			->setDecimal('RemittedRoyaltyAmount', '32.2800')->setAggregationPeriodType('H')
			->setMDRSequenceNumber(3)->setMDTSequenceNumber(4)->setTrackArtist('Toby Fox');

		$records['WBI'] = $MWN->createWBIRecord()
			->setWorkExploitationReferenceIdentifier('WEP-000001')->setReferenceIdentifier('WBI-000001')->setBonusLevelPerformanceIndicator('LVL1')
			->setCurrency('AUD')->setDecimal('GrossRoyaltyAmount', '10.00')->setDecimal('TaxRate', '0')->setDecimal('TaxAmount', '0')
			->setDecimal('CommissionAmount', '1.00')->setDecimal('SourceSocietyTaxAmount', '0')->setDecimal('SourceSocietyCommissionAmount', '0')
			->setDecimal('RemittedRoyaltyAmount', '4.6111')->setDecimal('CommissionRate', '10.00')
			->setMDRSequenceNumber(2)->setMDTSequenceNumber(4);

		$records['ICC'] = $MWN->createICCRecord()
			->setReferenceIdentifier('ICC-000001')->setCurrency('AUD')
			->setSignedDecimal('RemittingSocietyContingencyAmount', 'RemittingSocietyContingencyAmountSign', '9.00')
			->setDecimal('ContingencyRate', '0')->setDistributionCategory(90)->setInterestedPartyNumber('858132718')
			->setDecimal('TaxAmount', '0')->setDecimal('CommissionAmount', '1.00')->setDecimal('SourceSocietyTaxAmount', '0')->setDecimal('SourceSocietyCommissionAmount', '0')
			->setDecimal('CommissionRate', '10.00')->setDecimal('GrossSocietyContingencyAmount', '10.00')->setDecimal('TaxRate', '0')
			->setAggregationPeriodType('H')->setExploitationDate('2025-01-01')
			->setMDRSequenceNumber(2)->setMDTSequenceNumber(4);

		$MWN2 = $G->createTransaction();
		$MWN2->setSocietyWorkIdentifier('GW12345679')->setOriginalWorkTitle('Hopes and Dreams')->setCompositeWorkIndicator(1);
		$MWN2->createMDSRecord()->setMDSIdentifier(1)->setTypeOfShareStructure(2);
		$MWN2->createMDRRecord()->setRightCode('PR')->setTypeOfRightCategory('PER');
		$MWN2->createMDTRecord()->setInterestTerritoryTISN(2136)->setInterestTerritoryTISAN('WORLD');
		$MWN2->createMIPRecord()->setInterestedPartyNumber('858132718')->setIPSociety(10)->setIPRole('C')->setDecimal('SharePercentage', '50.00');
		$MWN2->createMIPRecord()->setInterestedPartyNumber('00216156786')->setIPSociety(99)->setIPRole('E')->setDecimal('SharePercentage', '50.00');
		$records['ADJ'] = $MWN2->createADJRecord()
			->setReferenceIdentifier('ADJ-000001')->setOriginalReferenceIdentifier('0')->setOriginalDistributionIdentifier('2024H2')
			->setOriginalInterestedPartyNumber('858132718')->setOriginalIPName('FOX')->setOriginalIPFirstName('TOBY')
			->setDecimal('IncorrectSharePercentage', '25.00')->setDecimal('CorrectSharePercentage', '50.00')
			->setAdjustmentReasonCode(2)->setAdjustmentReasonCommentary('Revised documentation received 2025-02-01')
			->setAdjustmentReferenceNumber('ADJ-2025-0001')->setSignedDecimal('AdjustmentAmount', 'AdjustmentAmountSign', '15.50')
			->setAdjustmentCurrency('AUD')->setOriginalExploitationSourceIdentifier('RADIO-2JJJ');

		// ---------------------------------------------------------------- AHP
		$records['AHP'] = $T->createGroup('AHP')->createTransaction()
			->setInterestedPartyNumber('817344242')->setIPSociety(52)->setCurrency('AUD')
			->setSignedDecimal('PaymentAmount', 'PaymentSign', '100.00')->setDecimal('TaxRate', '0')->setDecimal('TaxAmount', '0')
			->setDecimal('CommissionAmount', '10.00')
			->setSignedDecimal('RemittedRoyaltyAmount', 'RemittedRoyaltyAmountSign', '46.1111')->setComments('Interest income')
			->setDistributionCategory(90)->setDecimal('CommissionRate', '10.00');

		// ---------------------------------------------------------------- RGT
		$records['RGT'] = $T->createGroup('RGT')->createTransaction()
			->setDecimal('WExRemittedRoyaltyAmount', '109.8433')
			->setSignedDecimal('ICCSourceSocietyContingencyAmount', 'ICCSourceSocietyContingencyAmountSign', '0')
			->setSignedDecimal('ICCRemittingSocietyContingencyAmount', 'ICCRemittingSocietyContingencyAmountSign', '9.00')
			->setSignedDecimal('ADJAdjustmentAmount', 'ADJAdjustmentAmountSign', '15.50')
			->setSignedDecimal('FEOReturnAmount', 'FEOReturnAmountSign', '0')
			->setDecimal('WEPGrossRoyaltyAmount', '120.00')->setDecimal('WEAGrossRoyaltyAmount', '48.20')
			->setDecimal('WERGrossRoyaltyAmount', '70.00')
			->setSignedDecimal('AHPGrossAmount', 'AHPGrossAmountSign', '100.00')
			->setDecimal('WBIGrossRoyaltyAmount', '10.00')->setDecimal('ICCGrossContingencyAmount', '10.00')
			->setDecimal('WEPRemittedRoyaltyAmount', '55.3333')->setDecimal('WEARemittedRoyaltyAmount', '22.23')
			->setDecimal('WERRemittedRoyaltyAmount', '32.28')->setDecimal('WBIRemittedRoyaltyAmount', '4.6111')
			->setSignedDecimal('AHPRemittedRoyaltyAmount', 'AHPRemittedRoyaltyAmountSign', '46.1111');

		return ['transmission' => $T, 'records' => $records];
	}

	/**
	 * One instance of every CRD 3.0 record type, attached to a transmission.
	 *
	 * @return array<string, object> record type => record
	 */
	public static function buildEveryRecordType(): array
	{
		$T = new Transmission();
		$records = [];
		$records['HDR'] = $T->__getRecord('HDR');
		$records['TRL'] = $T->__getRecord('TRL');

		$G = $T->createGroup('SDN');
		$records['GRH'] = $G->__getRecord('GRH');
		$records['GRT'] = $G->__getRecord('GRT');
		$SDN = $records['SDN'] = $G->createTransaction();
		foreach (['CCR', 'TDI', 'ESI', 'IPI', 'API', 'RPI'] as $type) {
			$records[$type] = $SDN->{'create' . $type . 'Record'}();
		}

		$MWN = $records['MWN'] = $T->createGroup('MWN')->createTransaction();
		foreach (['OIP', 'MDS', 'MDR', 'MDT', 'MIP', 'ICC', 'ADJ', 'FEO', 'WEP', 'WEA', 'WER', 'WBI', 'WUI'] as $type) {
			$records[$type] = $MWN->{'create' . $type . 'Record'}();
		}

		$records['AHP'] = $T->createGroup('AHP')->createTransaction();
		$SIN = $records['SIN'] = $T->createGroup('SIN')->createTransaction();
		$records['SID'] = $SIN->createSIDRecord();
		$records['RGT'] = $T->createGroup('RGT')->createTransaction();

		$ACK = $records['ACK'] = (new Transmission())->createGroup('ACK')->createTransaction();
		$records['SPW'] = $ACK->createSPWRecord();
		$records['UPA'] = $ACK->createUPARecord();

		return $records;
	}
}
