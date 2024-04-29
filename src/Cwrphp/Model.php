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


abstract class Model extends Root
//abstract class Model implements \JsonSerializable, \ArrayAccess
//abstract class Model implements ObjectInterface, \JsonSerializable, \ArrayAccess
{

	public $_data;
	public $ModelType;
	protected $_associated_objects;

	protected $Exportables;

	const MODEL_TYPE_STRUCTURE = "STRUCTURE";
	const MODEL_TYPE_COLLECTION = "COLLECTION";
	const MODEL_TYPE_RECORD = "RECORD";
	const MODEL_TYPE_FIELD = "FIELD";

	public function __construct()
	{
		parent::__construct();

		$this->_data = [];
		$this->_associated_objects = [];
	}


	public function __isset($property)
	{
		return isset($this->_data[$property]);
	}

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


	public function addAssociatedObject($property, self $object)
	{
		$this->_associated_objects[$property] = $object;
	}

	public function getFlatDataArray()
	{
		$DataArray = [];
		foreach($this->_data as $key => $DataElement) {
			$DataArray[$key] = $DataElement->getFormattedValue();
		}
		return $DataArray;

	}

	public function getExportables()
	{
		return $this->Exportables;
	}

	//getValidationRules()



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

}