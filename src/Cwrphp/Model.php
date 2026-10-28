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
use Cwrphp\Validation\FieldLevelValidationRule;
use Cwrphp\System\Guid;
use Cwrphp\Data\DataElement as DataElement;

abstract class Model extends Root
	//abstract class Model implements \JsonSerializable, \ArrayAccess
	//abstract class Model implements ObjectInterface, \JsonSerializable, \ArrayAccess
{
	public $_data;
	private $guid;
	protected $ModelType;
	//protected $_associated_objects;

	protected $Exportables;
	protected $Validator;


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
			self::MODEL_TYPE_STRUCTURE		=> [],
			self::MODEL_TYPE_RECORD			=> [],
			self::MODEL_TYPE_FIELD			=> [],

			'FieldLevelValidationRules'		=> [],
		];
		//$this->_associated_objects = [];


		$this->Validator = new \Cwrphp\Validation\ModelValidator($this);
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
		/*
		$insertable = [self::MODEL_TYPE_STRUCTURE, $StructureModelName];
		if($position) {
			$this->Exportables['Traversable'][] = $insertable;
		} else {
			$this->Exportables['Traversable'] = array_splice( $this->Exportables['Traversable'], $position, 0, $insertable );
		}
		*/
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


	public function parseData(string $RecordLineText)
	{
		if (!$RecordLineText) {
			return false;
		}

		try {
			foreach ($this->_data[self::MODEL_TYPE_FIELD] as $DataElement) {
				$Value = substr(
					$RecordLineText,
					$DataElement->getStart() - 1, // DataElement starts counting at 1, not 0
					$DataElement->getSize(),
				);
				$DataElement->setValue($Value);
				$DataElement->disableDynamicValue(); // disable dynamic overrides

				//print_r($key);
				//print_r($DataElement);
				/*
				echo 'Parsing field ' . $key . ':' . PHP_EOL;
				echo '  Start:' . $DataElement->getStart() . PHP_EOL;
				echo '  Size:' . $DataElement->getSize() . PHP_EOL;
				echo '  Value:' . $Value . PHP_EOL;
				echo PHP_EOL;
				*/
			}
			return true;
		} catch (\Throwable $e) {
			throw new \Cwrphp\Exception\ParseException('Cannot parse line into ' . static::class . ': ' . $e->getMessage(), 0, $e);
		}

	}



	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */


	protected function addFieldLevelValidationRule(mixed $RuleNumber, array $data = [])
	{
		$RuleNumber = (string) $RuleNumber;
		if ($RuleNumber && array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])) {
			return false;
			//die('duplicate rule ' . $RuleNumber);
		}

		$data['RuleNumber'] = $RuleNumber;

		$this->_data['FieldLevelValidationRules'][$RuleNumber] = new FieldLevelValidationRule($this, $data);
		return $this->_data['FieldLevelValidationRules'][$RuleNumber];
	}

	public function getFieldLevelValidationRule(string $RuleNumber)
	{
		return array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])
			? $this->_data['FieldLevelValidationRules'][$RuleNumber]
			: null;
	}

	public function getFieldLevelValidationRules()
	{
		return $this->_data['FieldLevelValidationRules'];
	}


	public function getValidator()
	{
		return $this->Validator;
	}



	/**
	 * ==============================================
	 * VALUE ACCESSORS
	 * ==============================================
	 */


	//public function output(\Cwrphp\Output\OutputAdapter) {}

	// cli
	public function getFormattedText()
	{
		$Textadapter = new Textadapter();
		$Textadapter->setModel($this);
		return $Textadapter->getFormattedText();

	}

	// OutputConstructor, ValuePrinter?
	public function getFormattedTextColored()
	{

		$Textadapter = new Textadapter();
		$Textadapter->setModel($this);
		return $Textadapter->getFormattedTextColored();
	}

	// OutputConstructor, ValuePrinter?
	public function getFormattedTextHtml()
	{

		$Textadapter = new Textadapter();
		$Textadapter->setModel($this);
		return $Textadapter->getFormattedTextHtml();
	}

	public function __getStructure($StructureModelName)
	{
		return array_key_exists($StructureModelName, $this->_data[self::MODEL_TYPE_STRUCTURE]) ? $this->_data[self::MODEL_TYPE_STRUCTURE][$StructureModelName] : null;
	}
	public function __getRecord($RecordModelName)
	{
		return array_key_exists($RecordModelName, $this->_data[self::MODEL_TYPE_RECORD]) ? $this->_data[self::MODEL_TYPE_RECORD][$RecordModelName] : null;
	}

	public function __getFieldFormattedValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data[self::MODEL_TYPE_FIELD]) ? $this->_data[self::MODEL_TYPE_FIELD][$FieldName]->getFormattedValue() : null;
	}
	public function __getFieldRawValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data[self::MODEL_TYPE_FIELD]) ? $this->_data[self::MODEL_TYPE_FIELD][$FieldName]->getRawValue() : null;
	}
	public function __getFieldRequiredValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data[self::MODEL_TYPE_FIELD]) ? $this->_data[self::MODEL_TYPE_FIELD][$FieldName]->getRequired() : null;
	}


}
