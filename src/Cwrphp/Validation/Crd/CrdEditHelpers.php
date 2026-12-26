<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Brick\Math\BigDecimal;
use Brick\Math\BigRational;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Model\Crd\Structure\Transmission;

/**
 * Check builders shared by the CRD edits.
 */
trait CrdEditHelpers
{
	/**
	 * The SDN of the file the record belongs to, or null.
	 */
	protected static function sdnOf($record)
	{
		$t = $record->getTransmission();
		return $t ? $t->getSDN() : null;
	}

	protected static function remittanceCurrency($record): ?string
	{
		$sdn = self::sdnOf($record);
		$c = $sdn ? $sdn->getRemittanceCurrency() : null;
		return $c ? strtoupper(trim((string) $c)) : null;
	}

	/**
	 * True when the field is empty or holds an identifier declared by a record of $kind in the SDN group.
	 */
	protected static function declared(string $kind, string $fieldKey): callable
	{
		return function ($r, ValidationContext $ctx) use ($kind, $fieldKey) {
			$field = $r->field($fieldKey);
			if ($field->isEmpty()) {
				return true;
			}
			$index = CrdIndex::for($ctx);
			if (!$index->hasTransmission()) {
				return true;
			}
			return $index->isDeclared($kind, $field->getRawValue())
				? true
				: sprintf('%s "%s" was not declared by an %s record in this file', $field->getName(), trim((string) $field->getRawValue()), $kind);
		};
	}

	/**
	 * Currency code must be ISO 4217 and, when it differs from the SDN currency, have a CCR record.
	 */
	protected static function currencyWithRate(string $fieldKey): callable
	{
		return function ($r, ValidationContext $ctx) use ($fieldKey) {
			$field = $r->field($fieldKey);
			if ($field->isEmpty()) {
				return true;
			}
			if ($field->lookupMatches() === false) {
				return sprintf('%s "%s" is not an ISO 4217 currency code', $field->getName(), $field->getRawValue());
			}
			$code = strtoupper(trim((string) $field->getRawValue()));
			$remittance = self::remittanceCurrency($r);
			if ($remittance === null || $code === $remittance) {
				return true;
			}
			$index = CrdIndex::for($ctx);
			if ($index->hasTransmission() && !$index->isDeclared('CCR', $code)) {
				return sprintf('No CCR record provides a conversion rate for %s (SDN currency is %s)', $code, $remittance);
			}
			return true;
		};
	}

	/**
	 * A sign column must be "+" or "-" (when present).
	 */
	protected static function signValid(string $signKey): callable
	{
		return function ($r) use ($signKey) {
			$v = $r->field($signKey)->getRawValue();
			return $v === null || $v === '' || in_array(trim((string) $v), ['+', '-'], true);
		};
	}

	/**
	 * A sign column must be present ("+"/"-") when the amount is not zero.
	 */
	protected static function signRequiredWhenNonZero(string $amountKey, string $signKey): callable
	{
		return function ($r) use ($amountKey, $signKey) {
			$amount = $r->field($amountKey)->getRawValue();
			$sign = trim((string) $r->field($signKey)->getRawValue());
			if (is_int($amount) && $amount !== 0) {
				return in_array($sign, ['+', '-'], true);
			}
			return $sign === '' || in_array($sign, ['+', '-'], true);
		};
	}

	/**
	 * Shares expressed either as a fraction (numerator and denominator) or as a percentage:
	 * numerator present iff denominator present, numerator <= denominator, percentage only
	 * when the fraction is absent (rules 5-10 of MIP and their ADJ/FEO equivalents).
	 */
	protected static function fractionOrPercentage(string $numKey, string $denKey, string $pctKey, string $label): callable
	{
		return function ($r) use ($numKey, $denKey, $pctKey, $label) {
			$num = $r->field($numKey)->getRawValue();
			$den = $r->field($denKey)->getRawValue();
			$pct = $r->field($pctKey)->getRawValue();
			$hasNum = is_int($num) && $num !== 0;
			$hasDen = is_int($den) && $den !== 0;
			$hasPct = is_int($pct) && $pct !== 0;
			if ($hasNum !== $hasDen) {
				return "{$label}: numerator and denominator must both be present or both be absent";
			}
			if ($hasNum && $hasPct) {
				return "{$label}: a share is reported either as a fraction or as a percentage, not both";
			}
			if ($hasNum && $num > $den) {
				return "{$label}: numerator exceeds denominator";
			}
			return true;
		};
	}

