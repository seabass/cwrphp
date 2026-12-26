<?php

declare(strict_types=1);

namespace Cwrphp\Tests\Cwr21;

use PHPUnit\Framework\TestCase;
use Cwrphp\System\FileInterface;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Support\Shares;
use Cwrphp\Model\CWR21\Structure\Transmission;
use Cwrphp\Model\CWR21\Record\TransactionHeaderRecord\ACK;
use Cwrphp\Tests\Support\Fixtures;

/**
 * Ingestion of society acknowledgement files (CWR 2.1) from fixtures/cwr21. The files hold real
 * registration data and live in the private repository; the tests are skipped without it.
 *
 * ACK1 files are the first acknowledgement a society returns (status RA = registration
 * accepted, RJ = rejected, with MSG records), ACK2 files the second one, after processing,
 * carrying the society work number (status AS). The files are over ten years old and are
 * not treated as authoritative: APDAYC's trailers deviate from the specification and the
 * tests record those deviations rather than hide them.
 */
final class AckIngestionTest extends TestCase
{
	private static array $parsed = [];

	private static function parse(string $relative): Transmission
	{
		if (!isset(self::$parsed[$relative])) {
			$fi = new FileInterface();
			$fi->parseFilename(basename($relative));
			self::$parsed[$relative] = $fi->parseString(file_get_contents(Fixtures::require('cwr21/' . $relative)));
		}
		return self::$parsed[$relative];
	}

	/**
	 * @return \Cwrphp\Model\CWR21\Structure\TransactionGroup[] every transaction of every group
	 */
	private static function transactions(Transmission $T): array
	{
		$out = [];
		foreach ($T->__getStructure('Groups') as $group) {
			foreach ($group->__getStructure('TransactionGroups') as $tg) {
				$out[] = $tg;
			}
		}
		return $out;
	}

	public function testAck1FileIsParsedIntoTheCwr21Model(): void
	{
		$fi = new FileInterface();
		$fi->parseFilename('CW150024007_UN.V21');
		$this->assertSame(2.1, $fi->getVersion());
		$this->assertSame('007', $fi->getSenderSocietyCode(), 'APDAYC');
		$this->assertSame('UN', $fi->getReceiverSocietyCode(), 'Universal');
		$T = $fi->parseString(file_get_contents(Fixtures::require('cwr21/ACK1/CW150024007_UN.V21')));
		$this->assertInstanceOf(Transmission::class, $T);
		$this->assertNull($fi->getModelVersionFallback());
		$this->assertSame([], $fi->getParseErrors());

		$HDR = $T->__getRecord('HDR');
		$this->assertSame('SO', $HDR->getSenderType());
		$this->assertSame(7, $HDR->getSenderID());
		$this->assertSame('APDAYC', $HDR->getSenderName());
		$this->assertSame('20150828', $HDR->getCreationDate()->format('Ymd'));
		$this->assertFalse($HDR->hasField('Version'));
	}

