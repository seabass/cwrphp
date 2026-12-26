<?php

declare(strict_types=1);

namespace Cwrphp\Model\Crd\Record;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Cwrphp\Model;
use Cwrphp\Exception\InvalidArgumentException;

/**
 * Base of every CRD record (control, transaction header and detail records), shared by all
 * CRD versions. Each version namespace (CRD22, CRD30) subclasses it.
 *
 * Amount and percentage fields are stored as integers with implied decimals, exactly as
 * they appear on file. The number of implied decimals is a property of the file (SDN-11
 * amount decimal places, SDN-12 percentage decimal places), so setDecimal()/getDecimal()
 * convert through the SDN of the transmission the record belongs to.
 */
abstract class BaseRecord extends Model
{
	protected $HeaderType; // [ControlRecord, TransactionHeaderRecord, DetailRecord]
	protected $RecordType; // [HDR, GRH, GRT, TRL, SDN, MWN, ...]

	/**
	 * The transaction this record belongs to (null for control records).
	 */
	protected $TransactionGroup = null;

	public const HEADER_TYPE_CONTROL_RECORD = "ControlRecord"; // one of [HDR, GRH, GRT, TRL]
	public const HEADER_TYPE_TRANSACTION_HEADER_RECORD = "TransactionHeaderRecord";
	public const HEADER_TYPE_DETAIL_RECORD = "DetailRecord";

	/**
	 * Decimals tag of a field whose implied decimals are SDN-11 (amount decimal places).
	 */
	public const DECIMALS_AMOUNT = 'amount';
	/**
	 * Decimals tag of a field whose implied decimals are SDN-12 (percentage decimal places).
	 */
	public const DECIMALS_PERCENTAGE = 'percentage';

	public function __construct($RecordType)
	{
		parent::__construct(Model::MODEL_TYPE_RECORD);

		$this->RecordType = $RecordType;

		return $this;
	}


	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */

	public function getRecordType()
	{
		return $this->RecordType;
	}

	public function getHeaderType()
	{
		return $this->HeaderType;
	}

	public function getTransactionGroup()
	{
		return $this->TransactionGroup;
	}

	/**
	 * The transaction header record (SDN, MWN, ...) this record belongs to, or null for control records.
	 */
	public function getTransactionHeader()
	{
		return $this->TransactionGroup ? $this->TransactionGroup->getTransaction() : null;
	}

	/**
	 * The transmission this record belongs to, or null when detached.
	 */
	public function getTransmission()
	{
		if ($this->TransactionGroup) {
			return $this->TransactionGroup->getGroup()->getTransmission();
		}
		return null;
	}

	public function getTransactionSequenceNumber()
	{
		return $this->field('TransactionSequenceNumber')->getRawValue();
	}

	public function getRecordSequenceNumber()
	{
		return $this->field('RecordSequenceNumber')->getRawValue();
	}