	/**
	 * Remitted = gross - tax - commission - source tax - source commission, converted to the SDN
	 * currency with the CCR rate when the record currency differs. Tolerance: one unit of the
	 * last amount decimal when no conversion applies, otherwise one unit plus 0.1% of the amount
	 * (rates carry 6 decimals and societies round at different points).
	 */
	protected static function remittedEqualsNet(array $deductionKeys, string $grossKey = 'GrossRoyaltyAmount', string $remittedKey = 'RemittedRoyaltyAmount', string $currencyKey = 'Currency', bool $convert = true): callable
	{
		return function ($r, ValidationContext $ctx) use ($deductionKeys, $grossKey, $remittedKey, $currencyKey, $convert) {
			$gross = $r->field($grossKey)->getRawValue();
			$remitted = $r->field($remittedKey)->getRawValue();
			if (!is_int($gross) || !is_int($remitted)) {
				return true; // numeric checks report this
			}
			$net = $gross;
			foreach ($deductionKeys as $key) {
				$v = $r->field($key)->getRawValue();
				if (is_int($v)) {
					$net -= $v;
				}
			}
			$tolerance = 1;
			$code = strtoupper(trim((string) $r->field($currencyKey)->getRawValue()));
			$remittance = self::remittanceCurrency($r);
			if ($convert && $remittance !== null && $code !== '' && $code !== $remittance) {
				$t = $r->getTransmission();
				$ccr = $t ? $t->findCCR($code) : null;
				if (!$ccr || !is_int($ccr->getRate())) {
					return true; // missing CCR is reported by the currency edit
				}
				$net = (int) (string) BigDecimal::ofUnscaledValue($net, 0)
					->multipliedBy(BigDecimal::ofUnscaledValue($ccr->getRate(), 6))
					->toScale(0, \Brick\Math\RoundingMode::HALF_UP);
				$tolerance = 1 + (int) ceil(abs($net) * 0.001);
			}
			if (abs($remitted - $net) > $tolerance) {
				$places = $r->decimalPlacesFor($remittedKey);
				return sprintf('Remitted royalty amount %s does not equal gross less deductions%s (%s)', BigDecimal::ofUnscaledValue($remitted, $places), $tolerance > 1 ? ' converted at the CCR rate' : '', BigDecimal::ofUnscaledValue($net, $places));
			}
			return true;
		};
	}

	/**
	 * Sum of fractional and percentage shares of a set of records as a rational number (1 = 100%).
	 */
	protected static function shareSum(array $records, int $percentageDecimals, string $numKey, string $denKey, string $pctKey): BigRational
	{
		$sum = BigRational::zero();
		foreach ($records as $r) {
			$num = $r->field($numKey)->getRawValue();
			$den = $r->field($denKey)->getRawValue();
			$pct = $r->field($pctKey)->getRawValue();
			if (is_int($num) && is_int($den) && $den !== 0) {
				$sum = $sum->plus(BigRational::nd($num, $den));
			} elseif (is_int($pct)) {
				$sum = $sum->plus(BigRational::nd($pct, 100 * (10 ** $percentageDecimals)));
			}
		}
		return $sum;
	}

