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

use League\CLImate\CLImate;
use Cwrphp\Model\CRD22\Structure\Transmission;
use Cwrphp\System\CrdFileInterface;

$climate = new CLImate();

/**
 * =================================================================
 * Building a CRD 2.2 distribution
 * =================================================================
 * CRD is a forward-reference model: the SDN transaction declares the
 * distribution and everything the works will refer to (exploitation
 * sources, interested parties, AV programs, recorded products); each
 * MWN transaction then reports one work, its shares and its royalties.
 * */
$T = new Transmission();
$T->setConfig(['CreationDate' => date_create('2025-09-30 15:14:10'), 'TransmissionDate' => date_create('2025-09-30 15:14:10')]);
$T->setSenderType('SO')->setSenderID(8)->setSenderName('APRA')->setSenderSocietyCode('008');
$T->setReceiverSocietyCode('052');

// --- SDN group: the distribution itself
$SDN = $T->createGroup('SDN')->createTransaction();
$SDN
	->setRemittingSocietyDistributionIdentifier('2025H2')
	->setTypeOfRightCategory('PER')
	->setAccountingPeriodStart('2025-01-01')
	->setAccountingPeriodEnd('2025-06-30')
	->setRecipientCode(52)
	->setNameOfRecipient('PRS')
	->setAmountDecimalPlaces(2)
	->setPercentageDecimalPlaces(2)
	->setRemittanceCurrency('GBP');

// Royalties are earned in AUD and remitted in GBP: declare the rate once
$SDN->createCCRRecord()->setCurrencyCode('AUD')->setDecimal('Rate', '0.512345');

$SDN->createESIRecord()
	->setExploitationSourceIdentifier('RADIO-2JJJ')->setExploitationSourceName('Triple J')->setExploitationSourceType('01')
	->setExploitationTerritoryCode(36)->setExploitationTerritoryAbbreviatedName('AUSTRALIA');

$SDN->createIPIRecord()->setInterestedPartyNumber('858132718')->setGenericTypeOfIP('C')->setIPNameNumber(858132718)->setIPName('FOX')->setIPFirstName('TOBY');
$SDN->createIPIRecord()->setInterestedPartyNumber('817344242')->setGenericTypeOfIP('P')->setIPNameNumber(817344242)->setIPName('MATERIA COLLECTIONS');

// --- MWN group: one transaction per work
$MWN = $T->createGroup('MWN')->createTransaction();
$MWN->setSocietyWorkIdentifier('GW12345678')->setOriginalWorkTitle('Megalovania')->setISWC('T9240313002')->setCompositeWorkIndicator(1);

$MWN->createMDSRecord()->setMDSIdentifier(1)->setTypeOfShareStructure(1);
$MWN->createMDRRecord()->setRightCode('PR');
$MWN->createMDTRecord()->setInterestTerritoryTISN(2136)->setInterestTerritoryTISAN('WORLD');

// Shares: percentages are scaled by SDN-12, amounts by SDN-11
$MWN->createMIPRecord()->setInterestedPartyNumber('858132718')->setIPSociety(10)->setIPRole('C')->setDecimal('SharePercentage', '50.00')->setContractIndicator('A');
$MWN->createMIPRecord()->setInterestedPartyNumber('817344242')->setIPSociety(52)->setIPRole('E')->setDecimal('SharePercentage', '50.00')->setContractIndicator('A');

$MWN->createWEPRecord()
	->setReferenceIdentifier('WEP-000001')->setDistributionCategory(20)->setExploitationSourceIdentifier('RADIO-2JJJ')
	->setQuantity(12)->setAggregationPeriodType('Q')->setExploitationDate('2025-01-01')
	->setBasisOfRateCalculation('S')->setCurrency('AUD')
	->setDecimal('GrossRoyaltyAmount', '120.00')->setDecimal('TaxRate', '0')->setDecimal('TaxAmount', '0')
	->setDecimal('CommissionAmount', '12.00')->setDecimal('SourceSocietyTaxAmount', '0')->setDecimal('SourceSocietyCommissionAmount', '0')
	->setDecimal('RemittedRoyaltyAmount', '55.33');

// --- RGT group: control totals
$RGT = $T->createGroup('RGT')->createTransaction();
$RGT->setDecimal('WExRemittedRoyaltyAmount', '55.33')
	->setSignedDecimal('ICCSourceSocietyContingencyAmount', 'ICCSourceSocietyContingencyAmountSign', '0')
	->setSignedDecimal('ICCRemittingSocietyContingencyAmount', 'ICCRemittingSocietyContingencyAmountSign', '0')
	->setSignedDecimal('ADJAdjustmentAmount', 'ADJAdjustmentAmountSign', '0')
	->setSignedDecimal('FEOReturnAmount', 'FEOReturnAmountSign', '0')
	->setDecimal('WEPGrossRoyaltyAmount', '120.00')->setDecimal('WEAGrossRoyaltyAmount', '0')
	->setDecimal('WERGrossRoyaltyAmount', '0')->setDecimal('AHPGrossAmount', '0');


/**
 * =================================================================
 * Output: fixed-length records, CIS file name
 * =================================================================
 * */
$climate->border();
$climate->out('File name: ' . (new CrdFileInterface())->setTransmission($T)->setFilenameFromTransmission());
$climate->out('Every record is padded to ' . Transmission::RECORD_LENGTH . ' characters');
$climate->border();
echo $T->getFormattedTextColored();
$climate->br();


/**
 * =================================================================
 * Reading it back
 * =================================================================
 * */
$parsed = (new CrdFileInterface())->parseString($T->getFormattedText());
$work = $parsed->getTransactions('MWN')[0];
$climate->border();
$climate->out(sprintf(
	'%s: %d interested parties, %s %s gross from %s',
	$work->getOriginalWorkTitle(),
	count($work->getMIPRecords()),
	$work->getWEPRecords()[0]->getDecimal('GrossRoyaltyAmount'),
	$work->getWEPRecords()[0]->getCurrency(),
	$parsed->findESI($work->getWEPRecords()[0]->getExploitationSourceIdentifier())->getExploitationSourceName(),
));
$climate->out('Remittance currency: ' . $parsed->getSDN()->getRemittanceCurrency() . ', AUD rate ' . $parsed->findCCR('AUD')->getDecimal('Rate'));
$climate->border();
$climate->br();


/**
 * =================================================================
 * Validation
 * =================================================================
 * The same engine that validates CWR runs the CRD edits (CRD 2.2 Rev0
 * and 3.0 Rev0-5 numbering). The context knows the format, version and
 * revision from the Transmission; society profiles can scope rules with
 * VersionRange::crd(3.0)->revisions(5).
 * */
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;

$show = function ($report) use ($climate) {
	$climate->out($report->getSummary());
	foreach ($report as $violation) {
		$climate->error((string) $violation);
	}
	$climate->br();
};

$climate->border();
$climate->out('Validated as written');
$climate->border();
$show((new TransmissionValidator())->validate($T, ValidationContext::forTransmission($T)->setReportUnverifiable(false)));

$climate->border();
$climate->out('Validated with a payment pointing at an undeclared source and shares of 90%');
$climate->border();
$MWN->getWEPRecords()[0]->setExploitationSourceIdentifier('NOWHERE');
$MWN->getMIPRecords()[0]->setDecimal('SharePercentage', '40.00');
$show((new TransmissionValidator())->validate($T, ValidationContext::forTransmission($T)->setReportUnverifiable(false)));
