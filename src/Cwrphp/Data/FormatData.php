<?php

/**
 * This file is part of the Cwrphp package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp\Data;

use Cwr;

class FormatData
{	
	/**
	 * A
	 * Alpha or Alphanumeric
	 * Default size: None
	 * Any string containing valid ASCII text. Note that nulls are not acceptable and all alphabetic characters must be in upper case. If there is no data to be entered in an alpha field, blanks must be entered.
	 */
	const FORMAT_TYPE_ALPHANUMERIC = "A";


	/**
	 * B
	 * Boolean
	 * Default size: 1
	 * Field must be equal to <Y>es or <N>o
	 * 
	 * Internally cast as bool
	 */
	const FORMAT_TYPE_BOOLEAN = "B";


	/**
	 * F
	 * Flag
	 * Default size: 1
	 * Field must be equal to <Y>es, <N>o, or <U>nknown. Note that the difference between Boolean and Flag is the allowance of an unknown condition for all fields declared as Flag.
	 */
	const FORMAT_TYPE_FLAG = "F";

	/**
	 * D
	 * Date
	 * Default size: 8
	 * Dates are all formatted as YYYYMMDD. If there is no data to be entered in a date field, zeroes must be entered.
	 * 
	 * Stored internally as php date
	 */
	const FORMAT_TYPE_DATE = "D";


	/**
	 * N
	 * Numeric
	 * Default size: None
	 * Numeric fields are to be right justified and zero filled. If there is an implied decimal point, it will be defined in the record layout. If there is no data to be entered in a numeric field, zeroes must be entered.
	 */
	const FORMAT_TYPE_NUMERIC = "N";


	/**
	 * T
	 * Time or Duration
	 * Default size: 6
	 * Time/Duration fields are all formatted as HHMMSS. Time of day is to be expressed in 24 hour format, otherwise known as military time. If there is no data to be entered in a time or duration field, zeroes must be entered.
	 */
	const FORMAT_TYPE_TIME = "T";


	/**
	 * L
	 * List or Table Lookup
	 * Default size: None
	 * The valid entries for these fields come from a list in the field description or a table. Note that the values for these tables are to be found in the Lookup Table document.
	 */
	const FORMAT_TYPE_LOOKUP = "L";


	/**
	 * M: Mandatory, meaning this field must be filled out. If it is not filled out, this record will be rejected and, depending on the record type, the entire transaction may be rejected. Note that not all record types are mandatory; however, there are mandatory fields within optional records.
	 */
	const REQUIRED_TYPE_MANDATORY = "M";

	/**
	 * C: Conditional, meaning this field may be Mandatory depending on other conditions that exist in either the current record or the transaction. If the condition results in a mandatory field and this field is not present, this record will be rejected and, depending on the record type, the entire transaction may be rejected.
	 */
	const REQUIRED_TYPE_CONDITIONAL = "C";

	/**
	 * O: Optional, meaning this field may or may not be entered.
	 */
	const REQUIRED_TYPE_OPTIONAL = "O";



	public $Format;
	public function setFormat(string $value = '')
	{
		$value = strtoupper(trim((string) $value));
		if(!$value) {
			// Catch Exception
			return false;
		}

		$formats = ['A', 'B', 'F', 'D', 'N', 'T', 'L'];
		if(in_array($value, $formats)) {
			$this->Format = $value;
		}
	}


	public function getFormat()
	{
		return $this->Format;
	}
}