	/**
	 * The detail record written immediately before this one in the transaction, or the
	 * transaction header when this is the first detail record. Null for headers/control records.
	 */
	public function getPreviousRecord()
	{
		if (!$this->TransactionGroup) {
			return null;
		}
		$previous = $this->TransactionGroup->getTransaction();
		foreach ($this->TransactionGroup->getDetailRecords() as $record) {
			if ($record === $this) {
				return $previous;
			}
			$previous = $record;
		}
		return null;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */

	public function setTransactionSequenceNumber($value)
	{
		if ($value !== null && $value !== '') {
			$this->field('TransactionSequenceNumber')->setValue((int) $value);
		}
		return $this;
	}

	public function setRecordSequenceNumber($value)
	{
		if ($value !== null && $value !== '') {
			$this->field('RecordSequenceNumber')->setValue((int) $value);
		}
		return $this;
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	/**
	 * Field and record level edits of this record (CRD specification numbering).
	 */
	public function edits(): array
	{
		return \Cwrphp\Validation\Crd\CrdEdits::editsFor($this);
	}


	/**
	 * ==============================================
	 * IMPLIED DECIMALS
	 * ==============================================
	 */

	/**
	 * Number of implied decimal places of a field: fixed by the layout (CCR rate: 6) or
	 * taken from the SDN of the file (amounts: SDN-11, percentages: SDN-12). Falls back to
	 * two places when the record is not attached to a transmission with an SDN.
	 */
	public function decimalPlacesFor(string $fieldKey): int
	{
		$field = $this->field($fieldKey);
		if (!$field) {
			throw new InvalidArgumentException("Unknown field [{$fieldKey}] on {$this->RecordType}");
		}
		$decimals = $field->getDecimals();
		if ($decimals === null) {
			return 0;
		}
		if (is_int($decimals)) {
			return $decimals;
		}
		$sdn = $this->getTransmission() ? $this->getTransmission()->getSDN() : null;
		if ($decimals === self::DECIMALS_AMOUNT) {
			return $sdn && is_int($sdn->getAmountDecimalPlaces()) ? $sdn->getAmountDecimalPlaces() : 2;
		}
		if ($decimals === self::DECIMALS_PERCENTAGE) {
			return $sdn && is_int($sdn->getPercentageDecimalPlaces()) ? $sdn->getPercentageDecimalPlaces() : 2;
		}
		throw new InvalidArgumentException("Unknown decimals tag [{$decimals}] on {$this->RecordType}.{$fieldKey}");
	}

	/**
	 * Set a numeric field from a decimal value ("12.34", 12.34, BigDecimal), scaling it to
	 * the field's implied decimal places (rounding half up).
	 */
	public function setDecimal(string $fieldKey, $value)
	{
		$field = $this->field($fieldKey);
		if (!$field) {
			throw new InvalidArgumentException("Unknown field [{$fieldKey}] on {$this->RecordType}");
		}
		if ($value === null || $value === '') {
			$field->setValue(null);
			return $this;
		}
		$places = $this->decimalPlacesFor($fieldKey);
		$scaled = BigDecimal::of(is_float($value) ? number_format($value, $places + 2, '.', '') : $value)
			->toScale($places, RoundingMode::HALF_UP);
		if ($scaled->isNegative()) {
			throw new InvalidArgumentException("CRD amounts are unsigned; put the sign in the sign field ({$this->RecordType}.{$fieldKey})");
		}
		$field->setValue((int) (string) $scaled->getUnscaledValue());
		return $this;
	}

	/**
	 * The decimal value of a numeric field with implied decimals, or null when empty.
	 */
	public function getDecimal(string $fieldKey): ?BigDecimal
	{
		$field = $this->field($fieldKey);
		if (!$field) {
			throw new InvalidArgumentException("Unknown field [{$fieldKey}] on {$this->RecordType}");
		}
		$raw = $field->getRawValue();
		if (!is_int($raw)) {
			return null;
		}
		return BigDecimal::ofUnscaledValue($raw, $this->decimalPlacesFor($fieldKey));
	}

	/**
	 * Set an amount together with its sign field: CRD amounts are unsigned, the sign ("+"
	 * or "-") travels in the following column. Zero is written with a "+".
	 */
	public function setSignedDecimal(string $amountKey, string $signKey, $value)
	{
		if ($value === null || $value === '') {
			$this->setDecimal($amountKey, null);
			$this->field($signKey)->setValue(null);
			return $this;
		}
		$decimal = BigDecimal::of(is_float($value) ? number_format($value, $this->decimalPlacesFor($amountKey) + 2, '.', '') : $value);
		$this->setDecimal($amountKey, $decimal->abs());
		$this->field($signKey)->setValue($decimal->isNegative() ? '-' : '+');
		return $this;
	}

	/**
	 * The signed decimal value of an amount/sign pair, or null when the amount is empty.
	 */
	public function getSignedDecimal(string $amountKey, string $signKey): ?BigDecimal
	{
		$amount = $this->getDecimal($amountKey);
		if ($amount === null) {
			return null;
		}
		return trim((string) $this->field($signKey)->getRawValue()) === '-' ? $amount->negated() : $amount;
	}
}
