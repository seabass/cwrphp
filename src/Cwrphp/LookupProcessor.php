<?php

declare(strict_types=1);

namespace Cwrphp;

use Cwrphp\Root;
use Cwrphp\Exception\LookupException;

/**
 * Front door to a lookup table (Model\CWR22\LookupTable\*).
 *
 * Table instances are shared: the large tables (TIS, Sender IDs) are built once
 * per process instead of once per field.
 */
class LookupProcessor extends Root
{
	private $LookupTable;

	/** @var array<string, \Cwrphp\Model\BaseLookupTable> */
	private static array $instances = [];

	public function __construct(string $table)
	{
		parent::__construct();

		$fqcn = 'Cwrphp\\Model\\' . $this->getCwrVersionNamespace() . '\\LookupTable\\' . $table;

		if (!isset(self::$instances[$fqcn])) {
			if (!class_exists($fqcn)) {
				throw new LookupException("Unknown lookup table [{$table}]");
			}
			self::$instances[$fqcn] = new $fqcn();
		}
		$this->LookupTable = self::$instances[$fqcn];
	}

	/** Drop cached table instances (useful in tests or after regenerating tables). */
	public static function clearCache(): void
	{
		self::$instances = [];
	}

	public function getLookupTable()
	{
		return $this->LookupTable;
	}

	public function findValue($LookupKey)
	{
		return $this->LookupTable->findValue($LookupKey);
	}

	public function customSearch($method_name, $query)
	{
		if (method_exists($this->LookupTable, $method_name)) {
			return call_user_func([$this->LookupTable, $method_name], $query);
		}
		throw new LookupException("Lookup table " . get_class($this->LookupTable) . " has no search method [{$method_name}]");
	}

	public function getDataKeys()
	{
		return $this->LookupTable->getDataKeys();
	}
}
