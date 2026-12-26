<?php

declare(strict_types=1);

namespace Cwrphp\System;

use Cwrphp\Model;
use Cwrphp\Formatter\TextFormatter;
use Codedungeon\PHPCliColors\Color;
use Cwrphp\Output\DataElementColorFormatter;
use Cwrphp\Output\DataElementHtmlFormatter;
use Cwrphp\Exception\InvalidArgumentException;
use Cwrphp\Exception\StructureException;

/**
 * One physical line of a CWR file, assembled from DataElements placed at their Start positions.
 */
class RecordLine
{
	/**
	 * @var array<int, \Cwrphp\Data\DataElement> keyed by 0-based text position
	 */
	private array $_data = [];

	private ?string $PrefixCallbackFn = null;
	private ?string $SuffixCallbackFn = null;

	/**
	 * Revision of the file this line belongs to (null = unknown), for revision-dependent formatting.
	 */
	private ?int $Revision = null;

	public function setRevision(?int $Revision)
	{
		$this->Revision = $Revision;
	}

	public function setDataElement(\Cwrphp\Data\DataElement $DataElement)
	{
		$this->_data[$DataElement->getStart() - 1] = $DataElement;
	}

	public function getDataArray()
	{
		return $this->_data;
	}

	public function setPrefixCallbackFn(?string $PrefixCallbackFn = null)
	{
		if ($PrefixCallbackFn !== null && !method_exists($this, $PrefixCallbackFn)) {
			throw new InvalidArgumentException("Bad PrefixCallbackFn on RecordLine: [{$PrefixCallbackFn}]");
		}
		$this->PrefixCallbackFn = $PrefixCallbackFn;
	}

	public function setSuffixCallbackFn(?string $SuffixCallbackFn = null)
	{
		if ($SuffixCallbackFn !== null && !method_exists($this, $SuffixCallbackFn)) {
			throw new InvalidArgumentException("Bad SuffixCallbackFn on RecordLine: [{$SuffixCallbackFn}]");
		}
		$this->SuffixCallbackFn = $SuffixCallbackFn;
	}

	public function getPrefixText(\Cwrphp\Data\DataElement $DataElement)
	{
		return $this->PrefixCallbackFn ? (string) call_user_func([$this, $this->PrefixCallbackFn], $DataElement) : '';
	}
	public function getSuffixText(\Cwrphp\Data\DataElement $DataElement)
	{
		return $this->SuffixCallbackFn ? (string) call_user_func([$this, $this->SuffixCallbackFn], $DataElement) : '';
	}

	/**
	 * The line text. Every field is written at its Start position with exactly Size
	 * characters, so the result has the fixed record length defined by the spec.
	 * Prefix/suffix decorations (colours, HTML) are inserted around each field.
	 */
	public function getDataText()
	{
		$Text = "";
		$positions = array_keys($this->_data);
		sort($positions);

		$cursor = 0; // next unwritten 0-based position in the undecorated record
		foreach ($positions as $position) {
			$DataElement = $this->_data[$position];

			// Fill any gap between fields with blanks
			if ($position > $cursor) {
				$Text .= TextFormatter::whitespacefill($position - $cursor);
			}

			$Text .= $this->getPrefixText($DataElement)
				. $DataElement->getFormattedValue($this->Revision)
				. $this->getSuffixText($DataElement);

			$cursor = $position + $DataElement->getSize();
		}

		return $Text;
	}

	private function getColorStart(?\Cwrphp\Data\DataElement $DataElement = null)
	{
		return (new DataElementColorFormatter())->formatDataElement($DataElement);
	}
	private function getColorEnd()
	{
		return Color::RESET . Color::NORMAL;
	}

	private function getHtmlStart(?\Cwrphp\Data\DataElement $DataElement = null)
	{
		return (new DataElementHtmlFormatter())->formatDataElement($DataElement);
	}
	private function getHtmlEnd()
	{
		return '</span>';
	}
}

/**
 * Walks a Model tree (Transmission, Group, TransactionGroup, Record) and renders
 * each Record as one fixed-width line.
 */
class Textadapter extends \Cwrphp\Root
{
	/**
	 * Record terminator of CWR and CRD files.
	 */
	public const LINE_ENDING = "\r\n";

	/**
	 * @var RecordLine[]
	 */
	private array $Lines = [];

	/**
	 * Fixed record length. When set, every line is padded with blanks to this length
	 * (CRD files are fixed-length; CWR lines end after the last field).
	 */
	private ?int $RecordLength = null;

	/**
	 * Revision of the file being written (CWR 2.2 HDR Revision), null when unknown. Fields that a
	 * later revision appended are left out of older or unknown revisions; see
	 * DataElement::existsInRevision().
	 */
	private ?int $Revision = null;
	private bool $RevisionSet = false;

	public function __construct()
	{
		parent::__construct();
	}

	public function getLines()
	{
		return $this->Lines;
	}

	public function setRecordLength(?int $length)
	{
		$this->RecordLength = $length;
		return $this;
	}

	public function getRecordLength(): ?int
	{
		return $this->RecordLength;
	}

