<?php

declare(strict_types=1);

namespace Cwrphp\Validation;

/**
 * One failed (or unverifiable) edit against one subject.
 */
final class Violation implements \JsonSerializable
{
	public const KIND_VIOLATION = 'violation';
	public const KIND_UNVERIFIABLE = 'unverifiable';

	private Edit $edit;
	private $subject;
	private string $message;
	private string $kind;
	private ?string $value;

	public function __construct(Edit $edit, $subject, string $message, string $kind = self::KIND_VIOLATION, ?string $value = null)
	{
		$this->edit = $edit;
		$this->subject = $subject;
		$this->message = $message;
		$this->kind = $kind;
		$this->value = $value;
	}

	public function getEdit(): Edit
	{
		return $this->edit;
	}

	/**
	 * The Model the edit was evaluated against: a Record, a TransactionGroup, a Group or the Transmission.
	 */
	public function getSubject()
	{
		return $this->subject;
	}

	/**
	 * The record this violation points at, when the subject is a record.
	 */
	public function getRecord()
	{
		return $this->subject instanceof \Cwrphp\Model && $this->subject->getModelType() === \Cwrphp\Model::MODEL_TYPE_RECORD && method_exists($this->subject, 'getRecordType') ? $this->subject : null;
	}

	public function getRecordType(): ?string
	{
		$record = $this->getRecord();
		return $record ? $record->getRecordType() : $this->edit->getRecordType();
	}

	public function getFieldKey(): ?string
	{
		return $this->edit->getFieldKey();
	}

	/**
	 * The offending field value as written on file (trimmed), when applicable.
	 */
	public function getValue(): ?string
	{
		return $this->value;
	}

	public function getMessage(): string
	{
		return $this->message;
	}

	public function getLevel(): string
	{
		return $this->edit->getLevel();
	}

	public function getKind(): string
	{
		return $this->kind;
	}

	public function isUnverifiable(): bool
	{
		return $this->kind === self::KIND_UNVERIFIABLE;
	}

	public function isRejecting(): bool
	{
		return $this->kind === self::KIND_VIOLATION && in_array($this->getLevel(), Level::REJECTING, true);
	}

	/**
	 * Record sequence number of the subject record, when known.
	 */
	public function getRecordSequenceNumber(): ?int
	{
		$record = $this->getRecord();
		if (!$record) {
			return null;
		}
		$field = $record->_data[\Cwrphp\Model::MODEL_TYPE_FIELD]['RecordSequenceNumber'] ?? null;
		$v = $field ? $field->getRawValue() : null;
		return is_int($v) ? $v : null;
	}

	public function getTransactionSequenceNumber(): ?int
	{
		$record = $this->getRecord();
		if (!$record) {
			return null;
		}
		$field = $record->_data[\Cwrphp\Model::MODEL_TYPE_FIELD]['TransactionSequenceNumber'] ?? null;
		$v = $field ? $field->getRawValue() : null;
		return is_int($v) ? $v : null;
	}

	public function __toString(): string
	{
		$where = $this->getRecordType();
		$rsn = $this->getRecordSequenceNumber();
		if ($rsn !== null) {
			$where .= sprintf(' #%d', $rsn);
		}
		$field = $this->getFieldKey() ? ' ' . $this->getFieldKey() : '';
		$value = $this->value !== null ? sprintf(' ["%s"]', $this->value) : '';
		return sprintf('[%s] %s %s%s%s: %s', $this->getLevel(), $this->edit->getId(), $where, $field, $value, $this->message);
	}

	public function jsonSerialize(): array
	{
		return [
			'id' => $this->edit->getId(),
			'kind' => $this->kind,
			'level' => $this->getLevel(),
			'scope' => $this->edit->getScope(),
			'recordType' => $this->getRecordType(),
			'transactionSequenceNumber' => $this->getTransactionSequenceNumber(),
			'recordSequenceNumber' => $this->getRecordSequenceNumber(),
			'field' => $this->getFieldKey(),
			'value' => $this->value,
			'message' => $this->message,
			'societies' => $this->edit->getSocieties(),
		];
	}
}
