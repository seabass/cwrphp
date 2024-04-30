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

use \Cwrphp\Root;

use \Cwrphp\System\Textadapter;

use \Cwrphp\Data\DataElement as DataElement;


abstract class Model extends Root
//abstract class Model implements \JsonSerializable, \ArrayAccess
//abstract class Model implements ObjectInterface, \JsonSerializable, \ArrayAccess
{

	public $_data;
	protected $ModelType;
	protected $_associated_objects;

	protected $Exportables;

	const MODEL_TYPE_STRUCTURE = "STRUCTURE";
	const MODEL_TYPE_RECORD = "RECORD";
	const MODEL_TYPE_FIELD = "FIELD";

	public function __construct($ModelType)
	{
		parent::__construct();

		$this->ModelType = $ModelType;

		$this->Exportables = [
			'Field' => [],
			'Traversable' => [],
		];

		$this->_data = [
			'Structure'		=> [],
			'Records'		=> [],
			'Fields'		=> [],

			'FieldLevelValidationRules'		=> [],
		];
		$this->_associated_objects = [];
	}


	public function __isset($property)
	{
		return isset($this->_data[$property]);
	}

	public function getModelType()
	{
		return $this->ModelType;
	}

	/*
	public function __get($property)
	{
		$getter = sprintf('get%s', $property);

		if (method_exists($this, $getter)) {
			return $this->$getter();
		}

		trigger_error(sprintf("Undefined property %s::$%s.\n", __CLASS__, $property));
	}

	public function __set($property, $value)
	{
		$setter = sprintf('set%s', $property);

		if (method_exists($this, $setter)) {
			return $this->$setter($value);
		}

		trigger_error(sprintf("Undefined property %s::$%s.\n", __CLASS__, $property));
	}
	*/

	public function getFlatFieldArray()
	{
		$DataArray = [];
		foreach($this->_data['Fields'] as $key => $DataElement) {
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
		$this->_data[Model::MODEL_TYPE_STRUCTURE][$StructureModelName] = $data;
		$this->Exportables['Traversable'][] = [Model::MODEL_TYPE_STRUCTURE, $StructureModelName];
	}
	protected function _addRecord(string $RecordModelName, mixed $data)
	{
		$this->_data[Model::MODEL_TYPE_RECORD][$RecordModelName] = $data;
		$this->Exportables['Traversable'][] = [Model::MODEL_TYPE_RECORD, $RecordModelName];
	}
	protected function _addField(string $DataElement_key, array $data = [])
	{
		$data['key'] = $DataElement_key;
		$this->_data['Fields'][$DataElement_key] = new DataElement($data);
		$this->Exportables[Model::MODEL_TYPE_FIELD][] = $DataElement_key;
	}



	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */

	protected function addFieldLevelValidationRule(int $RuleNumber, array $data = [])
	{
		if(array_key_exists($RuleNumber, $this->_data['FieldLevelValidationRules'])) {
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


	public function validate()
	{

		$ValidationRules_list = $this->__getValidationRules();
		if($ValidationRules_list)
		{
			$FlatData = $this->__getFlatDataArray();

			$exceptions = [];

			foreach($ValidationRules_list as $rule_name => $ValidationRule) {
				try {
					$ValidationRule->validate($FlatData);
				} catch(NestedValidationException $exception) {
					$exceptions[$rule_name] = $exception->getMessages();
				}
			}

		}
		return $exceptions;
	}

	/**
	 * ==============================================
	 * VALUE ACCESSORS
	 * ==============================================
	 */ 


	//public function output(\Cwrphp\Output\OutputAdapter) {}

	// cli
	public function toColorString()
	{
		$Textadapter = new Textadapter;
		$Textadapter->setModel($this);
		return $Textadapter->toColorString();

	}

	// OutputConstructor, ValuePrinter?
	public function toString()
	{

		$Textadapter = new Textadapter;
		$Textadapter->setModel($this);
		return $Textadapter->toText();
	}

	public function __getFieldFormattedValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data['Fields']) ? $this->_data['Fields'][$FieldName]->getFormattedValue() : null;
	}
	public function __getFieldRawValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data['Fields']) ? $this->_data['Fields'][$FieldName]->getRawValue() : null;
	}
	public function __getFieldRequiredValue($FieldName)
	{
		return array_key_exists($FieldName, $this->_data['Fields']) ? $this->_data['Fields'][$FieldName]->getRequired() : null;
	}


}