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

use League\CLImate\CLImate;
use Cwrphp\Converter\CwrVersionConverter;

$climate = new CLImate();
$converter = new CwrVersionConverter();

/**
 * =================================================================
 * CWR 2.2 -> 2.1: records and fields 2.1 does not have are dropped and listed
 * =================================================================
 * */
$result = $converter->convertFile(__DIR__ . '/fixtures/CW00000000_001.V22', 2.1);
$climate->border();
$climate->out($result->getSummary() . '  ->  ' . $result->getSuggestedFilename());
$climate->border();
foreach ($result->getNotes() as $note) {
	$climate->out('  ' . $note);
}
$climate->br();
echo $result->getTransmission()->getFormattedTextColored();
$climate->br();

/**
 * =================================================================
 * CWR 2.1 -> 2.2: a society acknowledgement, with the publisher sequence numbers derived
 * =================================================================
 * */
// Real society files live in the private repository (seabass/cwrphp-private, checked out as private/)
$privateFixture = function (string $relative): ?string {
	$dir = rtrim(str_replace('\\', '/', getenv('CWRPHP_PRIVATE_DIR') ?: dirname(__DIR__) . '/private'), '/') . '/fixtures/';
	return is_file($dir . $relative) ? $dir . $relative : null;
};
$ack = $privateFixture('cwr21/ACK2/CW150024007_UN.V21.002');
if ($ack === null) {
	echo 'The CWR 2.1 acknowledgement is in the private repository, which is not checked out.' . PHP_EOL;
	exit(0);
}
$result = $converter->convertFile($ack, 2.2);
$climate->border();
$climate->out($result->getSummary() . '  ->  ' . $result->getSuggestedFilename());
$climate->border();
echo $result->getTransmission()->getFormattedTextColored();
