<?php

declare(strict_types=1);

namespace Cwr\System;

use \Cwr\Trait\ConfigTrait;
use \Cwr\Formatter\NumberFormatter;
use \Cwr\Formatter\Formatter;


class RecordLine
{
	public $position; // Position in Transmission feed; todo

	public $length;
	private $_data;

	public function __construct()
	{
		$this->_data = "";
		$this->length = 0;
	}

	public function writeData(string $text, int $position, int $size)
	{						
		$this->_data = substr_replace(
			$this->_data,
			(string) $text,
			$position -1, // position adjustment to account for Position offset between DataElement.Start and array pointer
			$size,
		);
	}
	public function getData()
	{
		return $this->_data;
	}

	public function initFromDataElements(array $DataElements = [])
	{

		// Reserve whitespace
		// TODO: detect unallocated space betwee Start/Size
		/*
		*/
		if($DataElements) {
			foreach($DataElements as $DataElement)
			{
				$this->length += (int) $DataElement->getSize();
			}
		}

		$Textformatter = new NumberFormatter;
		$this->_data = $Textformatter->whitespacefill($this->length);

		return $this->length;

	}
}

class Textadapter extends \Cwr\Root
{
	use ConfigTrait;

	protected static $_config_defaults = [];

	private $Lines = [];
	private $DataElements = [];

	public function __construct()
	{
		parent::__construct();

		$this->config = static::$_config_defaults;
	}

	function getLines()
	{
		return $this->Lines;
	}


	public function collectDataFomTransmission( $Model)
	{
		$this->collectDataFomModel($Model);

		/*
		TODO: split into collection and parsing of collected and ordered Records
		*/
	}


	/**
	 * Collect _data from a Model
	 * It should have Exportables. We loop through those. 
	 * For any new instances of a Model or Collection, we cycle through
	 * 
	 * TODO: cyclical redundancy check
	 */
	public function collectDataFomModel( $Model)
	{

		$Model_class = get_class($Model);

		/*
		if($Data_key instanceof \Cwr\Model\Record) {
			$Record_type = $Model->getRecordType();
		}
		*/

		if(!$Model->_data) {
			throw new Exception("Data missing for data collection in model " . $Model_class);
		}

		$Model_has_prefixes = false;
		if(
			isset($Model->_data['Prefix']) 
			&& $Model->_data['Prefix']
		) {
			$Model_has_prefixes = true;
		}


		if($Model->Exportables)
		{
			foreach($Model->Exportables as $Exportable_key)
			{
				$Data_key = $Model->_data['Content'][$Exportable_key];
				$Data_key_class = get_class($Data_key);

				if(!isset($Model->_data['Content'][$Exportable_key])) {
					throw new Exception('Bad configuration: Model ' . $Model_class . ' is missing _data for key ' . $Exportable_key);
				}


				// If it's a Collection, we parse through each item.
				if($Data_key instanceof \Cwr\Collection) {
					$this->collectDataFomCollection($Data_key);
				}

				// If it's another Model, we loop back here for the Model
				if($Data_key instanceof \Cwr\Model) {
					$this->collectDataFomModel($Data_key);
				}

				// Finally, if it's a DataElement, we rescue it from the foreach loop and parse
				if($Data_key instanceof \Cwr\Data\DataElement) {
					$this->DataElements[] = $Data_key;

				}
			}



			// If there are this->DataElements on the list, loop through and parse data and values
			if($this->DataElements)
			{
				$Textformatter = new NumberFormatter;


				// If the Model has prefixes (it's a record/transaction header), we splice in extra data
				$TransactionSequenceNumber = null;
				$RecordSequenceNumber = null;

				if($Model_has_prefixes)
				{
					$TransactionSequenceNumber = $Model->getTransactionSequenceNumber();
					$RecordSequenceNumber = $Model->getRecordSequenceNumber();
				}


				// RecordLine is a temp object
				$current_RecordLine = new RecordLine();

				$current_RecordLine->initFromDataElements($Record->DataElements);

				$Record_type = null;
				if($Data_key instanceof \Cwr\Model\Record) {
					$Record_type = $Model->getRecordType();
				}
				//echo sizeof($this->DataElements) . ' DataElements found ' . $Record_type  . '(' . $Data_key_class . ')'. PHP_EOL;

				if(true) {
					if($Model_has_prefixes && $Model->_data['Prefix']) {

						foreach($Model->_data['Prefix'] as $DataElement)
						{

							$current_RecordLine->writeData(
								$DataElement->getFormattedValue(),
								$DataElement->getStart(),
								$DataElement->getSize(),
							);
						}
					}

					// Parse DataElement Data, and insert it
					foreach($this->DataElements as $DataElement)
					{
						$FormattedValue = $DataElement->getFormattedValue();

						if($FormattedValue)
						{

							/*
							echo '  Inserting ' 
								. $DataElement->getName() . ' ' 
								. '(' . $DataElement->getSize() . ') ' 
								. ' at position ' . ($DataPosition)
								. ' with value "' . $DataElement->getFormattedValue() . '" ' 

								. PHP_EOL;
							*/
							
							
							$current_RecordLine->writeData(
								$DataElement->getFormattedValue(),
								$DataElement->getStart(),
								$DataElement->getSize(),
							);
						}
					}
				}


				$this->Lines[] = $current_RecordLine->getData();
			}
		}
	}


