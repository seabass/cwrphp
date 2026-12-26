<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Cwrphp\Model\Crd\Record\BaseRecord;
use Cwrphp\Model\Crd\Record\TransactionHeaderRecord\BaseTransactionHeaderRecord;

/**
 * Entry point for the CRD edits: the record classes are generated, so their edits live
 * here, keyed by record type, and are version aware through Edit::since()/until() and
 * revision checks on the ValidationContext.
 *
 * Sources: CRD 2.2 Rev0 (CRD17-0138) and CRD 3.0 Rev5 (CRD19-1127R5) field, record and
 * transaction level validations; CIS guidelines for EDI 2.1 (SR09-0081) for the control
 * records. Edit numbers follow the specification's numbering per record.
 */
final class CrdEdits
{
	/**
	 * Field and record level edits for a transaction header or detail record.
	 */
	public static function editsFor(BaseRecord $record): array
	{
		$type = $record->getRecordType();
		foreach ([SdnGroupEdits::class, MwnEdits::class, MwnDetailEdits::class, OtherEdits::class] as $class) {
			if (method_exists($class, $type)) {
				return $class::$type();
			}
		}
		return [];
	}

	/**
	 * Transaction level edits for a transaction header.
	 */
	public static function transactionEditsFor(BaseTransactionHeaderRecord $header): array
	{
		$method = $header->getRecordType() . '_transaction';
		foreach ([SdnGroupEdits::class, MwnEdits::class, OtherEdits::class] as $class) {
			if (method_exists($class, $method)) {
				return $class::$method();
			}
		}
		return [];
	}
}
