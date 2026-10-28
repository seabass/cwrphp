<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp;

use Cwrphp\Root;
use Cwrphp\System\Textadapter;
use Cwrphp\Validation\ModelValidator;
use Cwrphp\System\Guid;
use Cwrphp\Data\DataElement;

/**
 * Base of every structure (Transmission, Group, TransactionGroup) and record.
 *
 * Data is kept in three buckets: STRUCTURE (child structures), RECORD (child records or
 * record collections) and FIELD (DataElements). Exportables record the order in which the
 * Textadapter traverses them.
 */
abstract class Model extends Root
{
	public $_data;
	private $guid;
	protected $ModelType;

	protected $Exportables;
	protected $Validator = null;

	public const MODEL_TYPE_STRUCTURE = "STRUCTURE";
	public const MODEL_TYPE_RECORD = "RECORD";
	public const MODEL_TYPE_FIELD = "FIELD";

	public function __construct($ModelType)
	{
		parent::__construct();

		$this->ModelType = $ModelType;
		$this->guid = Guid::generate();

		$this->Exportables = [
			'Field' => [],
			'Traversable' => [],
		];

		$this->_data = [
			self::MODEL_TYPE_STRUCTURE => [],
			self::MODEL_TYPE_RECORD => [],
			self::MODEL_TYPE_FIELD => [],
		];
	}

	public function getGuid()
	{
		return $this->guid;
	}

	public function getModelType()
	{
		return $this->ModelType;
	}

	public function getFlatFieldArray()
	{
		$DataArray = [];
		foreach ($this->_data[self::MODEL_TYPE_FIELD] as $key => $DataElement) {
			$DataArray[$key] = $DataElement->getFormattedValue();
		}
		return $DataArray;
	}

	public function getExportables()
	{
		return $this->Exportables;
	}


	/**
	 * ==============================================
	 * DATA PROVIDERS
	 * ==============================================
	 */

	protected function _addStructure(string $StructureModelName, mixed $data)
	{
		$this->_data[self::MODEL_TYPE_STRUCTURE][$StructureModelName] = $data;
		$this->Exportables['Traversable'][] = [self::MODEL_TYPE_STRUCTURE, $StructureModelName];
	}

	protected function _addRecord(string $RecordModelName, mixed $data)
	{
		$this->_data[self::MODEL_TYPE_RECORD][$RecordModelName] = $data;
		$this->Exportables['Traversable'][] = [self::MODEL_TYPE_RECORD, $RecordModelName];
	}

	protected function _addField(string $DataElement_key, array $data = [])
	{
		$data['key'] = $DataElement_key;
		$this->_data[self::MODEL_TYPE_FIELD][$DataElement_key] = new DataElement($data);
		$this->Exportables['Field'][] = $DataElement_key;
	}

	/**
	 * Populate the fields of this record from one line of a CWR file.
	 * Dynamic values are disabled so the parsed values are kept as-is.
	 */
	public function parseData(string $RecordLineText)
	{
		if ($RecordLineText === '') {
			return false;
		}

		try {
			foreach ($this->_data[self::MODEL_TYPE_FIELD] as $DataElement) {
				$Value = substr($RecordLineText, $DataElement->getStart() - 1, $DataElement->getSize());
				$DataElement->setValue($Value === false ? '' : $Value);
				$DataElement->disableDynamicValue();
			}
			return true;
		} catch (\Throwable $e) {
			throw new \Cwrphp\Exception\ParseException('Cannot parse line into ' . static::class . ': ' . $e->getMessage(), 0, $e);
		}
	}


	/**
	 * ==============================================
	 * FIELD ACCESS
	 * ==============================================
	 */

	/**
	 * The DataElement for a field key, or null when this model has no such field.
	 */
	public function field(string $key): ?DataElement
	{
		return $this->_data[self::MODEL_TYPE_FIELD][$key] ?? null;
	}

	public function hasField(string $key): bool
	{
		return isset($this->_data[self::MODEL_TYPE_FIELD][$key]);
	}

	/** @return array<string, DataElement> */
	public function getFields(): array
	{
		return $this->_data[self::MODEL_TYPE_FIELD];
	}

	public function __getStructure($StructureModelName)
	{
		return $this->_data[self::MODEL_TYPE_STRUCTURE][$StructureModelName] ?? null;
	}

	public function __getRecord($RecordModelName)
	{
		return $this->_data[self::MODEL_TYPE_RECORD][$RecordModelName] ?? null;
	}

	public function __getFieldFormattedValue($FieldName)
	{
		$field = $this->field($FieldName);
		return $field ? $field->getFormattedValue() : null;
	}

	public function __getFieldRawValue($FieldName)
	{
		$field = $this->field($FieldName);
		return $field ? $field->getRawValue() : null;
	}

	public function __getFieldRequiredValue($FieldName)
	{
		$field = $this->field($FieldName);
		return $field ? $field->getRequired() : null;
	}


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	/**
	 * The field and record level edits of this model, as numbered in the CWR specification.
	 * Records override this; the record type is bound by the validator.
	 *
	 * @return \Cwrphp\Validation\Edit[]
	 */
	public function edits(): array
	{
		return [];
	}

	/**
	 * Per-model validator facade (field + record level edits of this model only).
	 */
	public function getValidator(): ModelValidator
	{
		if ($this->Validator === null) {
			$this->Validator = new ModelValidator($this);
		}
		return $this->Validator;
	}


	/**
	 * ==============================================
	 * OUTPUT
	 * ==============================================
	 */

	public function getFormattedText()
	{
		return (new Textadapter())->setModel($this)->getFormattedText();
	}

	public function getFormattedTextColored()
	{
		return (new Textadapter())->setModel($this)->getFormattedTextColored();
	}

	public function getFormattedTextHtml()
	{
		return (new Textadapter())->setModel($this)->getFormattedTextHtml();
	}
}
