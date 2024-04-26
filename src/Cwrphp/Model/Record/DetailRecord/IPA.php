<?php

declare(strict_types=1);

namespace Cwrphp\Model\Record\DetailRecord;

use Cwrphp\Model;
use Cwrphp\Model\Record;
use Cwrphp\Data\DataElement;
use \Cwrphp\Formatter\TextFormatter;
use \Cwrphp\Formatter\IswcFormatter;
use \Cwrphp\Data\FormatData;

use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use Respect\Validation\Exceptions\NestedValidationException;


class IPA extends \Cwrphp\Model\Record\DetailRecord\BaseDetailRecord
{
	use PrefixHeader;
	private $TransactionGroup;

	public function __construct(\Cwrphp\Model\TransactionGroup $TransactionGroup)
	{
		parent::__construct('IPA');

		$this->TransactionGroup = $TransactionGroup;
		

		// Create DataElements
		$this->addPrefixData();
 
		return $this;
	}


	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */




	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */


	/**
	 * ==============================================
	 * VALIDATION
	 * ==============================================
	 */
	protected function getValidationRules() {
		$ValidationRules_list = [];

		return $ValidationRules_list;

	}

	/**
	 * ==============================================
	 * HELPERS
	 * ==============================================
	 */

}