	/**
	 * Collect _data from a Model
	 * It should have Exportables. We loop through those. 
	 * For any new instances of a Model or Collection, we cycle through
	 * 
	 * TODO: cyclical redundancy check
	 */
	//public function collectDataFomRecord(\Cwr\Model\Record $Record)
	public function collectDataFomRecord($Record)
	{

		$Record_class = get_class($Record);

		/*
		// Double check that Class and RecordType match
		$Record_type = null;
		if(method_exists($Record, 'getRecordType')) {
		//if($Record instanceof \Cwr\Model\Record) { // not functional, type may include record type, " Cwr\Model\Record\NWR"
			$Record_type = $Record->getRecordType();
		}
		var_dump($Record_type);
		*/

		

		if(!$Record->_data) {
			throw new Exception("Data missing for data collection in model " . $Record_class);
		}


		$Textformatter = new NumberFormatter;


		// RecordLine is a temp object
		$current_RecordLine = new RecordLine();
		if($Record->_data['Content']) {
			$current_RecordLine->initFromDataElements($Record->_data['Content']);
		}


		foreach($Record->_data['Prefix'] as $DataElement)
		{

			$current_RecordLine->writeData(
				$DataElement->getFormattedValue(),
				$DataElement->getStart(),
				$DataElement->getSize(),
			);
		}

		foreach($Record->_data['Content'] as $Key => $DataElement)
		{
			$FormattedValue = $DataElement->getFormattedValue();

			if($FormattedValue)
			{

				/*
				echo '  Inserting ' 
					. $DataElement->getName() . ' ' 
					. '(' . $DataElement->getSize() . ') ' 
					. ' at position ' . ($DataPosition)
					. ' with value "' . $DataElement->getFormattedValue() . '" ' 

					. PHP_EOL;
				*/
				
				if($Key != 'RecordPrefix') {
					$current_RecordLine->writeData(
						$DataElement->getFormattedValue(),
						$DataElement->getStart(),
						$DataElement->getSize(),
					);
				}
			}
		}


		return $current_RecordLine->getData();
	}




	public function collectDataFomCollection(\Cwr\Collection $Collection)
	{
		foreach($Collection as $k => $Model)
		{

			$Model_class = get_class($Model);
			//var_dump($Model_class);

			$this->collectDataFomModel($Model);
		}
	}




	private function getExportables($Model) {
		return $Model->Exportables;
	}


}