	public function testAck1GroupsTransactionsAndEmbeddedRegistrations(): void
	{
		$T = self::parse('ACK1/CW150024007_UN.V21');
		$groups = $T->__getStructure('Groups');
		$this->assertCount(2, $groups, 'APDAYC acknowledges NWR and REV submissions in separate ACK groups');
		$this->assertSame(['ACK', 'ACK'], array_map(fn($g) => $g->getTransactionType(), $groups->getArrayCopy()));
		$this->assertSame('02.10', $groups[0]->__getRecord('GRH')->getVersionNumber());
		$this->assertSame(19489, $groups[0]->__getRecord('GRH')->getBatchRequest());
		$this->assertSame(82, $groups[0]->countTransactions());
		$this->assertSame(1, $groups[1]->countTransactions());

		$first = $groups[0]->__getStructure('TransactionGroups')[0]->getTransaction();
		$this->assertInstanceOf(ACK::class, $first);
		$this->assertSame('20150827', $first->getCreationDate()->format('Ymd'), 'creation date of the acknowledged file');
		$this->assertSame(13 * 3600 + 26 * 60 + 31, $first->getCreationTime(), 'creation time of the acknowledged file, in seconds');
		$this->assertSame(1, $first->field('OriginalGroupID')->getRawValue());
		$this->assertSame(0, $first->getOriginalTransactionSequenceNumber());
		$this->assertSame('NWR', $first->getOriginalTransactionType());
		$this->assertSame('A LOS 4 VIENTOS', $first->getCreationTitle());
		$this->assertSame('QK7558', $first->getSubmitterCreationNumber());
		$this->assertNull($first->getRecipientCreationNumber(), 'no society work number before processing');
		$this->assertSame('20150828', $first->getProcessingDate()->format('Ymd'));
		$this->assertSame('RA', $first->getTransactionStatus());

		$work = $first->getEmbeddedTransaction();
		$this->assertSame('NWR', $work->getRecordType());
		$this->assertSame(1, $work->getRecordSequenceNumber()->getRawValue(), 'the embedded NWR continues the ACK record numbering');
		$this->assertSame(0, $work->getTransactionSequenceNumber()->getRawValue());
		$this->assertSame('A LOS 4 VIENTOS', $work->getWorkTitle());
		$this->assertSame('QK7558', $work->getSubmitterWorkNumber());
		$this->assertSame('ES', $work->getLanguageCode());
		$this->assertGreaterThan(0, count($work->getPublishers()));
		$this->assertGreaterThan(0, count($work->getWriters()));

		$revision = $groups[1]->__getStructure('TransactionGroups')[0]->getTransaction();
		$this->assertSame('REV', $revision->getOriginalTransactionType());
		$this->assertSame(2, $revision->field('OriginalGroupID')->getRawValue());
		$this->assertSame('REV', $revision->getEmbeddedTransaction()->getRecordType());
		$this->assertSame('SUPERCREATIVA', $revision->getEmbeddedTransaction()->getWorkTitle());
	}

	public function testEveryAcknowledgementMatchesItsEmbeddedWork(): void
	{
		$T = self::parse('ACK1/CW150024007_UN.V21');
		$statuses = [];
		foreach (self::transactions($T) as $tg) {
			$ack = $tg->getTransaction();
			$work = $ack->getEmbeddedTransaction();
			$this->assertNotNull($work, 'ACK ' . $ack->getTransactionSequenceNumber()->getRawValue() . ' embeds its registration');
			$this->assertSame($ack->getOriginalTransactionType(), $work->getRecordType());
			$this->assertSame($ack->getCreationTitle(), $work->getWorkTitle());
			$this->assertSame($ack->getSubmitterCreationNumber(), $work->getSubmitterWorkNumber());
			$this->assertSame(0, $ack->countMSGRecords(), 'accepted registrations carry no messages');
			$statuses[$ack->getTransactionStatus()] = ($statuses[$ack->getTransactionStatus()] ?? 0) + 1;
			// the detail records of the embedded work are reachable from the work header
			$this->assertSame(count($tg->getDetailRecords()) - 1, count($work->getDetailRecords()) - 1 + 0, 'detail records shared between ACK transaction and embedded work');
		}
		$this->assertSame(['RA' => 83], $statuses);
	}

