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
	public $data;

	public function replaceData(string $text, int $position, int $size)
	{						

		// position adjustment to account for Position offset between DataElement.Start and array pointer

		$this->data = substr_replace(
			$this->data,
			(string) $text,
			$position -1,
			$size,
		);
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

		//var_dump($Model_class);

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
			isset($Model->type) 
			&& $Model->type 
			&& in_array($Model->type, ['DetailRecord', 'TransactionHeader'])
		) {
			$Model_has_prefixes = true;
		}


		if($Model->Exportables)
		{
			foreach($Model->Exportables as $Exportable_key)
			{
				$Data_key = $Model->_data[$Exportable_key];
				$Data_key_class = get_class($Data_key);

				if(!isset($Model->_data[$Exportable_key])) {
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
				$current_RecordLine = new RecordLine;
				// TODO; collection from Record->TransactionSequenceNumber / RecordSequenceNumber
				//$current_RecordLine->position = 0; 


				// Total allocated whitespace length of the RecordLine
				$current_RecordLine->length = 0;

				// Reserve whitespace
				// TODO: detect unallocated space betwee Start/Size
				/*
				*/
				foreach($this->DataElements as $DataElement)
				{
					$current_RecordLine->length += (int) $DataElement->getSize();
				}

				$current_RecordLine->data = $Textformatter->whitespacefill($current_RecordLine->length);


				//var_dump($Model);
				$Record_type = null;
				if($Data_key instanceof \Cwr\Model\Record) {
					$Record_type = $Model->getRecordType();
				}
				//echo sizeof($this->DataElements) . ' DataElements found ' . $Record_type  . '(' . $Data_key_class . ')'. PHP_EOL;

				if(true) {
					if($Model_has_prefixes) {
						//echo "Hacking in Record Prefixes" . PHP_EOL;

						//$TransactionSequenceNumber;
						$current_RecordLine->replaceData(
							(new Formatter($Record_type))->standardFormat_A(3)->getValue(),
							1,
							3,
						);
						//$TransactionSequenceNumber;
						$current_RecordLine->replaceData(
							(new Formatter($TransactionSequenceNumber))->standardFormat_N(8)->getValue(),
							4,
							8,
						);

						//$RecordSequenceNumber;
						$current_RecordLine->replaceData(
							(new Formatter($RecordSequenceNumber))->standardFormat_N(8)->getValue(),
							12,
							8,
						);
					}

					// Parse DataElement Data, and insert it
					foreach($this->DataElements as $DataElement)
					{
						$FormattedValue = $DataElement->getFormattedValue();

						if($FormattedValue) {

							$DataPositionOffset = 0;

							// Record Prefixes
							if($Model_has_prefixes) {
								$DataPositionOffset += 20;
							}

							$DataPosition = (int) $DataElement->getStart() + $DataPositionOffset;


							/*
							echo '  Inserting ' 
								. $DataElement->getName() . ' ' 
								. '(' . $DataElement->getSize() . ') ' 
								. ' at position ' . ($DataPosition)
								. ' with value "' . $DataElement->getFormattedValue() . '" ' 

								. PHP_EOL;
							*/
							
							
							$current_RecordLine->replaceData(
								$DataElement->getFormattedValue(),
								($DataPosition),
								$DataElement->getSize(),
							);
						}
					}
				}


				$this->Lines[] = $current_RecordLine->data;
			}
		}
	}




	public function collectDataFomCollection(\Cwr\Collection $Collection)
	{
		// Hot potato!
		foreach($Collection as $k => $Model)
		{

			$Model_class = get_class($Model);
			
			var_dump($Model_class);
			$this->collectDataFomModel($Model);
		}
	}


	private function constructLine()
	{

	}



	private function getExportables($Model) {
		return $Model->Exportables;
	}


}