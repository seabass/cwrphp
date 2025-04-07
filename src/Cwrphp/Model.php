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
use Cwrphp\Validation\FieldLevelValidationRule;
use Cwrphp\Data\DataElement as DataElement;

abstract class Model extends Root
	//abstract class Model implements \JsonSerializable, \ArrayAccess
	//abstract class Model implements ObjectInterface, \JsonSerializable, \ArrayAccess
{
	public $_data;
	protected $ModelType;
	//protected $_associated_objects;

	protected $Exportables;

	public const MODEL_TYPE_STRUCTURE = "STRUCTURE";
	public const MODEL_TYPE_RECORD = "RECORD";
	public const MODEL_TYPE_FIELD = "FIELD";

	public function __construct($ModelType)
	{
		parent::__construct();

		$this->ModelType = $ModelType;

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
		if(!$RecordLineText)
		{
			return false;
		}

		try
		{
			foreach ($this->_data[self::MODEL_TYPE_FIELD] as $key => $DataElement)
			{
				$Value = substr(
					$RecordLineText,
					$DataElement->getStart()-1, // DataElement starts counting at 1, not 0
					$DataElement->getSize()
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
		} catch (Exception $e) {
			return false;
		}

	}



	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	protected function addFieldLevelValidationRule(int $RuleNumber, array $data = [])
	{
		if (array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])) {
			die('duplicate rule ' . $RuleNumber);
		}

		$data['RuleNumber'] = $RuleNumber;

		$this->_data['FieldLevelValidationRules'][$RuleNumber] = new FieldLevelValidationRule($this, $data);
		return $this->_data['FieldLevelValidationRules'][$RuleNumber];
	}

	protected function getFieldLevelValidationRule(int $RuleNumber)
	{
		return array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])
			? $this->_data['FieldLevelValidationRules'][$RuleNumber]
			: null;
	}
	protected function getFieldLevelValidationRules()
	{
		return  $this->_data['FieldLevelValidationRules'];
	}


	public function getValidationResults()
	{
		$ValidationResult_list = [];

		$ValidationRules_list = $this->getFieldLevelValidationRules();
		if ($ValidationRules_list) {
			foreach ($ValidationRules_list as $ValidationRule) {
				$ValidationResult_list[] = $ValidationRule->get_validation_result();
				/*
				try {
				} catch(NestedValidationException $exception) {
					$exceptions[$rule_name] = $exception->getMessages();
				}
				*/
			}

		}
		return $ValidationResult_list;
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
