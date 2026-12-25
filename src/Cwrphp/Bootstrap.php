<?php

/**
 * This file is part of the Cwr package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Cwrphp;

class Bootstrap
{
	public const DIR_GLUE = DIRECTORY_SEPARATOR;
	public const NS_GLUE = '\\';

	public static $registered = false;

	/**
	 * Register the autoloader and any other setup needed
	 */
	public static function init()
	{
		spl_autoload_register([\Cwrphp\Bootstrap::class, 'autoload']);
		self::registerHandlers();
	}

	/**
	 * The autoload magic (PSR-0 style)
	 *
	 * @param string $classname
	 */
	public static function autoload($classname)
	{
		self::_autoload(dirname(__FILE__, 2), $classname);
	}

	/**
	 * Register the autoloader and any other setup needed
	 */
	public static function pharInit()
	{
		spl_autoload_register([\Cwrphp\Bootstrap::class, 'pharAutoload']);
		self::registerHandlers();
	}

	/**
	 * Phar specific autoloader
	 *
	 * @param string $classname
	 */
	public static function pharAutoload($classname)
	{
		self::_autoload('phar://Cwrphp.phar', $classname);
	}

	/**
	 * @param string $base
	 * @param string $classname
	 */
	private static function _autoload($base, $classname)
	{
		// Remember misses: class_exists() probes (lookup tables) would otherwise stat the disk every time
		static $missing = [];
		if (isset($missing[$classname])) {
			return;
		}

		$parts = explode(self::NS_GLUE, $classname);
		$path = $base . self::DIR_GLUE . implode(self::DIR_GLUE, $parts) . '.php';

		if (file_exists($path)) {
			require_once($path);
		} else {
			$missing[$classname] = true;
		}
	}
	/**
	 * Register default mime handlers.  Is idempotent.
	 */
	public static function registerHandlers()
	{
		if (self::$registered === true) {
			return;
		}

		self::$registered = true;
	}
}
