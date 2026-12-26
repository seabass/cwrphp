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
use Cwrphp\System\FileInterface;
use Cwrphp\TransmissionApp;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;

$climate = new CLImate();

/**
 * =================================================================
 * Reading a CWR 2.1 acknowledgement file (society -> publisher)
 * =================================================================
 * The file name extension selects the model: .V21 files are read with Model\CWR21.
 * */
// Real society files live in the private repository (seabass/cwrphp-private, checked out as private/)
$privateFixture = function (string $relative): ?string {
	$dir = rtrim(str_replace('\\', '/', getenv('CWRPHP_PRIVATE_DIR') ?: dirname(__DIR__) . '/private'), '/') . '/fixtures/';
	return is_file($dir . $relative) ? $dir . $relative : null;
};
$path = $privateFixture('cwr21/ACK1/CW160013007_UN.V21');
if ($path === null) {
	echo 'This example reads real society acknowledgements from the private repository, which is not checked out.' . PHP_EOL;
	exit(0);
}
$fi = new FileInterface();
$fi->parseFilename(basename($path));
$T = $fi->parseString(file_get_contents($path));

$climate->border();
$climate->out(sprintf(
	'%s (CWR %.1f) from %s %s: %d groups, %d transactions, %d records',
	basename($path),
	$T->getCwrVersion(),
	$T->getSenderType(),
	$T->getSenderName(),
	$T->countGroups(),
	$T->countTransactions(),
	$T->countRecords(),
));
$climate->border();

foreach ($T->__getStructure('Groups') as $group) {
	foreach ($group->__getStructure('TransactionGroups') as $tg) {
		$ack = $tg->getTransaction();
		if ($ack->getTransactionStatus() === 'RA') {
			continue; // accepted: nothing to report
		}
		$work = $ack->getEmbeddedTransaction();
		$climate->out(sprintf(
			'%s  %-40s %s  submitter # %s  processed %s',
			$ack->getTransactionStatus(),
			$ack->getCreationTitle(),
			$work ? $work->getRecordType() : '-',
			$ack->getSubmitterCreationNumber(),
			$ack->getProcessingDate()->format('Y-m-d'),
		));
		foreach ($tg->getDetailRecordsOfType('MSG') as $msg) {
			$climate->out(sprintf('      %s %s %s: %s', $msg->getOriginalRecordType(), $msg->getMessageLevel(), $msg->getValidationNumber(), $msg->getMessageText()));
		}
		// what our own 2.1 edits say about the same registration
		$report = (new TransmissionValidator())->validateTransaction($tg, ValidationContext::forTransmission($T)->setReportUnverifiable(false));
		foreach ($report->getViolations() as $v) {
			$climate->out(sprintf('      Cwrphp %s: %s', $v->getEdit()->getId(), $v->getMessage()));
		}
	}
}
$climate->br();

/**
 * =================================================================
 * The second acknowledgement carries the society work number
 * =================================================================
 * */
$second = (new FileInterface());
$second->parseFilename('CW150024007_UN.V21.002');
$T2 = $second->parseString(file_get_contents($privateFixture('cwr21/ACK2/CW150024007_UN.V21.002')));
$ack = $T2->__getStructure('Groups')[0]->__getStructure('TransactionGroups')[0]->getTransaction();
$climate->out(sprintf('%s  %s  %s -> society work # %s', $ack->getTransactionStatus(), $ack->getCreationTitle(), $ack->getSubmitterCreationNumber(), $ack->getRecipientCreationNumber()));
foreach ($ack->getEmbeddedTransaction()->getWriters() as $writer) {
	$pwr = $writer->getPWRRecords()[0] ?? null;
	$climate->out(sprintf('    %-30s %s  published by %s', $writer->getWriterLastName(), $writer->getWriterDesignationCode(), $pwr ? $pwr->getReferencedPublisher()->getPublisherName() : '-'));
}
$climate->br();

/**
 * =================================================================
 * Writing a CWR 2.1 file
 * =================================================================
 * */
$app = new TransmissionApp(2.1);
$app->init();
$app->setConfig(['CWR_VERSION' => 2.1, 'defaultContactName' => 'SEBASTIAN WOLFF', 'defaultContactID' => 1]);
$out = $app->Transmission;
$out->setSenderType('PB')->setSenderName('Materia Collections')->setSenderID(817344242)->setSenderSocietyCode('MTC');
$NWR = $out->createGroup('NWR')->createTransactionGroup()->getTransaction();
$NWR->setWorkTitle('Megalovania')->setSubmitterWorkNumber('MCMP-001-100')->setMusicalWorkDistribution('POP')->setVersionType('ORI')->setRecordedIndicator('Y');
$SPU = $NWR->createSPURecord()->setPublisherSequenceNumber(1)->setInterestedPartyNumber(817344242)->setPublisherName('Materia Collections')->setPublisherType('E')->setPRAffiliationSocietyNumber(10)->setPROwnershipShare(5000)->setMRSociety(34)->setMROwnershipShare(10000);
$SPU->createSPTRecord()->setPRCollectionShare(5000)->setMRCollectionShare(10000)->setTISNumericCode(2136)->setInclusionExclusionIndicator('I');
$SWR = $NWR->createSWRRecord()->setInterestedPartyNumber(858132718)->setWriterLastName('Fox')->setWriterFirstName('Toby')->setWriterDesignationCode('C')->setPRAffiliationSocietyNumber(10)->setPROwnershipShare(5000)->setMRSociety(34)->setMROwnershipShare(0);
$SWR->createSWTRecord()->setPRCollectionShare(5000)->setTISNumericCode(2136)->setInclusionExclusionIndicator('I');
$SWR->createPWRRecord()->setPublisher($SPU);

$name = (new FileInterface())->setTransmission($out)->setSequenceNumber(1)->setFilenameFromTransmission();
$climate->border();
$climate->out($name . ' (HDR ends at column 101, GRH says 02.10, PWR ends at column 110)');
$climate->border();
echo $out->getFormattedTextColored();
