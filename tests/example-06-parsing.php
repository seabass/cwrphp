<?php

/**
 * This file is part of the CwrPHP package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require(dirname(__FILE__, 2) . '/bootstrap.php');
Cwrphp\Bootstrap::init();

use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;
/**
 * All of this goes into the second layer
 */
use Cwrphp\TransmissionApp;
use Cwrphp\Model\TransmissionGroup;
use Cwrphp\Model\Record;
use Cwrphp\Traits\RecordTypeTrait;
use Cwrphp\LookupProcessor;
use Cwrphp\System\FileInterface;

$testFileName = "CW00000000_003.v22";



/**
 * =================================================================
 * File handling
 * =================================================================
 *
 * */

$LocalFilesystemAdapterFilesystem = new Filesystem(new League\Flysystem\Local\LocalFilesystemAdapter(
	__DIR__ . DIRECTORY_SEPARATOR . 'fixtures',
));

// Exist?
try {
	$LocalFilesystemAdapterFilesystem->fileExists($testFileName);
} catch (FilesystemException | UnableToCheckExistence $exception) {
	// handle the error
	die('no file');
}

// Read
try {
	$stream = $LocalFilesystemAdapterFilesystem->readStream($testFileName);
} catch (FilesystemException | UnableToReadFile $exception) {
	die('cant read');
}


if (!$stream) {
	die();
}



/**
 * =================================================================
 * File parsing
 * =================================================================
 *
 * */

// FileInterface first
$FileInterface = new FileInterface();
$FileInterface->parseFilename($testFileName);
$Transmission = $FileInterface->createTransmission();

$FileInterface->parseFileStream($stream);
echo $Transmission->getFormattedTextColored();

exit;


// Create the Transmission
/*
$app = new TransmissionApp();
$app->enableDebugger();

// Link
$Transmission = $app->Transmission;
$FileInterface->loadTransmission($Transmission);

$FileInterface->parseFileStream($stream);
echo $Transmission->getFormattedTextColored();




/**
 * =================================================================
 * Parsing
 * =================================================================
 *
 * */
