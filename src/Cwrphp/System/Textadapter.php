<?php

declare(strict_types=1);

namespace Cwrphp\System;

use \Cwrphp\Trait\ConfigTrait;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\Formatter;
use \Cwrphp\Data\FormatData;

use Codedungeon\PHPCliColors\Color;
use Cwrphp\Output\DataElementColorFormatter;

class RecordLine
{
	private $length;
	private $_data;

	private $PrefixCallbackFn;
	private $SuffixCallbackFn;

	public function __construct()
	{
		$this->_data = [];
		$this->length = 0;
	}

	public function setDataElement(\Cwrphp\Data\DataElement $DataElement)
	{
		/*
		$this->_data = substr_replace(
			$this->_data,
			(string) $text,
			$position -1, // position adjustment to account for Position offset between DataElement.Start and array pointer
			$size,
		);
		*/

		$text_position = ($DataElement->getStart())-1;
		$this->_data[$text_position] = $DataElement;
	}

	public function getDataArray()
	{
		return $this->_data;
	}


	public function setPrefixCallbackFn(string $PrefixCallbackFn = null)
	{
		if(method_exists($this, $PrefixCallbackFn))
		{
			$this->PrefixCallbackFn = $PrefixCallbackFn;
		} else {
			die("Bad PrefixCallbackFn called on RecordLine, method [{$PrefixCallbackFn}]");
		}
	}

	public function setSuffixCallbackFn(string $SuffixCallbackFn = null)
	{
		if(method_exists($this, $SuffixCallbackFn))
		{
			$this->SuffixCallbackFn = $SuffixCallbackFn;
		} else {
			die("Bad SuffixCallbackFn called on RecordLine, method [{$SuffixCallbackFn}]");
		}
	}

	public function getPrefixText(\Cwrphp\Data\DataElement $DataElement)
	{
		if(!$this->PrefixCallbackFn) return null;
		return call_user_func([$this, $this->PrefixCallbackFn], $DataElement);
	}
	public function getSuffixText(\Cwrphp\Data\DataElement $DataElement)
	{
		if(!$this->SuffixCallbackFn) return null;
		return call_user_func([$this, $this->SuffixCallbackFn], $DataElement);
	}

	public function getDataText()
	{

		// Reserve whitespace
		// TODO: detect unallocated space betwee Start/Size
		/*
		*/
		$Textformatter = new TextFormatter;
		$Text = "";
		//$Text = $Textformatter->whitespacefill($this->length);

		$text_position_offset = 0;


		foreach($this->_data as $text_position => $DataElement)
		{
			$Value = $DataElement->getFormattedValue();

			// Use prefix/suffix functions to call on each data element
			// Used for CLI output colors
			$prefixText = $this->getPrefixText($DataElement);
			$suffixText = $this->getSuffixText($DataElement);

			$prefixText_length = $prefixText ? strlen($prefixText) : 0;
			$suffixText_length = $suffixText ? strlen($suffixText) : 0;


			// text position plus offset. We use the text_position array key instead of DataElement->Start to account for offset
			$pointer_position = ($text_position + $text_position_offset);
			$new_length = 0
				+ $pointer_position
				+ $prefixText_length
				+ $DataElement->getSize()
				+ $suffixText_length
				;

			// substr_replace fails if start position is larger than string. Backfill whitespace to prevent
			if($new_length > strlen($Text)) {
				$delta = $new_length - strlen($Text);
				$Text .= $Textformatter->whitespacefill($delta);
			}


			// Replace Text
			$Text = substr_replace(
				// Source string to replace
				$Text,

				// Replacement string: prefix, formatted value, suffix
				(
					$prefixText 
					. $Value
					. $suffixText
				),

				// text position plus offset
				$pointer_position,

				// Size/length
				$DataElement->getSize(),
			);


			// Add the length of the prefix and suffix to the offset
			// Comes after Text configuration to avoid moving the offset pointer too far
			//$ANSI_escape_count = preg_match('#\\x1b[[][^A-Za-z]*[A-Za-z]#', $Text);
			$text_position_offset += $prefixText_length + $suffixText_length;

			
		}

		return $Text;
	}

