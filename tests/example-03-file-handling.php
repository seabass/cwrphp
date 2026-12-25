<?php

/**
 * This file is part of the Cwrphp package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/*
 * File handling with league/flysystem: write the transmission from example 01, read it back,
 * list the folder, convert it to CWR 2.1, and (when league/flysystem-ziparchive is installed)
 * write a zipped copy.
 */

// Import $Transmission from example 01
require('example-01-basic.php');

use Cwrphp\Storage\FlysystemStorage;
use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;

$storage = new FlysystemStorage(new Filesystem(new LocalFilesystemAdapter(__DIR__ . '/generated')));

$path = $storage->write($Transmission, 'outgoing');
echo "Wrote {$path}" . PHP_EOL;

$again = $storage->read($path);
echo 'Read it back: ' . $again->countRecords() . ' records, '
	. ($again->getFormattedText() === $Transmission->getFormattedText() ? 'identical' : 'DIFFERENT') . PHP_EOL;

echo 'Transmission files in outgoing/: ' . implode(', ', $storage->listFiles('outgoing')) . PHP_EOL;

$result = $storage->convert($path, 2.1);
echo 'Converted: ' . $result->getSummary() . ' -> outgoing/' . $result->getSuggestedFilename() . PHP_EOL;

// ZIP: composer require league/flysystem-ziparchive
if (class_exists(\League\Flysystem\ZipArchive\ZipArchiveAdapter::class)) {
	$zipFile = __DIR__ . '/generated/' . pathinfo($path, PATHINFO_FILENAME) . '.zip';
	$zip = new FlysystemStorage(new Filesystem(new \League\Flysystem\ZipArchive\ZipArchiveAdapter(
		new \League\Flysystem\ZipArchive\FilesystemZipArchiveProvider($zipFile),
	)));
	$zip->write($Transmission);
	echo "Zipped copy: {$zipFile}" . PHP_EOL;
}
