<?php

declare(strict_types=1);

namespace Cwrphp\System;

use Cwrphp\Model;
use Cwrphp\Trait\ConfigTrait;
use Cwrphp\Formatter\TextFormatter;
use Cwrphp\Formatter\Formatter;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Codedungeon\PHPCliColors\Color;
use Cwrphp\Output\DataElementColorFormatter;

class RecordLine
{
	private $_data;

	private $PrefixCallbackFn;
	private $SuffixCallbackFn;

	public function __construct()
	{
		$this->_data = [];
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

		$text_position = ($DataElement->getStart()) - 1;
		$this->_data[$text_position] = $DataElement;
	}

	public function getDataArray()
	{
		return $this->_data;
	}


	public function setPrefixCallbackFn(?string $PrefixCallbackFn = null)
	{
		if (method_exists($this, $PrefixCallbackFn)) {
			$this->PrefixCallbackFn = $PrefixCallbackFn;
		} else {
			die("Bad PrefixCallbackFn called on RecordLine, method [{$PrefixCallbackFn}]");
		}
	}

	public function setSuffixCallbackFn(?string $SuffixCallbackFn = null)
	{
		if (method_exists($this, $SuffixCallbackFn)) {
			$this->SuffixCallbackFn = $SuffixCallbackFn;
		} else {
			die("Bad SuffixCallbackFn called on RecordLine, method [{$SuffixCallbackFn}]");
		}
	}

	public function getPrefixText(\Cwrphp\Data\DataElement $DataElement)
	{
		if (!$this->PrefixCallbackFn) {
			return null;
		}
		return call_user_func([$this, $this->PrefixCallbackFn], $DataElement);
	}
	public function getSuffixText(\Cwrphp\Data\DataElement $DataElement)
	{
		if (!$this->SuffixCallbackFn) {
			return null;
		}
		return call_user_func([$this, $this->SuffixCallbackFn], $DataElement);
	}

