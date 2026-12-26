<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Cwrphp\Validation\Edit;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Support\Identifiers;

/**
 * Edits of the AHP, SIN/SID, RGT and ACK/SPW/UPA transactions
 * (CRD 2.2 Rev0 §6-9, CRD 3.0 Rev5 §6-9).
 */
final class OtherEdits
{
	use CrdEditHelpers;

	private const SIGN = ['+', '-'];

	public static function AHP(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "AHP".')->mustEqual('AHP'),
			Edit::field(4, 'InterestedPartyNumber')->tr()->describe('Interested party number. Must have been reported as IPI-4 interested party number in a preceding IPI record in this file.')->mustBeEntered()->check(self::declared('IPI', 'InterestedPartyNumber')),
			Edit::field(5, 'IPSociety')->tr()->describe('IP Society. Must be a valid society code in the IPI.')->mustBeEntered()->check(fn($r) => in_array($r->getIPSociety(), [0, 99], true) || $r->field('IPSociety')->lookupMatches() !== false),
			Edit::field(6, 'Currency')->tr()->describe('Currency. Must be a valid ISO-4217 code; if other than the SDN currency then a CCR record for the AHP currency must exist.')->mustBeEntered()->check(self::currencyWithRate('Currency')),
			Edit::field(7, 'PaymentAmount')->tr()->describe('Payment amount. Must be numeric with SDN-11 amount decimal places. May not be zero.')->mustBeEntered()->mustBeNumeric()
				->check(fn($r) => !is_int($r->getPaymentAmount()) || $r->getPaymentAmount() !== 0),
			Edit::field(8, 'PaymentSign')->tr()->describe('Payment sign. Must be "+" (positive) for a credit, or "-" (negative) for a debit.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(9, 'TaxRate')->tr()->describe('Tax rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(10, 'TaxAmount')->tr()->describe('Tax amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(11, 'CommissionAmount')->tr()->describe('Commission amount. Must be numeric and have SDN-11 amount decimal places.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(12, 'RemittedRoyaltyAmount')->tr()
				->describe('Remitted royalty amount. Must be numeric and equal the payment amount less the sum of all tax and commission amounts, converted into the SDN currency using the CCR rate.')
				->mustBeEntered()->mustBeNumeric()->check(self::remittedEqualsNet(['TaxAmount', 'CommissionAmount'], 'PaymentAmount', 'RemittedRoyaltyAmount', 'Currency')),
			Edit::field(13, 'RemittedRoyaltyAmountSign')->tr()->since(3.0)->describe('Remitted royalty amount sign. Must be "+" (positive) for a credit, or "-" (negative) for a debit.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(14, 'DistributionCategory')->tr()->since(3.0)->describe('Distribution category. Must be a value in the Distribution Category Type table.')->check(self::categoryForVersion('DistributionCategory')),
			Edit::field(15, 'CommissionRate')->tr()->since(3.0)->describe('Commission rate. Must be numeric and have SDN-12 percentage decimal places.')->mustBeEntered()->mustBeNumeric(),
		];
	}

	public static function SIN(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "SIN".')->mustEqual('SIN'),
			Edit::field(4, 'SIDType')->tr()
				->describe('SID type. Must uniquely identify the type of SID record that follows. The first three positions must be the CISAC code of the recipient society, or zeroes if the recipient is not a society.')
				->mustBeEntered()
				->check(function ($r) {
					$type = trim((string) $r->getSIDType());
					$prefix = substr($type, 0, 3);
					if (!ctype_digit($prefix)) {
						return 'The first three positions of the SID type must be a society code or zeroes';
					}
					$sdn = self::sdnOf($r);
					$recipient = $sdn ? $sdn->getRecipientCode() : null;
					if (is_int($recipient) && $recipient <= 999 && (int) $prefix !== $recipient) {
						return sprintf('SID type prefix %s does not match the recipient society %03d', $prefix, $recipient);
					}
					if (is_int($recipient) && $recipient > 999 && (int) $prefix !== 0) {
						return 'SID type prefix must be 000 when the recipient is not a society';
					}
					return true;
				}),
		];
	}

	public static function SIN_transaction(): array
	{
		return [
			Edit::transaction(1)->tr()->describe('A Society-specific Information Notification must be followed by at least one SID record.')->check(fn($tg) => count($tg->getDetailRecordsOfType('SID')) >= 1),
		];
	}

	public static function SID(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "SID".')->mustEqual('SID'),
			Edit::field(4, 'SIDType')->tr()->describe('SID type. Must equal the SID type of the SIN record that introduces it.')
				->mustBeEntered()->check(fn($r) => strtoupper(trim((string) $r->getSIDType())) === strtoupper(trim((string) $r->getHeader()->getSIDType()))),
			Edit::field(5, 'ReferenceTransactionSequence')->tr()->describe('Reference Transaction sequence. Must be numeric; zero if not applicable.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(6, 'ReferenceRecordSequence')->tr()->describe('Reference Record sequence. Must be numeric; zero if not applicable.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(7, 'ReferenceIdentifier')->tr()->describe('Reference identifier. Unique identifier of this record.')->mustBeEntered(),
		];
	}

	public static function RGT(): array
	{
		$sum = function (ValidationContext $ctx, array $types, string $amountKey, ?string $signKey = null): ?int {
			$t = $ctx->getTransmission();
			if (!$t) {
				return null;
			}
			$total = 0;
			foreach ($types as $type) {
				foreach ($type === 'AHP' ? $t->getTransactions('AHP') : self::detailRecords($t, $type) as $r) {
					$v = $r->field($amountKey)->getRawValue();
					if (!is_int($v)) {
						continue;
					}
					$total += $signKey !== null && trim((string) $r->field($signKey)->getRawValue()) === '-' ? -$v : $v;
				}
			}
			return $total;
		};
		$accumulation = fn(string $field, array $types, string $amountKey, ?string $signKey = null) => function ($r, ValidationContext $ctx) use ($sum, $field, $types, $amountKey, $signKey) {
			$expected = $sum($ctx, $types, $amountKey, $signKey);
			if ($expected === null || !is_int($r->field($field)->getRawValue())) {
				return true;
			}
			$actual = $r->field($field)->getRawValue();
			if ($signKey !== null || str_ends_with($field, 'Amount') && $r->hasField($field . 'Sign')) {
				$sign = $r->hasField($field . 'Sign') ? trim((string) $r->field($field . 'Sign')->getRawValue()) : '+';
				$actual = $sign === '-' ? -$actual : $actual;
			}
			return $actual === $expected ? true : sprintf('%s is %d but the records total %d', $r->field($field)->getName(), $actual, $expected);
		};

		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "RGT".')->mustEqual('RGT'),
			Edit::field(2, 'WExRemittedRoyaltyAmount')->tr()->describe('WEx remitted royalty amount. Accumulation of Remitted royalty amount values in all WEx records.')
				->mustBeNumeric()->check($accumulation('WExRemittedRoyaltyAmount', ['WEP', 'WEA', 'WER'], 'RemittedRoyaltyAmount')),
			Edit::field(3, 'ICCSourceSocietyContingencyAmount')->tr()->describe('ICC source society contingency amount. Net accumulation of Source society contingency amount values in ICC records.')
				->mustBeNumeric()->check($accumulation('ICCSourceSocietyContingencyAmount', ['ICC'], 'SourceSocietyContingencyAmount', 'SourceSocietyContingencyAmountSign')),
			Edit::field(3.1, 'ICCRemittingSocietyContingencyAmount')->tr()->describe('ICC remitting society contingency amount. Net accumulation of Remitting society contingency amount values in ICC records.')
				->mustBeNumeric()->check($accumulation('ICCRemittingSocietyContingencyAmount', ['ICC'], 'RemittingSocietyContingencyAmount', 'RemittingSocietyContingencyAmountSign')),
			Edit::field(3.2, 'ADJAdjustmentAmount')->tr()->describe('ADJ adjustment amount. Net accumulation of Adjustment amount values in ADJ records.')
				->mustBeNumeric()->check($accumulation('ADJAdjustmentAmount', ['ADJ'], 'AdjustmentAmount', 'AdjustmentAmountSign')),
			Edit::field(3.3, 'FEOReturnAmount')->tr()->describe('FEO return amount. Net accumulation of Fee in Error amount values in FEO records.')
				->mustBeNumeric()->check($accumulation('FEOReturnAmount', ['FEO'], 'FeeInErrorAmount', 'FeeInErrorAmountSign')),
			Edit::field(2.1, 'WEPGrossRoyaltyAmount')->tr()->describe('WEP Gross royalty amount. Accumulation of Gross royalty amount values in WEP records.')
				->mustBeNumeric()->check($accumulation('WEPGrossRoyaltyAmount', ['WEP'], 'GrossRoyaltyAmount')),
			Edit::field(2.2, 'WEAGrossRoyaltyAmount')->tr()->describe('WEA Gross royalty amount. Accumulation of Gross royalty amount values in WEA records.')
				->mustBeNumeric()->check($accumulation('WEAGrossRoyaltyAmount', ['WEA'], 'GrossRoyaltyAmount')),
			Edit::field(2.3, 'WERGrossRoyaltyAmount')->tr()->describe('WER Gross royalty amount. Accumulation of Gross royalty amount values in WER records.')
				->mustBeNumeric()->check($accumulation('WERGrossRoyaltyAmount', ['WER'], 'GrossRoyaltyAmount')),
			Edit::field(2.4, 'AHPGrossAmount')->tr()->until(2.2)->describe('AHP Gross amount. Accumulation of Remitted royalty amount values in AHP records.')
				->mustBeNumeric()->check($accumulation('AHPGrossAmount', ['AHP'], 'RemittedRoyaltyAmount')),
			Edit::field(2.4, 'AHPGrossAmount')->tr()->since(3.0)->describe('AHP Gross amount. Net accumulation of Payment amount values in AHP records, followed by a sign.')
				->mustBeNumeric()->check($accumulation('AHPGrossAmount', ['AHP'], 'PaymentAmount', 'PaymentSign')),
			Edit::field(2.5, 'WBIGrossRoyaltyAmount')->tr()->since(3.0)->describe('WBI Gross royalty amount. Accumulation of Gross royalty amount values in WBI records.')
				->mustBeNumeric()->check($accumulation('WBIGrossRoyaltyAmount', ['WBI'], 'GrossRoyaltyAmount')),
			Edit::field(2.6, 'ICCGrossContingencyAmount')->tr()->since(3.0)->describe('ICC Gross contingency amount. Accumulation of Gross society contingency amount values in ICC records.')
				->mustBeNumeric()->check($accumulation('ICCGrossContingencyAmount', ['ICC'], 'GrossSocietyContingencyAmount')),
			Edit::field(3.4, 'WEPRemittedRoyaltyAmount')->tr()->since(3.0)->describe('WEP Remitted royalty amount. Accumulation of Remitted royalty amount values in WEP records.')
				->mustBeNumeric()->check($accumulation('WEPRemittedRoyaltyAmount', ['WEP'], 'RemittedRoyaltyAmount')),
			Edit::field(3.5, 'WEARemittedRoyaltyAmount')->tr()->since(3.0)->describe('WEA Remitted royalty amount. Accumulation of Remitted royalty amount values in WEA records.')
				->mustBeNumeric()->check($accumulation('WEARemittedRoyaltyAmount', ['WEA'], 'RemittedRoyaltyAmount')),
			Edit::field(3.6, 'WERRemittedRoyaltyAmount')->tr()->since(3.0)->describe('WER Remitted royalty amount. Accumulation of Remitted royalty amount values in WER records.')
				->mustBeNumeric()->check($accumulation('WERRemittedRoyaltyAmount', ['WER'], 'RemittedRoyaltyAmount')),
			Edit::field(3.7, 'WBIRemittedRoyaltyAmount')->tr()->since(3.0)->describe('WBI Remitted royalty amount. Accumulation of Remitted royalty amount values in WBI records.')
				->mustBeNumeric()->check($accumulation('WBIRemittedRoyaltyAmount', ['WBI'], 'RemittedRoyaltyAmount')),
			Edit::field(3.8, 'AHPRemittedRoyaltyAmount')->tr()->since(3.0)->describe('AHP Remitted royalty amount. Net accumulation of Remitted royalty amount values in AHP records, followed by a sign.')
				->mustBeNumeric()->check($accumulation('AHPRemittedRoyaltyAmount', ['AHP'], 'RemittedRoyaltyAmount', 'RemittedRoyaltyAmountSign')),
			Edit::field(4, 'ICCSourceSocietyContingencyAmountSign')->tr()->describe('Sign must be one of "+" for positive, "-" for negative.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(4.1, 'ICCRemittingSocietyContingencyAmountSign')->tr()->describe('Sign must be one of "+" for positive, "-" for negative.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(4.2, 'ADJAdjustmentAmountSign')->tr()->describe('Sign must be one of "+" for positive, "-" for negative.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(4.3, 'FEOReturnAmountSign')->tr()->describe('Sign must be one of "+" for positive, "-" for negative.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(4.4, 'AHPGrossAmountSign')->tr()->since(3.0)->describe('Sign must be one of "+" for positive, "-" for negative.')->mustBeEntered()->mustBeIn(self::SIGN),
			Edit::field(4.5, 'AHPRemittedRoyaltyAmountSign')->tr()->since(3.0)->describe('Sign must be one of "+" for positive, "-" for negative.')->mustBeEntered()->mustBeIn(self::SIGN),
		];
	}

	public static function RGT_transaction(): array
	{
		return [
			Edit::transaction(1)->gr()
				->describe('An RGT record can be preceded only by a GRH and followed only by a GRT: the RGT group holds exactly one transaction.')
				->check(fn($tg) => $tg->getGroup()->countTransactions() === 1 && $tg->getDetailRecords() === []),
		];
	}

	public static function ACK(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "ACK".')->mustEqual('ACK'),
			Edit::field(4, 'RemittingSocietyDistributionIdentifier')->tr()->describe('Remitting society distribution identifier. Must be equal to the value reported in SDN-4 in the inbound distribution that this file acknowledges.')->mustBeEntered(),
			Edit::field(4.1, 'RemittingSocietyDistributionIdentifier')->tr()->describe('Remitting society distribution identifier, accounting period and file name must match the acknowledged distribution.')->external('the acknowledged CRD file'),
			Edit::field(5, 'AccountingPeriodStart')->tr()->describe('Accounting period start. Must be equal to the SDN-6 accounting period start in the inbound distribution.')->mustBeEntered()->mustBeValidDate(),
			Edit::field(6, 'AccountingPeriodEnd')->tr()->describe('Accounting period end. Must be equal to the SDN-7 accounting period end in the inbound distribution.')->mustBeEntered()->mustBeValidDate(),
			Edit::field(7, 'FileName')->tr()->describe('File name. Must be equal to the name of the file that was used to report the inbound distribution.')->mustBeEntered(),
			Edit::record(1)->er()->describe('Only one "ACK" record per file and it must immediately follow the GRH Group Header.')
				->check(fn($r, ValidationContext $ctx) => !CrdIndex::for($ctx)->hasTransmission() || CrdIndex::for($ctx)->countRecords('ACK') === 1),
		];
	}

	public static function SPW(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "SPW".')->mustEqual('SPW'),
			Edit::field(2, 'SocietyWorkIdentifier')->tr()->describe('Society work identifier. Must be the MWN-4 society work identifier reported in the inbound distribution.')->mustBeEntered(),
			Edit::field(3, 'ISWC')->tr()->describe('ISWC. Must be a valid ISWC for the work identified by the society work identifier.')->check(fn($r) => $r->field('ISWC')->isEmpty() || Identifiers::isValidIswc((string) $r->getISWC())),
		];
	}