	/**
	 * Length of the longest line collected so far (undecorated).
	 */
	public function getLongestLineLength(): int
	{
		$max = 0;
		foreach ($this->Lines as $line) {
			$max = max($max, strlen($line->getDataText()));
		}
		return $max;
	}

	private function pad(string $text): string
	{
		if ($this->RecordLength !== null && strlen($text) < $this->RecordLength) {
			return str_pad($text, $this->RecordLength, ' ');
		}
		return $text;
	}

	/**
	 * Write as this revision instead of the one the model declares.
	 */
	public function setRevision(?int $Revision)
	{
		$this->Revision = $Revision;
		$this->RevisionSet = true;
		return $this;
	}

	public function getRevision(): ?int
	{
		return $this->Revision;
	}

	/**
	 * Collect lines from a Model by walking its Exportables. A model that knows its file
	 * revision (a CWR 2.2 transmission, or a record inside one) sets the revision written.
	 */
	public function setModel($Model)
	{
		if ($Model) {
			if (!$this->RevisionSet && method_exists($Model, 'getFileRevision')) {
				$this->Revision = $Model->getFileRevision();
			}
			$this->processModelExportables($Model);
		}
		return $this;
	}

	private function processModelExportables($Model, int $depth = 0)
	{
		if (!$Model) {
			return;
		}
		if (!method_exists($Model, 'getExportables')) {
			throw new StructureException('Model ' . get_class($Model) . ' has no getExportables()');
		}

		// Records render themselves; their sub-record bookkeeping is not traversed because
		// detail records are also held, in file order, by the TransactionGroup.
		if (Model::MODEL_TYPE_RECORD == $Model->getModelType()) {
			$this->buildLinesFromRecordFields($Model, $depth);
			return;
		}

		$Exportables = $Model->getExportables();
		if (!$Exportables) {
			$this->debug_printer(str_repeat('  ', $depth) . 'err: no exportables' . PHP_EOL);
			return;
		}

		foreach ($Exportables['Traversable'] as [$ModelType, $ModelName]) {
			if (!in_array($ModelType, [Model::MODEL_TYPE_STRUCTURE, Model::MODEL_TYPE_RECORD])) {
				throw new StructureException('Bad ModelType [' . $ModelType . '] in exportables');
			}

			$Data = $Model->_data[$ModelType][$ModelName];

			$this->debug_printer(str_repeat('  ', $depth) . $ModelType . ' | ' . $ModelName . ' | ' . $Model->getGuid() . PHP_EOL);

			if ($Data === null) {
				continue; // optional sub-record not present
			}

			if ($Data instanceof \ArrayObject) {
				foreach ($Data as $subModel) {
					if ($subModel) {
						$this->processModelExportables($subModel, $depth + 1);
					}
				}
			} else {
				$this->processModelExportables($Data, $depth + 1);
			}
		}
	}

	/**
	 * Render one Record as a RecordLine.
	 */
	public function buildLinesFromRecordFields($Record, int $depth = 0)
	{
		if (!$Record->_data) {
			throw new StructureException("Data missing for data collection in model " . get_class($Record));
		}

		$RecordLine = new RecordLine();
		$RecordLine->setRevision($this->Revision);
		foreach ($Record->_data[Model::MODEL_TYPE_FIELD] ?? [] as $Key => $DataElement) {
			if ($Key === 'RecordPrefix') {
				continue; // legacy pseudo-field
			}
			if (!$DataElement->existsInRevision($this->Revision)) {
				continue; // appended by a later revision than the one written
			}
			$this->debug_printer(str_repeat('  ', $depth) . 'FIELD ' . $DataElement->getName() . PHP_EOL);
			$RecordLine->setDataElement($DataElement);
		}

		$this->Lines[] = $RecordLine;
	}

	/**
	 * The file text. CWR and CRD records are CR/LF delimited on every platform (CWR 2.2 Rev3,
	 * 2 EDI Terminology), so the line ending is fixed rather than PHP_EOL.
	 */
	public function getFormattedText()
	{
		$Text = "";
		foreach ($this->getLines() as $RecordLine) {
			$Text .= $this->pad($RecordLine->getDataText()) . self::LINE_ENDING;
		}
		return $Text;
	}

	public function getFormattedTextColored()
	{
		$Text = "";
		foreach ($this->getLines() as $RecordLine) {
			$plainLength = strlen($RecordLine->getDataText());
			$RecordLine->setPrefixCallbackFn('getColorStart');
			$RecordLine->setSuffixCallbackFn('getColorEnd');
			$padding = $this->RecordLength !== null && $plainLength < $this->RecordLength ? str_repeat(' ', $this->RecordLength - $plainLength) : '';
			$Text .= $RecordLine->getDataText() . $padding . PHP_EOL;
		}
		return $Text;
	}

	public function getFormattedTextHtml()
	{
		$Text = "";
		foreach ($this->getLines() as $RecordLine) {
			$RecordLine->setPrefixCallbackFn('getHtmlStart');
			$RecordLine->setSuffixCallbackFn('getHtmlEnd');
			$Text .= '<div class="cwr cwr-record">' . $RecordLine->getDataText() . '</div>';
		}
		return $Text;
	}
}
