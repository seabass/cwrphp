<?php

/**
 * This file is part of the CwrPHP package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */


// Import Transmission from example 01
require('example-01-basic.php');


use Cwrphp\System\FileInterface;


use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;
use League\Flysystem\ZipArchive\ZipArchiveAdapter;
use League\Flysystem\ZipArchive\FilesystemZipArchiveProvider;

/*
// sftp
use League\Flysystem\PhpseclibV3\SftpConnectionProvider;
use League\Flysystem\PhpseclibV3\SftpAdapter;
use League\Flysystem\UnixVisibility\PortableVisibilityConverter;
*/



/**
 * =================================================================
 * File handling
 * =================================================================
 *
 * We recommend using Flysystem for any file handling
 * .v22 and zip example below
 *
 * SFTP: https://flysystem.thephpleague.com/docs/adapter/sftp-v3/
 * FTP: https://flysystem.thephpleague.com/docs/adapter/ftp/
 *
 * */


// FileInterface helps generate filenames based on Transmission data
$FileInterface = new FileInterface();
$FileInterface->loadTransmission($Transmission);
$FileInterface->setSequenceNumber(1);

// Filename
$cwr_filename = $FileInterface->setFilenameFromTransmission();

// File content
$FormattedText = $Transmission->getFormattedText();



/**
 * =================================================================
 * Write local file
 * =================================================================
 * */
$LocalFilesystemAdapter = new League\Flysystem\Local\LocalFilesystemAdapter(
	__DIR__ . DIRECTORY_SEPARATOR . 'generated' . DIRECTORY_SEPARATOR,
);
$LocalFilesystemAdapterFilesystem = new Filesystem($LocalFilesystemAdapter);
echo 'Writing CWR file "' . $cwr_filename . '" ... ';
try {
	$LocalFilesystemAdapterFilesystem->write($cwr_filename, $FormattedText);
	echo 'done.' . PHP_EOL;
} catch (FilesystemException | UnableToWriteFile $exception) {
	echo 'error.' . PHP_EOL;
	die($exception);
}



/**
 * =================================================================
 * Write ZIP file
 * =================================================================
 * */
$ZipArchiveAdapter = new League\Flysystem\ZipArchive\ZipArchiveAdapter(
	new FilesystemZipArchiveProvider(
		__DIR__ . DIRECTORY_SEPARATOR . 'generated' . DIRECTORY_SEPARATOR . $FileInterface->getFilenameBase() . '.zip',
	),
);
$ZipArchiveAdapterFilesystem = new Filesystem($ZipArchiveAdapter);
echo 'Writing CWR file "' . $cwr_filename . '" and compressing to "' . $FileInterface->getFilenameBase() . '.zip' . '" ...';
try {
	$ZipArchiveAdapterFilesystem->write($cwr_filename, $FormattedText);
	echo 'done.' . PHP_EOL;
} catch (FilesystemException | UnableToWriteFile $exception) {
	echo 'error.' . PHP_EOL;
	die($exception);
}

exit;