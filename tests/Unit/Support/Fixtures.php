<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Support;

use PHPUnit\Framework\Assert;

/**
 * Test fixture lookup across the public fixtures (tests/fixtures/) and the private ones.
 *
 * Real CWR files (society acknowledgements, publisher submissions, catalogue exports) are kept in
 * the private repository seabass/cwrphp-private, checked out as private/ in the working copy or
 * located through CWRPHP_PRIVATE_DIR. Tests that need one of them are skipped when it is absent.
 */
final class Fixtures
{
	/**
	 * Public fixture folder, with trailing slash.
	 */
	public static function publicDir(): string
	{
		return dirname(__DIR__, 2) . '/fixtures/';
	}

	/**
	 * Private fixture folder, with trailing slash, or null when no private checkout is available.
	 */
	public static function privateDir(): ?string
	{
		$root = getenv('CWRPHP_PRIVATE_DIR') ?: dirname(__DIR__, 3) . '/private';
		$dir = rtrim(str_replace('\\', '/', $root), '/') . '/fixtures/';
		return is_dir($dir) ? $dir : null;
	}

	/**
	 * Full path of a fixture (public first, then private), or null when it is in neither.
	 */
	public static function path(string $relative): ?string
	{
		foreach ([self::publicDir(), self::privateDir()] as $dir) {
			if ($dir !== null && is_file($dir . $relative)) {
				return $dir . $relative;
			}
		}
		return null;
	}

	/**
	 * Full path of a fixture; skips the calling test when the fixture is not available.
	 */
	public static function require(string $relative): string
	{
		$path = self::path($relative);
		if ($path === null) {
			Assert::markTestSkipped("fixture {$relative} is in the private repository (seabass/cwrphp-private), which is not checked out");
		}
		return $path;
	}

	/**
	 * Full path of a fixture directory (public first, then private), or null.
	 */
	public static function dir(string $relative): ?string
	{
		foreach ([self::publicDir(), self::privateDir()] as $dir) {
			if ($dir !== null && is_dir($dir . $relative)) {
				return rtrim($dir . $relative, '/') . '/';
			}
		}
		return null;
	}

	/**
	 * Files matching a pattern relative to the fixture folders, public and private.
	 *
	 * @return string[] full paths
	 */
	public static function glob(string $pattern): array
	{
		$files = [];
		foreach ([self::publicDir(), self::privateDir()] as $dir) {
			if ($dir !== null) {
				$files = array_merge($files, glob($dir . $pattern) ?: []);
			}
		}
		return $files;
	}

	/**
	 * The expected output for a fixture file name, or null when there is none.
	 */
	public static function expected(string $filename): ?string
	{
		return self::path('expected/' . $filename);
	}
}
