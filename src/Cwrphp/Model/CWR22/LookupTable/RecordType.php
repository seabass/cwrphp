<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\LookupTable;

use Cwrphp\Root;
use Cwrphp\LookupTable;

class RecordType extends BaseLookupTable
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
			'ISW' => 'NotificationofISWCassigntoawork',
			'EXC' => 'ExistingworkwhichisinConflictwithaWorkRegistration',
			'ACK' => 'AcknowledgementofTransaction',
			'TER' => 'TerritoryinAgreement',
			'IPA' => 'InterestedPartyofAgreement',
			'NPA' => 'NonRomanAlphabetAgreementPartyName',
			'SPU' => 'PublisherControlledBySubmitter',
			'OPU' => 'OtherPublisher',
			'NPN' => 'NonRomanAlphabetPublisherName',
			'SPT' => 'PublisherTerritoryofControl',
			'OPT' => 'PublisherNonControlledCollection',
			'SWR' => 'WriterControlledBySubmitter',
			'OWR' => 'OtherWriter',
			'NWN' => 'NonRomanAlphabetWriterName',
			'SWT' => 'WriterTerritoryofControl',
			'OWT' => 'OtherWriterCollection',
			'PWR' => 'PublisherForWriter',
			'ALT' => 'AlternateTitle',
			'NAT' => 'NonRomanAlphabetTitle',
			'EWT' => 'EntireWorkTitleforExcerpts',
			'VER' => 'OriginalWorkTitleforVersions',
			'PER' => 'PerformingArtist',
			'NPR' => 'PerformanceDatainnonromanalphabet',
			'REC' => 'RecordingDetail',
			'ORN' => 'WorkOrigin',
			'INS' => 'InstrumentationSummary',
			'IND' => 'InstrumentationDetail',
			'COM' => 'Component',
			'MSG' => 'Message',
			'NET' => 'NonRomanAlphabetEntireWorkTitleforExcerpts',
			'NCT' => 'NonRomanAlphabetTitleforComponents',
			'NVT' => 'NonRomanAlphabetOriginalTitleforVersion',
			'NOW' => 'NonRomanAlphabetOtherWriterName',
			'ARI' => 'AdditionalRelatedInformation',
			'XRF' => 'WorkIDCrossReference',
		]);
	}
}
