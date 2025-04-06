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

class RequiredData
{
	/**
	 * M: Mandatory, meaning this field must be filled out. If it is not filled out, this record will be rejected and, depending on the record type, the entire transaction may be rejected. Note that not all record types are mandatory; however, there are mandatory fields within optional records.
	 */
	public const REQUIRED_TYPE_MANDATORY = "M";

	/**
	 * C: Conditional, meaning this field may be Mandatory depending on other conditions that exist in either the current record or the transaction. If the condition results in a mandatory field and this field is not present, this record will be rejected and, depending on the record type, the entire transaction may be rejected.
	 */
	public const REQUIRED_TYPE_CONDITIONAL = "C";

	/**
	 * O: Optional, meaning this field may or may not be entered.
	 */
	public const REQUIRED_TYPE_OPTIONAL = "O";

}