	public static function UPA(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "UPA".')->mustEqual('UPA'),
			Edit::field(2, 'OriginalRecordType')->tr()->describe('Original record type. Must be a CRD record type defined within this document, and equal to the type of the at-fault record.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(3, 'OriginalTransactionSequence')->tr()->describe('Original transaction sequence. Must equal that of the at-fault record.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(4, 'OriginalRecordSequence')->tr()->describe('Original record sequence. Must equal that of the at-fault record.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(6, 'SocietyWorkIdentifier')->tr()->describe('Society work identifier. If the at-fault record pertains to a musical work, this must be present and equal that in the MWN of the at-fault record.')
				->when(fn($r) => in_array(strtoupper(trim((string) $r->getOriginalRecordType())), array_merge(['MWN'], \Cwrphp\Model\CRD22\Record\TransactionHeaderRecord\MWN::DETAIL_RECORD_TYPES), true))->mustBeEntered(),
			Edit::field(7, 'ColumnNumber')->tr()->describe('Column number. Must be the number ("No") of the column in the layout that corresponds to the column whose contents triggered the fault condition.')->mustBeEntered()->mustBeNumeric(),
			Edit::field(9, 'ErrorCode')->tr()->describe('Error code. If the error condition corresponds to one of the "Error Types", the corresponding code must be provided here.')->mustMatchLookup(),
			Edit::field(10, 'ErrorDescription')->tr()->describe('Error description. Mandatory if the error condition is not described by a code.')
				->when(fn($r) => $r->field('ErrorCode')->isEmpty())->mustBeEntered(),
		];
	}

	/**
	 * Detail records of one type across every MWN of the file.
	 */
	private static function detailRecords($transmission, string $type): array
	{
		$out = [];
		foreach ($transmission->getTransactions('MWN') as $mwn) {
			foreach ($mwn->getDetailRecordsOfType($type) as $r) {
				$out[] = $r;
			}
		}
		return $out;
	}
}