	public function initFromDataElements(array $DataElements = [])
	{

		if($DataElements) {
			foreach($DataElements as $DataElement)
			{
				$this->length += (int) $DataElement->getSize();
			}
		}


		return $this->length;
	}



	private function getColorStart(\Cwrphp\Data\DataElement $DataElement = null)
	{
		$DataElementColorFormatter = new \Cwrphp\Output\DataElementColorFormatter;
		return $DataElementColorFormatter->formatDataElement($DataElement);

	}
	private function getColorEnd($DataElement)
	{
		return Color::RESET . Color::NORMAL;
	}
}

class Textadapter extends \Cwrphp\Root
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
		if($Data_key instanceof \Cwrphp\Model\Record) {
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
				if($Data_key instanceof \Cwrphp\Model\GenericDataStructure\Collection) {
					$this->collectDataFomCollection($Data_key);
				}

				// If it's another Model, we loop back here for the Model
				if($Data_key instanceof \Cwrphp\Model) {
					$this->collectDataFomModel($Data_key);
				}

				// Finally, if it's a DataElement, we rescue it from the foreach loop and parse
				if($Data_key instanceof \Cwrphp\Data\DataElement) {
					$this->DataElements[] = $Data_key;

				}
			}



			// If there are this->DataElements on the list, loop through and parse data and values
			if($this->DataElements)
			{
				$Textformatter = new TextFormatter;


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
				if($Data_key instanceof \Cwrphp\Model\Record) {
					$Record_type = $Model->getRecordType();
				}
				//echo sizeof($this->DataElements) . ' DataElements found ' . $Record_type  . '(' . $Data_key_class . ')'. PHP_EOL;

				if(true) {
					if($Model_has_prefixes && $Model->_data['Prefix']) {

						foreach($Model->_data['Prefix'] as $DataElement)
						{

							$current_RecordLine->setDataElement($DataElement);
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
							
							
							$current_RecordLine->setDataElement($DataElement);
						}
					}
				}


				$this->Lines[] = $current_RecordLine->getDataText();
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
	//public function collectDataFomRecord(\Cwrphp\Model\Record $Record)
	public function collectDataFomRecord($Record)
	{

		$Record_class = get_class($Record);

		/*
		// Double check that Class and RecordType match
		$Record_type = null;
		if(method_exists($Record, 'getRecordType')) {
		//if($Record instanceof \Cwrphp\Model\Record) { // not functional, type may include record type, " Cwrphp\Model\Record\NWR"
			$Record_type = $Record->getRecordType();
		}
		var_dump($Record_type);
		*/

		

		if(!$Record->_data) {
			throw new Exception("Data missing for data collection in model " . $Record_class);
		}


		$Textformatter = new TextFormatter;


		// RecordLine is a temp object
		$current_RecordLine = new RecordLine();
		if($Record->_data['Content']) {
			$current_RecordLine->initFromDataElements($Record->_data['Content']);
		}

		if(isset($Record->_data['Prefix']) && $Record->_data['Prefix'])
		{
			foreach($Record->_data['Prefix'] as $DataElement)
			{

				$current_RecordLine->setDataElement($DataElement);
			}
		}

		if(isset($Record->_data['Content']) && $Record->_data['Content'])
		{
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
						$current_RecordLine->setDataElement($DataElement);
					}
				}
			}
		}


		
		$this->Lines[] = $current_RecordLine;
	}



	public function toText()
	{
		$Text = "";
		foreach($this->Lines as $RecordLine)
		{
			$Text .= ""
				. $RecordLine->getDataText() 
				. PHP_EOL
				;
		}
		return $Text;
	}

	public function toColorString()
	{


		$Text = "";
		foreach($this->Lines as $RecordLine)
		{
			$RecordLine->setPrefixCallbackFn('getColorStart');
			$RecordLine->setSuffixCallbackFn('getColorEnd');

			$Text .= ""
				. $RecordLine->getDataText() 
				. PHP_EOL
				;
		}

		return $Text;
	}


	public function collectDataFomCollection(\Cwrphp\Model\GenericDataStructure\Collection $Collection)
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