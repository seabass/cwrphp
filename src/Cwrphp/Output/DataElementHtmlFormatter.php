<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Output;

use Cwrphp\Root;
use Cwrphp\Data\FormatData;
use Cwrphp\Data\RequiredData;
use Codedungeon\PHPCliColors\Color;

class DataElementHtmlFormatter
{
	private function span_wrapper($color, $background, $class=null)
	{
		return '<span style="color:' . ($color) . ';background:' . $background . ';" class="' . $class . '">';
	}
	public function formatDataElement(\Cwrphp\Data\DataElement $DataElement = null)
	{
		// Overrides

		// Fillers
		if (in_array($DataElement->key, ['Filler', 'Constant'])) {
			return $this->span_wrapper('#ccc', '#999');
		}


		// Sequencing, Headers
		// CWR structures are cyan
		if (in_array($DataElement->key, ['RecordType', 'TransactionType'])) {
			return $this->span_wrapper('black', '#00a1e4');
		}
		if (in_array($DataElement->key, ['GroupID'])) {
			return $this->span_wrapper('black', 'red');
		}
		if (in_array($DataElement->key, ['TransactionSequenceNumber'])) {
			return $this->span_wrapper('black', 'red');
		}
		if (in_array($DataElement->key, ['RecordSequenceNumber'])) {
			return $this->span_wrapper('black', '#00a1e4');
		}

		// Software details are gray
		if (in_array($DataElement->key, ['SoftwarePackage', 'SoftwarePackageVersion'])) {
			return $this->span_wrapper('#ccc', '#999');
		}
		if (in_array($DataElement->key, ['BatchRequest'])) {
			return $this->span_wrapper('#ccc', '#444', 'text-bold');
		}


		// Transmission info
		if (in_array($DataElement->key, ['Version', 'Revision'])) {
			return $this->span_wrapper('white', 'red');
		}


		// Money, ownership
		// Money is green. Work Percentages are highlighted
		// Interested parties are BG green

		if (in_array($DataElement->key, [
			'PROwnershipShare',
			'MROwnershipShare',
			'SROwnershipShare',
			'PRCollectionShare',
			'MRCollectionShare',
			'SRCollectionShare',
			'PRShare',
			'MRShare',
			'SRShare',
		])) {
			return $this->span_wrapper('#ccc', '#159500');
		}


		// Publishers, Societies, Entities are green
		if (in_array($DataElement->key, [
			//'InterestedPartyNumber',

			'SenderID',
			'InterestedPartyIPINameNumber',
			'InterestedPartyIPIBaseNumber',

			'SocietyNumber',
			'PRAffiliationSociety',
			'MRAffiliationSociety',
			'SRAffiliationSociety',
		])) {
			return $this->span_wrapper('white', '#159500');
		}
		if (in_array($DataElement->key, [
			'PublisherName',
			'SenderName',
			'InterestedPartyLastName',
			'InterestedPartyFirstName',
		])) {
			return $this->span_wrapper('#ccc', '#159500');
		}


		if (in_array($DataElement->key, [
			'WriterFirstName',
			'WriterLastName',
		])) {
			return $this->span_wrapper('#ccc', '#159500');
		}
		if (in_array($DataElement->key, ['SenderType'])) {
			return $this->span_wrapper('white', 'black');
		}



		// Works are magenta
		if (in_array($DataElement->key, ['WorkTitle', 'ISWC', 'SubmitterWorkNumber', 'CatalogueNumber'])) {
			return $this->span_wrapper('#d500af', 'black');
		}
		if (in_array($DataElement->key, ['CopyrightNumber'])) {
			return $this->span_wrapper('red', 'black', 'text-bold');
		}



		// Other: Defaults per Format
		switch ($DataElement->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				return $this->span_wrapper('#ccc', '#999');

			case FormatData::FORMAT_TYPE_BOOLEAN:
				return $this->span_wrapper('yellow', 'black', 'text-bold');

			case FormatData::FORMAT_TYPE_FLAG:
			return $this->span_wrapper('red', 'black', 'text-bold');

			case FormatData::FORMAT_TYPE_DATE:
			case FormatData::FORMAT_TYPE_TIME:
				return $this->span_wrapper('#d500af', 'black');

			case FormatData::FORMAT_TYPE_NUMERIC:
				return $this->span_wrapper('white', '#0028d5');

			case FormatData::FORMAT_TYPE_LOOKUP:
				return '';
		}
	}
}