	public function testControlTotalsAndApdaycTrailerDeviation(): void
	{
		$T = self::parse('ACK1/CW150024007_UN.V21');
		$groups = $T->__getStructure('Groups');
		$grt = $groups[0]->__getRecord('GRT');
		$this->assertSame(82, $grt->getTransactionCount());
		$this->assertSame(1276, $grt->getRecordCount());
		$this->assertSame(1276, $groups[0]->countRecords(), 'GRH + 82 transactions + GRT');
		$this->assertSame(18, $groups[1]->__getRecord('GRT')->getRecordCount());
		$this->assertSame(18, $groups[1]->countRecords());
		$this->assertSame(1296, $T->countRecords());

		// APDAYC writes a 16-character TRL: the record count sits in the transaction count field and the record count is missing
		$trl = $T->__getRecord('TRL');
		$this->assertSame(2, $trl->getGroupCount());
		$this->assertSame(1296, $trl->getTransactionCount(), 'transaction count field holds the record count');
		$this->assertTrue($trl->field('RecordCount')->isEmpty());

		$report = (new TransmissionValidator())->validate($T, ValidationContext::forTransmission($T)->setReportUnverifiable(false));
		$ids = array_values(array_unique(array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations())));
		$this->assertContains('TRL-F2', $ids, 'transaction count does not match');
		$this->assertContains('TRL-F3', $ids, 'record count missing');
		$this->assertContains('GRH-F5', $ids, 'the ACK transaction type is used by two groups');
		$this->assertSame([], array_filter($ids, fn($id) => str_starts_with($id, 'PFX-')), 'record prefixes are consistent: ' . implode(', ', $ids));
		$this->assertSame([], array_filter($ids, fn($id) => str_starts_with($id, 'ACK-')), 'ACK records themselves are valid: ' . implode(', ', $ids));
	}

	public function testAck2CarriesTheSocietyWorkNumber(): void
	{
		$T = self::parse('ACK2/CW150024007_UN.V21.002');
		$this->assertSame(1, $T->countTransactions());
		$grh = $T->__getStructure('Groups')[0]->__getRecord('GRH');
		$this->assertSame('02.10', $grh->getVersionNumber());
		$this->assertTrue($grh->field('BatchRequest')->isEmpty(), 'second acknowledgements carry no batch request');

		$tg = self::transactions($T)[0];
		$ack = $tg->getTransaction();
		$this->assertSame('AS', $ack->getTransactionStatus(), 'accepted and processed');
		$this->assertSame('VIOLETTA', $ack->getCreationTitle());
		$this->assertSame('QN4861', $ack->getSubmitterCreationNumber());
		$this->assertSame('9233593', $ack->getRecipientCreationNumber(), 'the APDAYC work number');
		$this->assertSame('20151127', $ack->getProcessingDate()->format('Ymd'));
		$this->assertSame('20150827', $ack->getCreationDate()->format('Ymd'), 'still refers to the original submission');

		$work = $ack->getEmbeddedTransaction();
		$this->assertSame('NWR', $work->getRecordType());
		$this->assertSame('EN', $work->getLanguageCode());
		$this->assertCount(2, $work->getPublishers());
		$this->assertCount(6, $work->getWriters());
		$this->assertCount(1, $tg->getDetailRecordsOfType('SPT'));
		$this->assertCount(6, $tg->getDetailRecordsOfType('SWT'));
		$this->assertCount(6, $tg->getDetailRecordsOfType('PWR'));
		$this->assertCount(1, $tg->getDetailRecordsOfType('ORN'));
		$this->assertSame(24, $tg->countRecords(), 'ACK + NWR + 22 detail records');
		$this->assertSame(26, $T->__getStructure('Groups')[0]->__getRecord('GRT')->getRecordCount());

		foreach ($tg->getDetailRecordsOfType('PWR') as $pwr) {
			$publisher = $pwr->getReferencedPublisher();
			$this->assertNotNull($publisher);
			$this->assertSame('00624897', $publisher->getInterestedPartyNumber());
			$this->assertSame('WALT DISNEY MUSIC COMPANY', $publisher->getPublisherName());
			$this->assertSame('E', $publisher->getPublisherType());
			$this->assertSame($pwr->getWriter()->getInterestedPartyNumber(), $pwr->getWriterIPNumber());
		}
		$orn = $tg->getDetailRecordsOfType('ORN')[0];
		$this->assertSame('TEL', $orn->getIntendedPurpose());
		$this->assertSame('VIOLETTA', $orn->getProductionTitle());
		$this->assertSame('R', $orn->getBLTVR(), 'rolled up cues');
		$this->assertSame(301, strlen(rtrim($orn->getFormattedText(), "\r\n")));
	}

	public function testRejectedRegistrationsCarryMessagesThatMapToOurEdits(): void
	{
		$T = self::parse('ACK1/CW160013007_UN.V21');
		$this->assertSame(98, $T->countTransactions());
		$rejected = [];
		foreach (self::transactions($T) as $tg) {
			$ack = $tg->getTransaction();
			if ($ack->getTransactionStatus() === 'RJ') {
				$rejected[] = $tg;
			} else {
				$this->assertSame('RA', $ack->getTransactionStatus());
				$this->assertSame(0, $ack->countMSGRecords());
			}
		}
		$this->assertCount(2, $rejected);

		foreach ($rejected as $tg) {
			$ack = $tg->getTransaction();
			$this->assertSame(1, $ack->countMSGRecords());
			$messages = $tg->getDetailRecordsOfType('MSG');
			$this->assertCount(1, $messages);
			$msg = $messages[0];
			$this->assertSame($tg->getDetailRecords()[0], $msg, 'the MSG precedes the record it refers to');
			$this->assertSame(1, $msg->getRecordSequenceNumber()->getRawValue());
			$this->assertSame(2, $ack->getEmbeddedTransaction()->getRecordSequenceNumber()->getRawValue());
			$this->assertSame('T', $msg->getMessageType(), 'transaction rejected');
			$this->assertSame('NWR', $msg->getOriginalRecordType());
			$this->assertSame('T', $msg->getMessageLevel());
			$this->assertSame('011', $msg->getValidationNumber(), 'NWR transaction level validation 11');
			$this->assertStringStartsWith('TOTAL OF ALL PUBLISHERS AND WRITERS OWNERSHIP SHARES', $msg->getMessageText());
			$this->assertTrue($msg->getOriginalRecordSequenceNumber() > 0);

			// The message points at NWR transaction level edit 11, which exists in our 2.1 edit set under the same number.
			$work = $ack->getEmbeddedTransaction();
			$edits = array_map(fn($e) => $e->getNumber(), $work->transactionEdits());
			$this->assertContains((string) (int) $msg->getValidationNumber(), $edits, 'the society message refers to an edit we implement');

			// APDAYC applied edit 11 without the 0.06% tolerance the specification grants: the shares of these
			// works total 99.99% for one right. Our validator follows the specification and lets them pass.
			$report = (new TransmissionValidator())->validateTransaction($tg, ValidationContext::forTransmission($T)->setReportUnverifiable(false));
			$ids = array_map(fn($v) => $v->getEdit()->getId(), $report->getViolations());
			$this->assertNotContains('NWR-T11', $ids);
			$parties = array_merge($work->getPublishers(), $work->getWriters());
			$offByRounding = false;
			foreach (['getPROwnershipShare', 'getMROwnershipShare', 'getSROwnershipShare'] as $getter) {
				$total = Shares::sum($parties, $getter);
				$this->assertTrue($total === 0 || Shares::equalsWithinTolerance($total, Shares::FULL), $getter . ' totals ' . $total);
				$offByRounding = $offByRounding || ($total !== 0 && $total !== Shares::FULL);
			}
			$this->assertTrue($offByRounding, 'the rejected work has a right whose shares do not add up exactly');
		}
	}

	public function testSecondAcknowledgementAfterRejectionsListsOnlyAcceptedWorks(): void
	{
		$T = self::parse('ACK2/CW160013007_UN.V21.002');
		$acks = array_map(fn($tg) => $tg->getTransaction(), self::transactions($T));
		$this->assertCount(12, $acks);
		foreach ($acks as $ack) {
			$this->assertSame('AS', $ack->getTransactionStatus());
			$this->assertMatchesRegularExpression('/^\d{7}$/', (string) $ack->getRecipientCreationNumber());
			$this->assertSame('20160421', $ack->getProcessingDate()->format('Ymd'));
			$this->assertSame('20160412', $ack->getCreationDate()->format('Ymd'));
			$this->assertNotNull($ack->getEmbeddedTransaction());
		}
	}

	public function testMesamAcknowledgementWithCurrencyTrailers(): void
	{
		$T = self::parse('CW160029117_UN.V21');
		$HDR = $T->__getRecord('HDR');
		$this->assertSame('SO', $HDR->getSenderType());
		$this->assertSame(117, $HDR->getSenderID());
		$this->assertSame('MESAM', $HDR->getSenderName());

		$groups = $T->__getStructure('Groups');
		$this->assertCount(2, $groups);
		$this->assertSame(4, $groups[0]->countTransactions());
		$this->assertSame(2, $groups[1]->countTransactions());
		$this->assertSame('CHF', $groups[0]->__getRecord('GRT')->getCurrencyIndicator(), 'MESAM fills the EDI currency fields the CWR ignores');
		$this->assertSame(0, $groups[0]->__getRecord('GRT')->getTotalMonetaryValue());

		$trl = $T->__getRecord('TRL');
		$this->assertSame([2, 6, 123], [$trl->getGroupCount(), $trl->getTransactionCount(), $trl->getRecordCount()]);
		$this->assertSame(123, $T->countRecords());

		$first = $groups[0]->__getStructure('TransactionGroups')[0]->getTransaction();
		$this->assertSame('PUNK CLUB', $first->getCreationTitle());
		$this->assertSame('T0710203705', $first->getEmbeddedTransaction()->getISWC(), 'the society returns the ISWC it assigned');
		$this->assertSame('REV', $groups[1]->__getStructure('TransactionGroups')[0]->getTransaction()->getEmbeddedTransaction()->getRecordType());
	}
}
