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

class DataElementColorFormatter
{
	public function formatDataElement(\Cwrphp\Data\DataElement $DataElement = null)
	{
		// Overrides

		// Fillers
		if (in_array($DataElement->key, ['Filler', 'Constant'])) {
			return Color::bg_gray();
		}


		// Sequencing, Headers
		// CWR structures are cyan
		if (in_array($DataElement->key, ['RecordType', 'TransactionType'])) {
			return COLOR::bg_cyan();
		}
		if (in_array($DataElement->key, ['GroupID'])) {
			return COLOR::red();
		}
		if (in_array($DataElement->key, ['TransactionSequenceNumber'])) {
			return COLOR::bold_cyan();
		}
		if (in_array($DataElement->key, ['RecordSequenceNumber'])) {
			return COLOR::cyan();
		}

		// Software details are gray
		if (in_array($DataElement->key, ['SoftwarePackage', 'SoftwarePackageVersion'])) {
			return Color::gray();
		}
		if (in_array($DataElement->key, ['BatchRequest'])) {
			return COLOR::bold_gray();
		}


		// Transmission info
		if (in_array($DataElement->key, ['Version', 'Revision'])) {
			return Color::bg_red();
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
			return Color::bg_green(true);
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
			return Color::bold_green(true);
		}
		if (in_array($DataElement->key, [
			'PublisherName',
			'SenderName',
			'InterestedPartyLastName',
			'InterestedPartyFirstName',
		])) {
			return Color::green();
		}


		if (in_array($DataElement->key, [
			'WriterFirstName',
			'WriterLastName',
		])) {
			return Color::green();
		}
		if (in_array($DataElement->key, ['SenderType'])) {
			return Color::white();
		}



		// Works are magenta
		if (in_array($DataElement->key, ['WorkTitle', 'ISWC', 'SubmitterWorkNumber', 'CatalogueNumber'])) {
			return Color::bold_magenta();
		}
		if (in_array($DataElement->key, ['CopyrightNumber'])) {
			return Color::bold_red(true);
		}



		// Other: Defaults per Format
		switch ($DataElement->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				return Color::light_gray();
				break;
			case FormatData::FORMAT_TYPE_BOOLEAN:
				return Color::bold_yellow();
				break;
			case FormatData::FORMAT_TYPE_FLAG:
				return Color::bg_red(true);
				break;
			case FormatData::FORMAT_TYPE_DATE:
				return Color::bg_magenta();
				break;
			case FormatData::FORMAT_TYPE_NUMERIC:
				return Color::bg_blue();
				break;
			case FormatData::FORMAT_TYPE_TIME:
				return Color::bg_magenta();
				break;
			case FormatData::FORMAT_TYPE_LOOKUP:
				return '';
				break;
		}
	}
}
