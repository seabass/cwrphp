<?php

declare(strict_types=1);

namespace Cwrphp;

use Cwrphp\Root;
use Cwrphp\Exception\LookupException;

/**
 * Front door to a lookup table.
 *
 * A plain table name ("Currency") resolves in the lookup namespace of the configured CWR
 * version (Model\CWR22\LookupTable). A namespaced name ("CRD22\DistributionCategory")
 * resolves in that format's namespace first (Model\CRD22\LookupTable) and falls back to
 * the shared CWR tables, so a CRD record can name every table it uses the same way
 * whether the table is CRD-specific (DistributionCategory) or shared (Currency, Tis).
 *
 * Table instances are shared: the large tables (TIS, Sender IDs) are built once
 * per process instead of once per field.
 */
class LookupProcessor extends Root
{
	private $LookupTable;

	/**
	 * @var array<string, \Cwrphp\Model\BaseLookupTable>
	 */
	private static array $instances = [];

	/**
	 * Resolved class per "version namespace|table name". Resolution probes candidate classes
	 * with class_exists(), and every miss runs each registered autoloader; a lookup field is
	 * created for every record, so the result is remembered.
	 *
	 * @var array<string, string|null>
	 */
	private static array $resolved = [];

	public function __construct(string $table)
	{
		parent::__construct();

		$fqcn = $this->resolve($table);
		if ($fqcn === null) {
			throw new LookupException("Unknown lookup table [{$table}]");
		}

		if (!isset(self::$instances[$fqcn])) {
			self::$instances[$fqcn] = new $fqcn();
		}
		$this->LookupTable = self::$instances[$fqcn];
	}

	/**
	 * Namespaces whose tables are inherited by another namespace, searched in order.
	 * CRD 3.0 reuses the CRD 2.2 tables and CWR 2.1 the CWR 2.2 tables unless they define their own.
	 */
	private const FALLBACK_NAMESPACES = [
		'CRD30' => ['CRD22'],
		'CWR21' => ['CWR22'],
	];

	/**
	 * Fully qualified class name of a lookup table, or null when no candidate exists.
	 */
	private function resolve(string $table): ?string
	{
		$key = $this->getCwrVersionNamespace() . '|' . $table;
		if (!array_key_exists($key, self::$resolved)) {
			self::$resolved[$key] = $this->findClass($table);
		}
		return self::$resolved[$key];
	}

	private function findClass(string $table): ?string
	{
		$candidates = [];
		if (str_contains($table, '\\')) {
			$pos = strrpos($table, '\\');
			$namespace = substr($table, 0, $pos);
			$name = substr($table, $pos + 1);
			foreach (array_merge([$namespace], self::FALLBACK_NAMESPACES[$namespace] ?? []) as $ns) {
				$candidates[] = 'Cwrphp\\Model\\' . $ns . '\\LookupTable\\' . $name;
			}
			$table = $name;
		}
		$configured = $this->getCwrVersionNamespace();
		foreach (array_merge([$configured], self::FALLBACK_NAMESPACES[$configured] ?? []) as $ns) {
			$candidates[] = 'Cwrphp\\Model\\' . $ns . '\\LookupTable\\' . $table;
		}

		foreach ($candidates as $fqcn) {
			if (class_exists($fqcn)) {
				return $fqcn;
			}
		}
		return null;
	}

	/**
	 * Whether a table of that name can be resolved.
	 */
	public static function exists(string $table): bool
	{
		return (new \ReflectionClass(self::class))->newInstanceWithoutConstructor()->resolve($table) !== null;
	}

	/**
	 * Drop cached table instances (useful in tests or after regenerating tables).
	 */
	public static function clearCache(): void
	{
		self::$instances = [];
		self::$resolved = [];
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