	public function getDataText()
	{

		// Reserve whitespace
		// TODO: detect unallocated space betwee Start/Size
		/*
		*/
		$Text = "";
		//$Text = Textformatter::whitespacefill($this->length);

		$text_position_offset = 0;


		foreach ($this->_data as $text_position => $DataElement) {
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
			if ($new_length > strlen($Text)) {
				$delta = $new_length - strlen($Text);
				$Text .= Textformatter::whitespacefill($delta);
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


	private function getColorStart(?\Cwrphp\Data\DataElement $DataElement = null)
	{
		$DataElementColorFormatter = new \Cwrphp\Output\DataElementColorFormatter();
		return $DataElementColorFormatter->formatDataElement($DataElement);

	}
	private function getColorEnd()
	{
		return Color::RESET . Color::NORMAL;
	}


	private function getHtmlStart(?\Cwrphp\Data\DataElement $DataElement = null)
	{
		$DataElementColorFormatter = new \Cwrphp\Output\DataElementHtmlFormatter();
		return $DataElementColorFormatter->formatDataElement($DataElement);

	}
	private function getHtmlEnd()
	{
		return '</span>';
	}
}

class Textadapter extends \Cwrphp\Root
{
	use ConfigTrait;

	//protected static $_config_defaults = [];

	private $Lines = [];
	private $DataElements = [];

	public function __construct()
	{
		parent::__construct();

	}

	public function getLines()
	{
		return $this->Lines;
	}


	/**
	 * Collect _data from a Model and populates the Textadapter's Lines
	 * Each Model should have Exportables. We loop through those.
	 *
	 * TODO: cyclical redundancy check
	 */
	public function setModel($Model)
	{
		if ($Model) {
			$this->processModelExportables($Model);
		}
	}

	// Loop through a model's Exportablesand collect data
	// @param Model is explicitely provided
	// @param $depth helps with debugging; otherwise unused
	private function processModelExportables($Model, $depth = 0)
	{
		if (!$Model) {
			return false;
		}


		if (!method_exists($Model, 'getExportables')) {
			var_dump($Model);
			die('Model does not have getExportables fn');
		}

		$Exportables = $Model->getExportables();


		if ($depth === 0) {
			$this->debug_printer('Transmission' . PHP_EOL);
			$depth++;
		}


		if ($Exportables) {
			/**
			 * Loop through Exportables
			 * If the Model is a Record type, process field data first (order does not matter)
			 * THEN process Structure/Records data


				];
			 */


			// Collect data from the CURRENT record
			if (Model::MODEL_TYPE_RECORD == $Model->getModelType()) {
				// Only models have Fields
				$this->buildLinesFromRecordFields($Model, $depth);
				return;
			}

			// Then loop through Traversable Structure/Records
			// These are automatically created in the base Model
			foreach ($Exportables['Traversable'] as $Exportable_item) {
				// ModelType must be [Model::MODEL_TYPE_STRUCTURE, Model::MODEL_TYPE_RECORD]
				$ModelType = $Exportable_item[0];
				if (!in_array($ModelType, [Model::MODEL_TYPE_STRUCTURE, Model::MODEL_TYPE_RECORD])) {
					die('bad ModelType');
				}

				// ModelName is the second element
				$ModelName = $Exportable_item[1];

				$Data_key = $Model->_data[$ModelType][$ModelName];



				$this->debug_printer(
					str_repeat('  ', $depth)
					. $ModelType
					. ' | '
					. $ModelName
					. ' | '
					. $Model->getGuid()
					. PHP_EOL,
				);


				// Empty array
				if (is_null($Data_key)) {
					$this->debug_printer(
						str_repeat('  ', $depth + 1)
							. '(' . $ModelName . ' is empty, skipping)'
							. PHP_EOL,
					);
					return;
				}

				// If it's a Collection, we parse through each item.
				$Collection_class = 'Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\GenericDataStructure\\Collection';
				if ($Data_key instanceof $Collection_class) {
					$depth++;

					foreach ($Data_key as $subModel) {
						if (!$subModel) {
							//continue;
						}


						$this->debug_printer(
							str_repeat('  ', $depth)
							. 'submodel:'
							. $subModel->getModelType()
							. PHP_EOL,
						);

						$this->processModelExportables($subModel, $depth + 1);
					}
				} else {
					$this->processModelExportables($Data_key, $depth + 1);

				}

			}
		} else {
			// Nothing to export? Catch?
			$this->debug_printer(
				str_repeat('  ', $depth)
					. 'err: no exportables'
					. PHP_EOL,
			);
		}

	}

	/**
	 * Collect _data from a Model
	 * It should have Exportables. We loop through those.
	 * For any new instances of a Model or Collection, we cycle through
	 *
	 * TODO: cyclical redundancy check
	 */
	//public function buildLinesFromRecordFields(\Cwrphp\Model\Record $Record)
	public function buildLinesFromRecordFields($Record, $depth = 0)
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

		if (!$Record->_data) {
			throw new Exception("Data missing for data collection in model " . $Record_class);
		}

		// RecordLine is a temp object
		$current_RecordLine = new RecordLine();

		if (isset($Record->_data[Model::MODEL_TYPE_FIELD]) && $Record->_data[Model::MODEL_TYPE_FIELD]) {
			foreach ($Record->_data[Model::MODEL_TYPE_FIELD] as $Key => $DataElement) {
				$FormattedValue = $DataElement->getFormattedValue();

				if ($FormattedValue) {

					$this->debug_printer(
						str_repeat('  ', $depth)
						. 'FIELD '
						. $DataElement->getName()
						. PHP_EOL,
					);

					/*
					echo '  Inserting '
						. $DataElement->getName() . ' '
						. '(' . $DataElement->getSize() . ') '
						. ' at position ' . ($DataElement->getStart())
						. ' with value "' . $DataElement->getFormattedValue() . '" '

						. PHP_EOL;
					*/

					if ($Key != 'RecordPrefix') {
						$current_RecordLine->setDataElement($DataElement);
					}
				}
			}
		}


		//var_dump($Record->getFlatFieldArray());

		$this->Lines[] = $current_RecordLine;
	}



	public function getFormattedText()
	{
		$Text = "";
		foreach ($this->getLines() as $RecordLine) {
			$Text .= ""
				. $RecordLine->getDataText()
				. PHP_EOL
			;
		}
		return $Text;
	}

	public function getFormattedTextColored()
	{


		$Text = "";
		foreach ($this->getLines() as $RecordLine) {
			$RecordLine->setPrefixCallbackFn('getColorStart');
			$RecordLine->setSuffixCallbackFn('getColorEnd');

			$Text .= ""
				. $RecordLine->getDataText()
				. PHP_EOL
			;
		}

		return $Text;
	}

	public function getFormattedTextHtml()
	{
		$Text = "";
		foreach ($this->getLines() as $RecordLine) {
			$RecordLine->setPrefixCallbackFn('getHtmlStart');
			$RecordLine->setSuffixCallbackFn('getHtmlEnd');

			$Text .= '<div class="cwr cwr-record">'
				. $RecordLine->getDataText()
				. '</div>'
			;
		}

		return $Text;
	}


}
