<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Cwrphp\Validation\Edit;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Support\Identifiers;

/**
 * Edits of the MWN detail records: OIP, MDS, MDR, MDT, MIP, ICC, ADJ, FEO, WEP, WEA, WER,
 * WBI and WUI (CRD 2.2 Rev0 §5.2-5.14, CRD 3.0 Rev5 §5.2-5.14).
 */
final class MwnDetailEdits
{
	use CrdEditHelpers;

	private const SIGN = ['+', '-'];

	public static function OIP(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "OIP".')->mustEqual('OIP'),
			Edit::field(2, 'OtherIPName')->tr()->describe('Other IP name. Must contain the name of the interested party.')->mustBeEntered(),
			Edit::field(4, 'OtherIPDescription')->tr()->describe('Other IP description. Must be present and contain information supporting the inclusion of the OIP data.')->mustBeEntered(),
			Edit::record(1)->tr()
				->describe('It is not valid to submit a work with only Other Interested Party OIP record(s) to identify interested parties.')
				->check(fn($r) => count($r->getHeader()->getDetailRecordsOfType('MIP')) >= 1 || MwnEdits::feoOnly($r->getTransactionGroup())),
		];
	}

	public static function MDS(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "MDS".')->mustEqual('MDS'),
			Edit::field(2, 'MDSIdentifier')->tr()->describe('MDS Identifier. The first MDS within a work is set to 1, and the value is incremented for each subsequent MDS within the same work.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(3, 'TypeOfShareStructure')->tr()->describe('Type of Share structure. Must be 0 (unknown), 1 when all the sharers are individually identified, or 2 when not all sharers are individually identified.')->mustBeEntered()->mustBeIn([0, 1, 2]),
			Edit::field(4, 'PaymentRuleIndicator')->tr()->describe('Payment rule indicator. "W" for the Warsaw Rule, "R" for the Rome Rule, otherwise blank.')->mustBeIn(['W', 'R']),
			Edit::field(5, 'WorkStatusStartDate')->tr()->describe('Work Status start date. Must be a valid date when present.')->mustBeValidDate(),
			Edit::field(6, 'WorkStatusEndDate')->tr()->describe('Work Status end date. Must be a valid date when present and not before the start date.')->mustBeValidDate()
				->check(fn($r) => !($r->getWorkStatusStartDate() instanceof \DateTimeInterface && $r->getWorkStatusEndDate() instanceof \DateTimeInterface) || $r->getWorkStatusEndDate() >= $r->getWorkStatusStartDate()),
			Edit::record(2)->tr()->describe('The MDS may be followed only by an MDR detail record.')
				->check(function ($r) {
					$after = self::recordsAfter($r);
					return $after === [] || $after[0]->getRecordType() === 'MDR' ? true : sprintf('MDS is followed by %s', $after[0]->getRecordType());
				}),
		];
	}

	public static function MDR(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "MDR".')->mustEqual('MDR'),
			Edit::field(2, 'RightCode')->tr()->describe('Right Code. Must be a single right code whose value is recorded in the IPI Right Code table.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(3, 'TypeOfRightCategory')->tr()
				->describe('Type of right category. Must be present if SDN-5 is "BOT"; if present and SDN-5 is not "BOT" it must equal SDN-5; if SDN-5 is "BOT" it must be PER or MEC.')
				->mustMatchLookup()
				->check(function ($r) {
					$sdn = self::sdnOf($r);
					if (!$sdn) {
						return true;
					}
					$file = strtoupper(trim((string) $sdn->getTypeOfRightCategory()));
					$mine = strtoupper(trim((string) $r->getTypeOfRightCategory()));
					if ($file === 'BOT') {
						return in_array($mine, ['PER', 'MEC'], true) ? true : 'Type of right category must be PER or MEC in a BOT file';
					}
					return $mine === '' || $mine === $file ? true : sprintf('Type of right category %s differs from the file category %s', $mine, $file);
				}),
			Edit::record(2)->tr()->describe('The MDR may be preceded only by the MDS or another MDR detail record.')->check(self::precededBy('MDS', 'MDR')),
			Edit::record(3)->tr()->describe('The MDR can be followed only by another MDR or a MDT detail record.')
				->check(function ($r) {
					$after = self::recordsAfter($r);
					return $after === [] || in_array($after[0]->getRecordType(), ['MDR', 'MDT'], true) ? true : sprintf('MDR is followed by %s', $after[0]->getRecordType());
				}),
		];
	}

	public static function MDT(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "MDT".')->mustEqual('MDT'),
			Edit::field(2, 'InterestTerritoryTISN')->tr()->describe('Interest territory TISN. Must be the numeric territory code whose value is recorded in the TIS database.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(3, 'InterestTerritoryTISNValidFromDate')->tr()->describe('Interest territory TISN valid-from date. Must be a valid date when present.')->mustBeValidDate(),
			Edit::field(4, 'InterestTerritoryTISAN')->tr()->describe('Interest territory TISAN. Must be the abbreviated territory name recorded in the TIS database for the TISN code above.')->mustBeEntered(),
			Edit::field(5, 'InterestTerritoryTISANValidFromDate')->tr()->describe('Interest territory TISAN valid-from date. Must be a valid date when present.')->mustBeValidDate(),
			Edit::field(6, 'IncludeExclude')->tr()->describe('Include/exclude. If present, must be a plus ("+") or minus ("-") sign.')->mustBeIn(self::SIGN),
			Edit::record(2)->tr()->describe('The MDT may be preceded only by an MDR or another MDT detail record.')->check(self::precededBy('MDR', 'MDT')),
		];
	}

	public static function MIP(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "MIP".')->mustEqual('MIP'),
			Edit::field(2, 'InterestedPartyNumber')->tr()->describe('Interested party number. Must have been reported as IPI-4 interested party number in a preceding IPI record in this file.')
				->mustBeEntered()->check(self::declared('IPI', 'InterestedPartyNumber')),
			Edit::field(3, 'IPSociety')->tr()
				->describe('IP Society. Must be a valid society code in the IPI; 099 when no valid membership agreement exists (the "unknown sharer" examples use it), 000 for public domain.')
				->mustBeEntered()
				->check(fn($r) => in_array($r->getIPSociety(), [0, 99], true) || $r->field('IPSociety')->lookupMatches() !== false),
			Edit::field(4, 'IPRole')->tr()->describe('IP role. Must be a value defined in "Works IP Role" table of ISAVI-0059R4.')->mustBeEntered(),
			Edit::field(4.1, 'IPRole')->tr()->describe('IP role. Must be a value defined in "Works IP Role" table of ISAVI-0059R4.')->external('AV Index and AVR Lookup Tables ISAVI-0059R4'),
			Edit::field(5, 'ShareNumerator')->tr()
				->describe('Share numerator and denominator must both be present or both absent, the numerator cannot exceed the denominator, and a percentage may be present only when the fraction is absent.')
				->check(self::fractionOrPercentage('ShareNumerator', 'ShareDenominator', 'SharePercentage', 'MIP share')),
			Edit::field(10, 'SharePercentage')->tr()->describe('Share percentage. If present, must have SDN-12 percentage decimal places and not exceed 100%.')
				->mustBeNumeric()
				->check(fn($r) => !is_int($r->getSharePercentage()) || $r->getSharePercentage() <= 100 * (10 ** $r->decimalPlacesFor('SharePercentage'))),
			Edit::field(11, 'NationalAdministratorNumber')->tr()
				->describe('National administrator number. If present, must have been reported as interested party number IPI-4 in a preceding IPI record in this file, and cannot be the identifier of a creator.')
				->check(self::declared('IPI', 'NationalAdministratorNumber'))
				->check(function ($r) {
					if ($r->field('NationalAdministratorNumber')->isEmpty() || !$r->getTransmission()) {
						return true;
					}
					$ipi = $r->getTransmission()->findIPI($r->getNationalAdministratorNumber());
					return !$ipi || strtoupper(trim((string) $ipi->getGenericTypeOfIP())) !== 'C' ? true : 'The national administrator is a creator';
				}),
			Edit::record(5)->tr()->describe('MIP records belong to a distribution status: an MIP must come after the MDS/MDR/MDT records of its status.')
				->check(function ($r) {
					foreach (MwnEdits::statusBlocks($r->getTransactionGroup()) as $mds => $records) {
						if (in_array($r, $records, true)) {
							return $mds !== -1 || MwnEdits::feoOnly($r->getTransactionGroup()) ? true : 'MIP appears before the first MDS of the work';
						}
					}
					return true;
				}),
		];
	}

	public static function ICC(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "ICC".')->mustEqual('ICC'),
			Edit::field(2, 'ExploitationSourceIdentifier')->tr()->describe('Exploitation source identifier. Must have been reported by an ESI-4 exploitation source identifier in a preceding ESI record in this file.')->check(self::declared('ESI', 'ExploitationSourceIdentifier')),
			Edit::field(3, 'Currency')->tr()->describe('Currency. Must be a valid ISO-4217 currency code; if other than the SDN currency then a CCR record for the ICC currency must exist.')->mustBeEntered()->check(self::currencyWithRate('Currency')),
			Edit::field(4, 'SourceSocietyContingencyAmount')->tr()->describe('Source society contingency amount. Must be numeric, with SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field(5, 'SourceSocietyContingencyAmountSign')->tr()->describe('Source society contingency amount sign. If the amount is present (not zero), this sign must be "+" or "-".')->check(self::signRequiredWhenNonZero('SourceSocietyContingencyAmount', 'SourceSocietyContingencyAmountSign')),
			Edit::field(6, 'RemittingSocietyContingencyAmount')->tr()->describe('Remitting society contingency amount. Must be numeric, with SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field(7, 'RemittingSocietyContingencyAmountSign')->tr()->describe('Remitting society contingency amount sign. If the amount is not zero, this sign must be "+" or "-".')->check(self::signRequiredWhenNonZero('RemittingSocietyContingencyAmount', 'RemittingSocietyContingencyAmountSign')),
			Edit::field(8, 'ContingencyRate')->tr()->describe('Contingency rate. Use zero if no value is to be reported; otherwise SDN-12 percentage decimal places.')->mustBeNumeric(),
			Edit::field(9, 'DistributionCategory')->tr()->describe('Distribution type (category) must be a value in the Distribution Category Type table.')->check(self::categoryForVersion('DistributionCategory')),
			Edit::field(10, 'InterestedPartyNumber')->tr()
				->describe('Interested party number. Must have been reported as IPI-4 in a preceding IPI record; from CRD 3.0 it must also equal the interested party number of a preceding MIP record of this work.')
				->mustBeEntered()->check(self::declared('IPI', 'InterestedPartyNumber'))
				->check(function ($r, ValidationContext $ctx) {
					if (($ctx->getFileVersion() ?? 3.0) < 3.0) {
						return true;
					}
					$wanted = self::identifierOf($r->getInterestedPartyNumber());
					foreach ($r->getHeader()->getDetailRecordsOfType('MIP') as $mip) {
						if (self::identifierOf($mip->getInterestedPartyNumber()) === $wanted) {
							return true;
						}
					}
					return sprintf('No MIP of this work reports interested party %s', $r->getInterestedPartyNumber());
				}),
			Edit::field(11, 'TaxAmount')->tr()->since(3.0)->describe('Tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(12, 'CommissionAmount')->tr()->since(3.0)->describe('Commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(13, 'SourceSociety')->tr()->since(3.0)->describe('Source society. If present, must be the valid CISAC code of the society from which the remitting society received the contingency payment.')->mustMatchLookup(),
			Edit::field(14, 'SourceSocietyTaxAmount')->tr()->since(3.0)->describe('Source society tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(15, 'SourceSocietyCommissionAmount')->tr()->since(3.0)->describe('Source society commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(16, 'CommissionRate')->tr()->since(3.0)->describe('Commission rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(17, 'GrossSocietyContingencyAmount')->tr()->since(3.0)->describe('Gross society contingency amount. Must be numeric with SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(18, 'TaxRate')->tr()->since(3.0)->describe('Tax rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(19, 'AggregationPeriodType')->tr()->since(3.0)->describe('Aggregation period. Must be a code defined in the "Aggregation Period" table.')->mustMatchLookup(),
			Edit::field(20, 'ExploitationDate')->tr()->since(3.0)->describe('Exploitation date. Must be a valid YYYYMMDD date (zero allowed when the start date of the aggregation is not available).')->mustBeValidDate(),
			Edit::field(21, 'ExploitationTime')->tr()->since(3.0)->describe('Exploitation time. Valid HHMM 24-hour clock time-of-day if a single performance is reported (aggregation period "I"); otherwise must be zero.')->check(self::timeOnlyForInstances('AggregationPeriodType', 'ExploitationTime')),
			Edit::field(22, 'MDRSequenceNumber')->tr()->since(3.0)->describe('MDR sequence number. Must be one of the preceding MDR sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDRSequenceNumber', 'MDR')),
			Edit::field(22.1, 'MDTSequenceNumber')->tr()->since(3.0)->describe('MDT sequence number. Must be one of the preceding MDT sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDTSequenceNumber', 'MDT')),
			Edit::field(23, 'RemittingSocietyContingencyAmount')->tr()->since(3.0)
				->describe('The remitting society contingency amount (net) must equal the gross society contingency amount less tax, commission and source society deductions (ICC amounts stay in the ICC currency).')
				->check(self::remittedEqualsNet(['TaxAmount', 'CommissionAmount', 'SourceSocietyTaxAmount', 'SourceSocietyCommissionAmount'], 'GrossSocietyContingencyAmount', 'RemittingSocietyContingencyAmount', 'Currency', false)),
		];
	}

	public static function ADJ(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "ADJ".')->mustEqual('ADJ'),
			Edit::field(2, 'OriginalReferenceIdentifier')->tr()->describe('Original reference identifier. The reference identifier of the submitter\'s original detail record; a single zero ("0") when not available.')->mustBeEntered(),
			Edit::field(3, 'OriginalDistributionIdentifier')->tr()->describe('Original distribution identifier. Mandatory for debits (adjustment amount sign negative), optional for credits.')
				->when(fn($r) => trim((string) $r->getAdjustmentAmountSign()) === '-')->mustBeEntered(),
			Edit::field(7, 'IncorrectShareNumerator')->tr()->describe('Incorrect share numerator/denominator must both be present or both absent, the numerator cannot exceed the denominator, and a percentage may be present only when the fraction is absent.')
				->check(self::fractionOrPercentage('IncorrectShareNumerator', 'IncorrectShareDenominator', 'IncorrectSharePercentage', 'Incorrect share')),
			Edit::field(13, 'CorrectShareNumerator')->tr()->describe('Correct share numerator/denominator must both be present or both absent, the numerator cannot exceed the denominator, and a percentage may be present only when the fraction is absent.')
				->check(self::fractionOrPercentage('CorrectShareNumerator', 'CorrectShareDenominator', 'CorrectSharePercentage', 'Correct share')),
			Edit::field(19, 'AdjustmentReasonCode')->tr()->describe('Adjustment reason code. Must be present and must be a code defined in the "Adjustment Reason" table.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(20, 'AdjustmentReferenceNumber')->tr()->describe('Adjustment reference number. Must be present and must uniquely identify the adjustment from the submitter.')->mustBeEntered(),
			Edit::field(21, 'AdjustmentAmount')->tr()->describe('Adjustment amount. Must be non-zero and have SDN-11 decimal places.')->mustBeEntered()->mustBeNumeric()
				->check(fn($r) => !is_int($r->getAdjustmentAmount()) || $r->getAdjustmentAmount() !== 0),
			Edit::field(22, 'AdjustmentAmountSign')->tr()->describe('Adjustment amount sign. Must be "+" (positive) for a credit, or "-" (negative) for a debit.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(23, 'OriginalDistributionCategoryType')->tr()->describe('Original distribution category type. Must be a value in the Distribution Category Type table.')->check(self::categoryForVersion('OriginalDistributionCategoryType')),
			Edit::field(24, 'OriginalContainerIdentifier')->tr()
				->describe('Original container identifier. Must contain either a recorded product identifier previously specified in an RPI record, or a society AV work identifier previously specified in an API record in the current file.')
				->check(function ($r, ValidationContext $ctx) {
					if ($r->field('OriginalContainerIdentifier')->isEmpty() || !CrdIndex::for($ctx)->hasTransmission()) {
						return true;
					}
					$id = $r->getOriginalContainerIdentifier();
					return CrdIndex::for($ctx)->isDeclared('RPI', $id) || CrdIndex::for($ctx)->isDeclared('API', $id) ? true : sprintf('Container %s is neither an RPI nor an API identifier of this file', trim((string) $id));
				}),
			Edit::field(25, 'AdjustmentCurrency')->tr()->describe('Adjustment Currency. Must be a valid ISO-4217 code; if other than the SDN currency then a CCR record for the adjustment currency must exist.')->check(self::currencyWithRate('AdjustmentCurrency')),
			Edit::field(26, 'OriginalExploitationSourceIdentifier')->tr()->since(3.0)->describe('Original exploitation source. When provided, must be a value specified in an ESI record in this file.')->check(self::declared('ESI', 'OriginalExploitationSourceIdentifier')),
		];
	}

	public static function FEO(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record Type. Use FEO.')->mustEqual('FEO'),
			Edit::field(2, 'DistributionCategoryType')->tr()->describe('Distribution Category Type. Must be a value in the Distribution Category Type table.')->mustBeEntered()->check(self::categoryForVersion('DistributionCategoryType')),
			Edit::field(3, 'FeeInErrorReasonCode')->tr()->describe('Return Reason Code. Must be a code defined in the Fees in Error Reason Codes listed in the appendix.')->mustMatchLookup(),
			Edit::field(4, 'TypeOfRightCategory')->tr()->describe('Type of Right Category. Must be one of PER, MEC, BOT, SYN.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(7, 'OriginalDistributionIdentifier')->tr()->describe('Original Distribution Identifier. Must be the value used to identify the Original Society\'s distribution to the Receiving Society.')->mustBeEntered(),
			Edit::field(8, 'OriginalAdjustmentIndicator')->tr()->describe('Original Adjustment Indicator. Must be "Y" (yes) or "N" (no).')->mustBeEntered()->check(fn($r) => is_bool($r->getOriginalAdjustmentIndicator())),
			Edit::field(9, 'FullShareIndicator')->tr()->describe('Full Share Indicator must be "Y" if full share is returned or "N" if partial share is returned.')->mustBeEntered()->check(fn($r) => is_bool($r->getFullShareIndicator())),
			Edit::field(10, 'OriginalAmount')->tr()->describe('Original Amount. Must be numeric, not zero when the entire share is being returned, and in the currency FEO Currency.')
				->mustBeNumeric()
				->check(fn($r) => $r->getFullShareIndicator() !== true || (is_int($r->getOriginalAmount()) && $r->getOriginalAmount() !== 0) ? true : 'Original amount is required when the full share is returned'),
			Edit::field(11, 'OriginalAmountSign')->tr()->describe('Original Amount Sign. Must be "+" (positive) or "-" (negative) when the original amount is populated.')->check(self::signRequiredWhenNonZero('OriginalAmount', 'OriginalAmountSign')),
			Edit::field(12, 'FeeInErrorAmount')->tr()->describe('Fee In Error Amount. The amount that has been paid in error, in the FEO currency.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(13, 'FeeInErrorAmountSign')->tr()->describe('Fee In Error Amount Sign. Must be "+" (positive) or "-" (negative).')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(14, 'OriginalSocietyWorkIdentifier')->tr()->describe('Original Work Identifier. Must be equal to the value originally reported by the Original Society.')->mustBeEntered(),
			Edit::field(15, 'OriginalWorkTitle')->tr()->describe('Original Work Title. Must be identical to the title originally reported by the Original Society.')->mustBeEntered(),
			Edit::field(16, 'ISWC')->tr()->describe('ISWC. Must be a valid ISWC for the work identified by the original work identifier.')->check(fn($r) => $r->field('ISWC')->isEmpty() || Identifiers::isValidIswc((string) $r->getISWC())),
			Edit::field(19, 'OriginalInterestedPartyNumber')->tr()->describe('Original Interested Party Number. Must be the value used to identify the interested party in the Original Society\'s distribution.')->mustBeEntered(),
			Edit::field(20, 'OriginalIPName')->tr()->describe('Original IP Name. Name reported by the Original Society.')->mustBeEntered(),
			Edit::field(22, 'OriginalShareNumerator')->tr()->describe('Original share numerator/denominator must both be present or both absent and are mutually exclusive with the original share percentage.')
				->check(self::fractionOrPercentage('OriginalShareNumerator', 'OriginalShareDenominator', 'OriginalSharePercentage', 'Original share')),
			Edit::field(26, 'ResolvedIPSociety')->tr()->describe('Resolved IP Society. "Correct" identified IP society; if the society is unknown use "099".')
				->mustBeEntered()->check(fn($r) => $r->getResolvedIPSociety() === 99 || $r->field('ResolvedIPSociety')->lookupMatches() !== false),
			Edit::field(27, 'ResolvedIPNameNumber')->tr()->describe('Resolved IP-Name-Number. It must be an existing number in the IPI database.')->when(fn($r) => !$r->field('ResolvedIPNameNumber')->isEmpty())->external('IPI database'),
			Edit::field(28, 'ResolvedIPName')->tr()->describe('Resolved IP Name. Must be populated if the name of the resolved interested party is known (resolved society not 099).')
				->when(fn($r) => is_int($r->getResolvedIPSociety()) && $r->getResolvedIPSociety() !== 99)->mustBeEntered(),
			Edit::field(29, 'ReturnedShareNumerator')->tr()->describe('Returned share numerator/denominator must both be present or both absent and are mutually exclusive with the returned share percentage.')
				->check(self::fractionOrPercentage('ReturnedShareNumerator', 'ReturnedShareDenominator', 'ReturnedSharePercentage', 'Returned share')),
			Edit::field(32, 'Currency')->tr()->describe('Currency. Must be a valid ISO-4217 code; if other than the SDN currency then a CCR record for the FEO currency must exist.')->mustBeEntered()->check(self::currencyWithRate('Currency')),
		];
	}

	/**
	 * Edits shared by WEP, WEA and WER (numbers follow the WEP table; WEA/WER map the same rules).
	 */
	private static function exploitationCommon(array $numbers, string $recordType): array
	{
		$deductions = ['TaxAmount', 'CommissionAmount', 'SourceSocietyTaxAmount', 'SourceSocietyCommissionAmount'];
		return [
			Edit::field(1, 'RecordType')->tr()->describe("Record type. Use \"{$recordType}\".")->mustEqual($recordType),
			Edit::field($numbers['category'], 'DistributionCategory')->tr()->describe('Distribution type (category) must be a value in the Distribution Category Type table.')->mustBeEntered()->check(self::categoryForVersion('DistributionCategory')),
			Edit::field($numbers['esi'], 'ExploitationSourceIdentifier')->tr()->describe('Exploitation source identifier must be a value specified in an ESI record in this file.')->mustBeEntered()->check(self::declared('ESI', 'ExploitationSourceIdentifier')),
			Edit::field($numbers['currency'], 'Currency')->tr()->describe('Currency. Must be a valid ISO-4217 code; if other than the SDN currency then a CCR record for the currency must exist.')->mustBeEntered()->check(self::currencyWithRate('Currency')),
			Edit::field($numbers['gross'], 'GrossRoyaltyAmount')->tr()->describe('Gross royalty amount. Must be numeric with SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field($numbers['taxRate'], 'TaxRate')->tr()->describe('Tax rate. Must be numeric and have SDN-12 percentage decimal places. Zero if no tax was deducted.')->mustBeEntered()->mustBeNumeric(),
			Edit::field($numbers['taxAmount'], 'TaxAmount')->tr()->describe('Tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field($numbers['commission'], 'CommissionAmount')->tr()->describe('Commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field($numbers['sourceSociety'], 'SourceSociety')->tr()->describe('Source society. If present, must be the valid CISAC code of the society from which the remitting society received the royalty.')->mustMatchLookup(),
			Edit::field($numbers['sourceTax'], 'SourceSocietyTaxAmount')->tr()->describe('Source society tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field($numbers['sourceCommission'], 'SourceSocietyCommissionAmount')->tr()->describe('Source society commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field($numbers['remitted'], 'RemittedRoyaltyAmount')->tr()
				->describe('Remitted royalty amount. Must be numeric and have SDN-11 amount decimal places and equal the gross royalty amount less the sum of all tax and commission amounts, converted into the SDN currency using the CCR rate.')
				->mustBeEntered()->mustBeNumeric()->check(self::remittedEqualsNet($deductions)),
		];
	}

	private static function performanceCommon(array $numbers): array
	{
		return [
			Edit::field($numbers['quantity'], 'Quantity')->tr()->describe('Quantity. Number of performances being reported. Must be "1" if the aggregation period is "I" (instance).')
				->mustBeEntered()->mustBeNumeric()
				->check(fn($r) => strtoupper(trim((string) $r->getAggregationPeriodType())) !== 'I' || $r->getQuantity() === 1),
			Edit::field($numbers['aggregation'], 'AggregationPeriodType')->tr()->describe('Aggregation period. Must be a code defined in the "Aggregation Period" table.')->mustBeEntered()->mustMatchLookup(),
			Edit::field($numbers['date'], 'ExploitationDate')->tr()
				->describe('Exploitation date. Zero if the highest level aggregation is used; otherwise must be a valid YYYYMMDD date, the actual performance date for aggregation period "I".')
				->mustBeValidDate()
				->check(fn($r) => strtoupper(trim((string) $r->getAggregationPeriodType())) !== 'I' || $r->getExploitationDate() instanceof \DateTimeInterface ? true : 'A single performance (aggregation period I) needs its exploitation date'),
			Edit::field($numbers['time'], 'ExploitationTime')->tr()->describe('Exploitation time. Valid HHMM 24-hour clock time-of-day if a single performance is reported; otherwise must be zero.')
				->check(self::timeOnlyForInstances('AggregationPeriodType', 'ExploitationTime'))
				->check(fn($r) => !is_int($r->getExploitationTime()) || $r->getExploitationTime() < 24 * 3600 ? true : 'Exploitation time is not a time of day'),
			Edit::field($numbers['basis'], 'BasisOfRateCalculation')->tr()->describe('Basis of rate calculation. Must be a code defined in "Basis of Rate Calculation" table.')->mustBeEntered()->mustMatchLookup(),
		];
	}

	public static function WEP(): array
	{
		return array_merge(
			self::exploitationCommon(['category' => 2, 'esi' => 3, 'currency' => 12, 'gross' => 13, 'taxRate' => 14, 'taxAmount' => 15, 'commission' => 16, 'sourceSociety' => 17, 'sourceTax' => 18, 'sourceCommission' => 19, 'remitted' => 20], 'WEP'),
			self::performanceCommon(['quantity' => 4, 'aggregation' => 5, 'date' => 6, 'time' => 7, 'basis' => 11]),
			[
				Edit::field(8, 'ISRC')->tr()->describe('ISRC. Must be a validly formed International Standard Recording Code.')->check(fn($r) => $r->field('ISRC')->isEmpty() || Identifiers::isValidIsrc((string) $r->getISRC())),
				Edit::field(9, 'SurveyType')->tr()->describe('Survey type. If not blank, must be one of C=Census, S=Sampled, A=Analogy, U=Unknown/Not Applicable.')->mustBeIn(['C', 'S', 'A', 'U']),
				Edit::field(10, 'DayOfWeekCode')->tr()->describe('Day-of-week code. Must be 1 = weekday, 2 = weekend day, 0 = not applicable or unknown.')->mustBeIn([0, 1, 2]),
				Edit::field(21, 'MinuteSecondPointValue')->tr()->since(3.0)->describe('Minute/Second/Point Value. If provided must be numeric with SDN-11 amount decimal places.')->mustBeNumeric(),
				Edit::field(22, 'CommissionRate')->tr()->since(3.0)->describe('Commission rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
				Edit::field(23, 'MDRSequenceNumber')->tr()->since(3.0)->describe('MDR sequence number. Must be one of the preceding MDR sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDRSequenceNumber', 'MDR')),
				Edit::field(23.1, 'MDTSequenceNumber')->tr()->since(3.0)->describe('MDT sequence number. Must be one of the preceding MDT sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDTSequenceNumber', 'MDT')),
			],
		);
	}

	public static function WEA(): array
	{
		return array_merge(
			self::exploitationCommon(['category' => 2, 'esi' => 3, 'currency' => 13, 'gross' => 14, 'taxRate' => 15, 'taxAmount' => 16, 'commission' => 17, 'sourceSociety' => 18, 'sourceTax' => 19, 'sourceCommission' => 20, 'remitted' => 21], 'WEA'),
			self::performanceCommon(['quantity' => 4, 'aggregation' => 5, 'date' => 6, 'time' => 7, 'basis' => 12]),
			[
				Edit::field(8, 'SocietyAVWorkIdentifier')->tr()->describe('Society AV works identifier. Must have been reported as API-4 society AV work identifier in a preceding API record in this file.')->mustBeEntered()->check(self::declared('API', 'SocietyAVWorkIdentifier')),
				Edit::field(9, 'DayOfWeekCode')->tr()->describe('Day-of-week code. Must be one of 1 = week day, 2 = weekend day, 0 = not applicable or unknown.')->mustBeIn([0, 1, 2]),
				Edit::field(10, 'Origin')->tr()->describe('Origin. Must be a value defined in "Origin" table of ISAVI-0059R4.')->when(fn($r) => !$r->field('Origin')->isEmpty())->external('AV Index and AVR Lookup Tables ISAVI-0059R4'),
				Edit::field(11, 'SurveyType')->tr()->describe('Survey type. If present must be one of: "C" = Census, "S" = Sampled, "A" = Analogy.')->mustBeIn(['C', 'S', 'A']),
				Edit::field(11.1, 'Duration')->tr()->describe('Duration of this musical work usage in the AV production, in hours, minutes and seconds.')->mustBeEntered()->mustBeValidTime(),
				Edit::field(22, 'RecordedProductNumber')->tr()->since(3.0)->describe('Recorded product number. If provided, must have been reported as RPI-4 recorded product number in a preceding RPI record in this file.')->check(self::declared('RPI', 'RecordedProductNumber')),
				Edit::field(23, 'CommissionRate')->tr()->since(3.0)->describe('Commission rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
				Edit::field(24, 'MDRSequenceNumber')->tr()->since(3.0)->describe('MDR sequence number. Must be one of the preceding MDR sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDRSequenceNumber', 'MDR')),
				Edit::field(24.1, 'MDTSequenceNumber')->tr()->since(3.0)->describe('MDT sequence number. Must be one of the preceding MDT sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDTSequenceNumber', 'MDT')),
			],
		);
	}

	public static function WER(): array
	{
		return array_merge(
			self::exploitationCommon(['category' => 2, 'esi' => 3, 'currency' => 21, 'gross' => 22, 'taxRate' => 23, 'taxAmount' => 24, 'commission' => 25, 'sourceSociety' => 26, 'sourceTax' => 27, 'sourceCommission' => 28, 'remitted' => 29], 'WER'),
			[
				Edit::field(3.1, 'Quantity')->tr()->describe('Quantity. Number of sales.')->mustBeEntered()->mustBeNumeric(),
				Edit::field(4, 'RecordedProductNumber')->tr()->describe('Recorded product number. Must have been reported as RPI-4 recorded product number in a preceding RPI record in this file.')->check(self::declared('RPI', 'RecordedProductNumber')),
				Edit::field(5, 'ISRC')->tr()->describe('ISRC. If present, must be the unique International Standard Recording Code allocated to the recording.')->check(fn($r) => $r->field('ISRC')->isEmpty() || Identifiers::isValidIsrc((string) $r->getISRC())),
				Edit::field(6, 'CountryOfLicensingTerritoryCode')->tr()->describe('Country of licensing territory code. Must be a valid territory code in the TIS database when present.')->mustMatchLookup(),
				Edit::field(7, 'CountryOfLicensingTerritoryCodeValidFromDate')->tr()->describe('Country of licensing territory code valid from date. Must be a valid date.')->mustBeValidDate(),
				Edit::field(8, 'CountryOfLicensingTerritoryAbbreviatedName')->tr()->describe('Country of licensing territory abbreviated name. Must be present when a country of licensing territory code is given.')
					->when(fn($r) => !$r->field('CountryOfLicensingTerritoryCode')->isEmpty())->mustBeEntered(),
				Edit::field(9, 'CountryOfLicensingTerritoryAbbreviatedNameValidFromDate')->tr()->describe('Country of licensing territory abbreviated name valid from date. Must be a valid date.')->mustBeValidDate(),
				Edit::field(10, 'BasePriceType')->tr()->describe('Base price type. Must be a code defined in the "Price Type" table.')->mustMatchLookup(),
				Edit::field(11, 'SaleType')->tr()->describe('Sale type. Must be a code defined in the "Sale Type" table.')->mustMatchLookup(),
				Edit::field(12, 'SalesPeriodStart')->tr()->describe('Sales period start. Must be a valid YYYYMMDD date.')->mustBeEntered()->mustBeValidDate(),
				Edit::field(13, 'SalesPeriodEnd')->tr()->describe('Sales period end. Must be a valid YYYYMMDD date not before the sales period start.')->mustBeEntered()->mustBeValidDate()
					->check(fn($r) => !($r->getSalesPeriodStart() instanceof \DateTimeInterface && $r->getSalesPeriodEnd() instanceof \DateTimeInterface) || $r->getSalesPeriodEnd() >= $r->getSalesPeriodStart()),
				Edit::field(14, 'RoyaltyBasisPrice')->tr()->describe('Royalty basis price. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
				Edit::field(15, 'TrackCountryOfOriginTerritoryCode')->tr()->describe('Track country of origin territory code. Must be a valid territory code in the TIS database.')->mustMatchLookup(),
				Edit::field(16, 'TrackCountryOfOriginTerritoryCodeValidFromDate')->tr()->describe('Track country of origin territory code valid from date. Must be a valid date.')->mustBeValidDate(),
				Edit::field(17, 'TrackCountryOfOriginTerritoryAbbreviatedName')->tr()->describe('Track country of origin territory abbreviated name. Must be present when a track country of origin territory code is given.')
					->when(fn($r) => !$r->field('TrackCountryOfOriginTerritoryCode')->isEmpty())->mustBeEntered(),
				Edit::field(18, 'TrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate')->tr()->describe('Track country of origin territory abbreviated name valid from date. Must be a valid date.')->mustBeValidDate(),
				Edit::field(19, 'TrackSharePercentage')->tr()->describe('Track share percentage. Must be numeric and have SDN-12 percentage decimal places.')->mustBeNumeric(),
				Edit::field(20, 'CommissionRate')->tr()->describe('Commission rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
				Edit::field(30, 'AggregationPeriodType')->tr()->describe('Aggregation period type. Must be a code defined in the "Aggregation Period" table.')->mustMatchLookup(),
				Edit::field(31, 'SocietyAVWorkIdentifier')->tr()->since(3.0)->describe('Society AV works identifier. Must have been reported as API-4 society AV work identifier in a preceding API record in this file.')->check(self::declared('API', 'SocietyAVWorkIdentifier')),
				Edit::field(32, 'MDRSequenceNumber')->tr()->since(3.0)->describe('MDR sequence number. Must be one of the preceding MDR sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDRSequenceNumber', 'MDR')),
				Edit::field(32.1, 'MDTSequenceNumber')->tr()->since(3.0)->describe('MDT sequence number. Must be one of the preceding MDT sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDTSequenceNumber', 'MDT')),
			],
		);
	}

	public static function WBI(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "WBI".')->mustEqual('WBI'),
			Edit::field(3, 'WorkExploitationReferenceIdentifier')->tr()
				->describe('Work exploitation reference identifier. Must be a reference identifier (WEP-4, WEA-4 or WER-4) of a WEx record present in this file and preceding this record.')
				->mustBeEntered()
				->check(function ($r) {
					$wanted = self::identifierOf($r->getWorkExploitationReferenceIdentifier());
					$own = $r->getRecordSequenceNumber();
					foreach ($r->getHeader()->getDetailRecordsOfType('WEP', 'WEA', 'WER') as $wex) {
						if (self::identifierOf($wex->getReferenceIdentifier()) === $wanted && (!is_int($own) || $wex->getRecordSequenceNumber() < $own)) {
							return true;
						}
					}
					return sprintf('No preceding WEP/WEA/WER of this work has reference identifier %s', $r->getWorkExploitationReferenceIdentifier());
				}),
			Edit::field(4, 'Currency')->tr()->describe('Currency. Must be a valid ISO-4217 code; if other than the SDN currency then a CCR record must exist.')->mustBeEntered()->check(self::currencyWithRate('Currency')),
			Edit::field(5, 'GrossRoyaltyAmount')->tr()->describe('Gross royalty amount. Must be numeric with SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(6, 'TaxRate')->tr()->describe('Tax rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(7, 'TaxAmount')->tr()->describe('Tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field(8, 'CommissionAmount')->tr()->describe('Commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field(9, 'SourceSociety')->tr()->describe('Source society. If present, must be the valid CISAC code of the society from which the remitting society received the royalty.')->mustMatchLookup(),
			Edit::field(10, 'SourceSocietyTaxAmount')->tr()->describe('Source society tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field(11, 'SourceSocietyCommissionAmount')->tr()->describe('Source society commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeNumeric(),
			Edit::field(12, 'RemittedRoyaltyAmount')->tr()
				->describe('Remitted royalty amount. Must equal the gross royalty amount less the sum of all tax and commission amounts, converted into the SDN currency using the CCR rate.')
				->mustBeEntered()->mustBeNumeric()->check(self::remittedEqualsNet(['TaxAmount', 'CommissionAmount', 'SourceSocietyTaxAmount', 'SourceSocietyCommissionAmount'])),
			Edit::field(13, 'CommissionRate')->tr()->since(3.0)->describe('Commission rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(14, 'MDRSequenceNumber')->tr()->since(3.0)->describe('MDR sequence number. Must be one of the preceding MDR sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDRSequenceNumber', 'MDR')),
			Edit::field(14.1, 'MDTSequenceNumber')->tr()->since(3.0)->describe('MDT sequence number. Must be one of the preceding MDT sequence numbers within the same transaction (MWN).')->check(self::sequenceLink('MDTSequenceNumber', 'MDT')),
		];
	}

	public static function WUI(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "WUI".')->mustEqual('WUI'),
			Edit::field(2, 'UPIReferenceNumber')->tr()->describe('UPI reference number. Requires no validation beyond being numeric when present.')->mustBeNumeric(),
			Edit::record(1)->rr()->describe('The WUI reports the UPI reference of the immediately preceding WEx record, so it must follow a WEP, WEA or WER.')->check(self::precededBy('WEP', 'WEA', 'WER', 'WBI')),
		];
	}
}
