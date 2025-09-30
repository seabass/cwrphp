<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class RecordType extends \Cwrphp\Model\BaseLookupTable
{
	public function __construct()
	{
		parent::__construct();

		$this->setData([
			'HDR' => 'TransmissionHeader',
			'GRH' => 'GroupHeader',
			'GRT' => 'GroupTrailer',
			'TRL' => 'TransmissionTrailer',
			'AGR' => 'AgreementSupportingWorkRegistration',
			'NWR' => 'NewWorkRegistration',
			'REV' => 'RevisedRegistration',
			'ISW' => 'NotificationOfIswcAssignToAWork',
			'EXC' => 'ExistingWorkWhichIsInConflictWithAWorkRegistration',
			'ACK' => 'AcknowledgementOfTransaction',
			'TER' => 'TerritoryInAgreement',
			'IPA' => 'InterestedPartyOfAgreement',
			'NPA' => 'NonRomanAlphabetAgreementPartyName',
			'SPU' => 'PublisherControlledBySubmitter',
			'OPU' => 'OtherPublisher',
			'NPN' => 'NonRomanAlphabetPublisherName',
			'SPT' => 'PublisherTerritoryOfControl',
			'OPT' => 'PublisherNonControlledCollection',
			'SWR' => 'WriterControlledBySubmitter',
			'OWR' => 'OtherWriter',
			'NWN' => 'NonRomanAlphabetWriterName',
			'SWT' => 'WriterTerritoryOfControl',
			'OWT' => 'OtherWriterCollection',
			'PWR' => 'PublisherForWriter',
			'ALT' => 'AlternateTitle',
			'NAT' => 'NonRomanAlphabetTitle',
			'EWT' => 'EntireWorkTitleforExcerpts',
			'VER' => 'OriginalWorkTitleForVersions',
			'PER' => 'PerformingArtist',
			'NPR' => 'PerformanceDataInNonromanAlphabet',
			'REC' => 'RecordingDetail',
			'ORN' => 'WorkOrigin',
			'INS' => 'InstrumentationSummary',
			'IND' => 'InstrumentationDetail',
			'COM' => 'Component',
			'MSG' => 'Message',
			'NET' => 'NonRomanAlphabetEntireWorkTitleForExcerpts',
			'NCT' => 'NonRomanAlphabetTitleforComponents',
			'NVT' => 'NonRomanAlphabetOriginalTitleForVersion',
			'NOW' => 'NonRomanAlphabetOtherWriterName',
			'ARI' => 'AdditionalRelatedInformation',
			'XRF' => 'WorkIdCrossReference',
		]);
	}
}
