<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwr\Output;

use Cwr\Root;

use \Cwr\Data\FormatData;

use Codedungeon\PHPCliColors\Color;

class DataElementColorFormatter
{
	public function formatDataElement(\Cwr\Data\DataElement $DataElement = null)
	{
		// Overrides

		// HDR
		if(in_array($DataElement->key, ['Filler'])){
			return Color::bg_white();
		}
		if(in_array($DataElement->key, ['Version', 'Revision'])){
			return Color::bg_red();
		}

		if(in_array($DataElement->key, ['RecordType'])){
			// Header
			return COLOR::bg_blue();
		}
		if(in_array($DataElement->key, ['TransactionSequenceNumber', 'RecordSequenceNumber'])){
			// Header
			return COLOR::bg_cyan();
		}

		if(in_array($DataElement->key, ['BatchRequest'])){
			// Header
			return COLOR::bold_green();
		}


		if(in_array($DataElement->key, ['SoftwarePackage', 'SoftwarePackageVersion'])){
			// Header
			return Color::gray();
		}
		if(in_array($DataElement->key, ['ISWC'])){
			// Header
			return Color::bg_magenta();
		}


		// Defaults per Format
		switch ($DataElement->getFormat()) {
			case FormatData::FORMAT_TYPE_ALPHANUMERIC:
				return Color::light_gray();
				break;
			case FormatData::FORMAT_TYPE_BOOLEAN:
				return Color::bold_yellow();
				break;
			case FormatData::FORMAT_TYPE_FLAG:
				return Color::bold_red();
				break;
			case FormatData::FORMAT_TYPE_DATE:
				return Color::light_green();
				break;
			case FormatData::FORMAT_TYPE_NUMERIC:
				return Color::green();
				break;
			case FormatData::FORMAT_TYPE_TIME:
				return Color::light_blue();
				break;
			case FormatData::FORMAT_TYPE_LOOKUP:
				return '';Color::bold_magenta();
				break;
		}
	}
}