	/**
	 * Exploitation date/time rules shared by WEP, WEA, WER (3.0 ICC): time only for single instances.
	 */
	protected static function timeOnlyForInstances(string $aggregationKey, string $timeKey): callable
	{
		return function ($r) use ($aggregationKey, $timeKey) {
			$time = $r->field($timeKey)->getRawValue();
			if ($time === null || $time === 0) {
				return true;
			}
			return strtoupper(trim((string) $r->field($aggregationKey)->getRawValue())) === 'I'
				? true
				: 'Exploitation time must be zero unless a single performance (aggregation period I) is reported';
		};
	}

	/**
	 * Distribution category code must exist in the version of CRD the file follows.
	 */
	protected static function categoryForVersion(string $fieldKey): callable
	{
		return function ($r, ValidationContext $ctx) use ($fieldKey) {
			$field = $r->field($fieldKey);
			if ($field->isEmpty()) {
				return true;
			}
			if ($field->lookupMatches() === false) {
				return sprintf('%s "%s" is not a distribution category', $field->getName(), $field->getRawValue());
			}
			$version = $ctx->getFileVersion() ?? 3.0;
			$table = $field->getLookupTable()->getLookupTable();
			if (method_exists($table, 'codesFor') && !in_array(ltrim((string) $field->getRawValue(), '0'), $table->codesFor($version), true)) {
				return sprintf('%s %s was introduced after CRD %.1f', $field->getName(), $field->getRawValue(), $version);
			}
			return true;
		};
	}

	/**
	 * MDR/MDT sequence number must point at an MDR/MDT earlier in the same transaction (CRD 3.0).
	 */
	protected static function sequenceLink(string $fieldKey, string $targetType): callable
	{
		return function ($r) use ($fieldKey, $targetType) {
			$wanted = $r->field($fieldKey)->getRawValue();
			if (!is_int($wanted)) {
				return "{$fieldKey} must be numeric";
			}
			$own = $r->getRecordSequenceNumber();
			foreach ($r->getHeader()->getDetailRecordsOfType($targetType) as $candidate) {
				$seq = $candidate->getRecordSequenceNumber();
				if ($seq === $wanted && (!is_int($own) || $seq < $own)) {
					return true;
				}
			}
			return sprintf('%s %d does not point at a preceding %s record of this work', $r->field($fieldKey)->getName(), $wanted, $targetType);
		};
	}

	/**
	 * A record must be preceded by one of the given record types (or the transaction header when listed as "HEADER").
	 */
	protected static function precededBy(string ...$types): callable
	{
		return function ($r) use ($types) {
			$previous = $r->getPreviousRecord();
			if ($previous === null) {
				return true;
			}
			$type = $previous === $r->getHeader() ? 'HEADER' : $previous->getRecordType();
			return in_array($type, $types, true) ? true : sprintf('%s may not directly follow %s', $r->getRecordType(), $type === 'HEADER' ? $previous->getRecordType() : $type);
		};
	}

	/**
	 * Records of the transaction that follow the given record, in file order.
	 */
	protected static function recordsAfter($record): array
	{
		$out = [];
		$seen = false;
		foreach ($record->getHeader()->getDetailRecords() as $r) {
			if ($seen) {
				$out[] = $r;
			} elseif ($r === $record) {
				$seen = true;
			}
		}
		return $out;
	}

	/**
	 * Whether the recipient of the file is a publisher (SDN-8 holds an 11-digit IPI name number rather than a society code).
	 */
	protected static function recipientIsPublisher($record): bool
	{
		$sdn = self::sdnOf($record);
		$code = $sdn ? $sdn->getRecipientCode() : null;
		return is_int($code) && $code > 999;
	}

	/**
	 * Checks a numeric amount field is numeric; the field helpers do not know implied decimals.
	 */
	protected static function numeric(string ...$keys): callable
	{
		return function ($r) use ($keys) {
			foreach ($keys as $key) {
				$v = $r->field($key)->getRawValue();
				if ($v !== null && !is_int($v)) {
					return sprintf('%s must be numeric', $r->field($key)->getName());
				}
			}
			return true;
		};
	}

	protected static function identifierOf($value): string
	{
		return Transmission::normaliseIdentifier($value);
	}
}
