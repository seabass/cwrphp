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

$app = new TransmissionApp();
//$app->enableDebugger();

// Create the Transmission
$Transmission = $app->Transmission;


$LocalFilesystemAdapterFilesystem = new Filesystem(new League\Flysystem\Local\LocalFilesystemAdapter(
	__DIR__ . DIRECTORY_SEPARATOR . 'fixtures',
));

$testFileName = "CW00000000_000.V22";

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
 * Parsing
 * =================================================================
 *
 * */
$FileInterface = new FileInterface();
$FileInterface->setTransmission($Transmission);
$FileInterface->parseFilename($testFileName);
$FileInterface->parseFileStream($stream);


echo $Transmission->getFormattedTextColored();




/**
 * =================================================================
 * Parsing
 * =================================================================
 *
 * */
