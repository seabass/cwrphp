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
$result = $converter->convertFile(__DIR__ . '/fixtures/cwr21/ACK2/CW150024007_UN.V21.002', 2.2);
$climate->border();
$climate->out($result->getSummary() . '  ->  ' . $result->getSuggestedFilename());
$climate->border();
echo $result->getTransmission()->getFormattedTextColored();
