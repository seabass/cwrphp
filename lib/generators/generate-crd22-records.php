<?php

/**
 * Generates the CRD 2.2 Rev0 transaction header and detail record classes
 * (src/Cwrphp/Model/CRD22/Record/{TransactionHeaderRecord,DetailRecord}) from the record
 * format tables of CRD17-0138 (Common Royalty Distribution: EDI format specifications
 * Version 2.2, Revision 0).
 *
 *   php lib/generators/generate-crd22-records.php            # writes missing classes only
 *   php lib/generators/generate-crd22-records.php --force    # overwrites existing classes
 *   php lib/generators/generate-crd22-records.php --dry-run
 *
 * The generated classes are the starting point; validation edits and helpers are added by
 * hand afterwards, so re-running without --force never overwrites an existing class.
 *
 * Deliberate deviations from the printed types (all keep the printed position and size):
 *   MIP-11 National administrator number  N -> A  (an interested party number, alphanumeric everywhere else)
 *   FEO-18 ISWC                           N -> A  (ISWCs start with "T"; CRD 3.0 corrected the type)
 *   SPW-5  ISWC                           N -> A  (same)
 *   UPA-7  Original reference identifier  N -> A  (reference identifiers are alphanumeric in every layout)
 */

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$out = $root . '/src/Cwrphp/Model/CRD22/Record';
$force = in_array('--force', $argv, true);
$dryRun = in_array('--dry-run', $argv, true);

const A = 'A';
const N = 'N';
const D = 'D';
const T = 'T';
const B = 'B';
const L = 'L';
const M = 'M';
const O = 'O';
const C = 'C';

const AMOUNT = 'amount';
const PERCENTAGE = 'percentage';

// Shared TIS territory code: numeric lookup
$tis = ['LookupTable' => 'Tis', 'LookupNumeric' => true];
$society = ['LookupTable' => 'SocietyCode', 'LookupNumeric' => true];
$category = ['LookupTable' => 'DistributionCategory', 'LookupNumeric' => true];
$currency = ['LookupTable' => 'Currency'];
$rightCategory = ['LookupTable' => 'TypeOfRightCategory'];

/*
 * [key, name, start, size, type, requirement, description, extras]
 * extras: LookupTable, LookupNumeric, Decimals, DefaultValue
 */
$layouts = [

	// ---------------------------------------------------------------- SDN transaction
	'SDN' => [
		'kind' => 'header',
		'title' => 'Society Distribution Notification Transaction Header',
		'section' => '4.3',
		'details' => ['CCR', 'TDI', 'ESI', 'IPI', 'API', 'RPI'],
		'fields' => [
			['RemittingSocietyDistributionIdentifier', 'Remitting society distribution identifier', 20, 10, A, M, 'Unique identifier for this distribution, allocated by the remitting society.'],
			['TypeOfRightCategory', 'Type of right category', 30, 3, L, M, 'A code representing the right category for which royalties are being reported in this file: PER (performing), MEC (mechanical), BOT (both), SYN (synchronisation).', $rightCategory],
			['AccountingPeriodStart', 'Accounting period start', 33, 8, D, M, 'Start date of the period being accounted by this distribution.'],
			['AccountingPeriodEnd', 'Accounting period end', 41, 8, D, M, 'End date of the period being accounted by this distribution.'],
			['RecipientCode', 'Recipient Society / Publisher code', 49, 11, N, M, 'Society number, or publisher IP Name Number.'],
			['NameOfRecipient', 'Name of recipient', 60, 45, A, M, 'Name of receiving society, or name of receiving publisher.'],
			['BankPaymentDate', 'Bank payment date', 105, 8, D, O, 'Date upon which transfer of payment remittance to the recipient was started. (Zero if not applicable.)'],
			['AmountDecimalPlaces', 'Amount decimal places', 113, 1, N, M, 'Number of decimal places used in amount fields in the file. Must be 0, 2 or 4.', ['DefaultValue' => 2]],
			['PercentageDecimalPlaces', 'Percentage decimal places', 114, 1, N, M, 'Number of decimal places used in percentages, such as ownership, royalty rates, and other calculation fields. Must be 2 or 4.', ['DefaultValue' => 2]],
			['VersionNumber', 'Version number', 115, 5, A, M, 'CIS version number of the submitted file\'s data records. For CRD 2.2 Rev0 the value is "0220".', ['DefaultValue' => '0220']],
			['RemittanceCurrency', 'Remittance currency', 120, 3, L, M, 'Code identifying the currency of the remittance made to the recipient for this distribution (ISO 4217).', $currency],
		],
	],
	'CCR' => [
		'kind' => 'detail', 'header' => 'SDN',
		'title' => 'Currency Conversion Rate Detail Record',
		'section' => '4.4',
		'fields' => [
			['CurrencyCode', 'Currency code', 20, 3, L, M, 'Currency code (ISO 4217) of royalty amounts that differ from the currency of remittance (SDN-14).', $currency],
			['Rate', 'Rate', 23, 12, N, M, 'The conversion rate, expressed as a factor with 6 decimal places, that was used to convert royalties in the (CCR-4) currency to the currency of remittance (SDN-14).', ['Decimals' => 6]],
		],
	],
	'TDI' => [
		'kind' => 'detail', 'header' => 'SDN',
		'title' => 'Territory-Specific Distribution Information Detail Record',
		'section' => '4.5',
		'fields' => [
			['AttributeName', 'Attribute name', 20, 24, A, M, 'Name of the attribute, as agreed between the exchanging parties.'],
			['AttributeValue', 'Attribute value', 44, 468, A, M, 'Value of the named attribute.'],
		],
	],
	'ESI' => [
		'kind' => 'detail', 'header' => 'SDN',
		'title' => 'Exploitation Source Information Detail Record',
		'section' => '4.6',
		'fields' => [
			['ExploitationSourceIdentifier', 'Exploitation source identifier', 20, 20, A, M, 'Unique identifier assigned to the source by the remitting society (internal number).'],
			['ExploitationSourceName', 'Exploitation source name', 40, 30, A, M, 'Name of the source (client), which may be a broadcaster, a broadcast channel, a record label, concert, venue, etc.'],
			['ExploitationSourceType', 'Exploitation source type', 70, 2, L, M, 'Type of source; refer to Exploitation Source Type table.', ['LookupTable' => 'ExploitationSourceType']],
			['ExploitationTerritoryCode', 'Exploitation territory code', 72, 4, L, M, 'TIS code of the territory of performance, sale or use.', $tis],
			['ExploitationTerritoryCodeValidFromDate', 'Exploitation territory code valid from date', 76, 8, D, O, 'Valid from date of the exploitation territory code.'],
			['ExploitationTerritoryAbbreviatedName', 'Exploitation territory abbreviated name', 84, 20, A, M, 'TIS abbreviated name of the exploitation territory code.'],
			['ExploitationTerritoryAbbreviatedNameValidFromDate', 'Exploitation territory abbreviated name valid from date', 104, 8, D, O, 'Valid from date of the exploitation territory abbreviated name.'],
		],
	],
	'IPI' => [
		'kind' => 'detail', 'header' => 'SDN',
		'title' => 'Interested Party Information Detail Record',
		'section' => '4.7',
		'fields' => [
			['InterestedPartyNumber', 'Interested Party number', 20, 11, A, M, 'Unique identifier assigned to the interested party by the remitting society; this may or may not be the interested party\'s IP-NAME-NUMBER.'],
			['GenericTypeOfIP', 'Generic type of IP', 31, 1, A, M, 'Type of interested party: C = creator, P = publisher.'],
			['IPNameNumber', 'IP-NAME-NUMBER', 32, 11, N, M, 'Number of the interested party\'s "name" record in the IPI database; zeroes permitted.'],
			['IPName', 'IP name', 43, 90, A, M, 'Name of the interested party (company name, or surname for a person).'],
			['IPFirstName', 'IP first name', 133, 45, A, O, 'First name of the interested party (natural persons only).'],
		],
	],
	'API' => [
		'kind' => 'detail', 'header' => 'SDN',
		'title' => 'Audio-Visual Program Information Detail Record',
		'section' => '4.8',
		'fields' => [
			['SocietyAVWorkIdentifier', 'Society AV work identifier', 20, 15, A, M, 'Unique identifier assigned to the audiovisual work by the remitting society.'],
			['Filler', 'Filler', 35, 16, A, O, 'Filler (previously ISAN, but insufficient in size).'],
			['AVIndexNumber', 'AV Index Number', 51, 15, A, O, 'International identifier of the AV work; this is a valid code in the CIS AV index.'],
			['Type', 'Type', 66, 3, A, O, 'Type of audiovisual work; a value defined in the "AV Type" table of ISAVI-0059R4.'],
			['AVWorkCategory', 'AV Work Category', 69, 1, A, M, 'Code indicating the generic type of program category: "S" for an audiovisual work that is an episodic part of a series, or "F" for a film or any other single work.'],
			['AVWorkTitle', 'AV Work Title', 70, 60, A, C, 'Original title of the audiovisual work (program) or series as allocated by the creator(s) of the program.'],
			['LocalAVWorkTitle', 'Local AV work title', 130, 60, A, C, 'Local title of the audiovisual work (program) or series as assigned by the remitting society.'],
			['OriginalEpisodeTitle', 'Original episode title', 190, 60, A, C, 'Name given to this episode (in a series) by the producer.'],
			['LocalEpisodeTitle', 'Local episode title', 250, 60, A, C, 'Name given to this episode (in a series) by the remitting society.'],
			['OriginalEpisodeNumber', 'Original episode number', 310, 20, A, O, 'Identifier allocated to this episode by the producer.'],
			['LocalEpisodeNumber', 'Local episode number', 330, 15, A, O, 'Identifier assigned to this episode by the remitting society.'],
			['ProducerName', 'Producer name', 345, 45, A, O, 'Name of the producer of the audiovisual work (program).'],
			['DirectorName', 'Director name', 390, 45, A, O, 'Name of the director of the audiovisual work (program).'],
			['ActorName', 'Actor name', 435, 45, A, O, 'Name of the principal actor(s). If more than one, separate each with a "/" slash.'],
			['TotalDuration', 'Total duration', 480, 6, T, O, 'Total duration of the audiovisual work (program), expressed in hours, minutes and seconds. Zero if omitted.'],
			['MusicDuration', 'Music duration', 486, 6, T, O, 'Total duration of music contained in the audiovisual work (program). Zero if omitted.'],
			['ProtectedMusicDuration', 'Protected music duration', 492, 6, T, O, 'Total duration of society-represented music in the audiovisual work (program). Zero if omitted.'],
			['CountryOfOriginTerritoryCode', 'Country of origin territory code', 498, 4, L, O, 'TIS code for the country (or country group) in which the audiovisual work (program) was produced.', $tis],
			['CountryOfOriginTerritoryCodeValidFromDate', 'Country of origin territory code valid from date', 502, 8, D, O, 'Valid from date of country of origin territory code.'],
			['CountryOfOriginTerritoryAbbreviatedName', 'Country of origin territory abbreviated name', 510, 20, A, O, 'TIS abbreviated name of the country of origin territory code.'],
			['CountryOfOriginTerritoryAbbreviatedNameValidFromDate', 'Country of origin territory abbreviated name valid from date', 530, 8, D, O, 'Valid from date of the country of origin territory abbreviated name.'],
			['YearOfProduction', 'Year of production', 538, 4, N, O, 'The year in which the audiovisual work (program) was produced.'],
			['ISANIdentifier', 'ISAN identifier', 542, 26, A, O, 'International Standard Audiovisual Number.'],
		],
	],
	'RPI' => [
		'kind' => 'detail', 'header' => 'SDN',
		'title' => 'Recorded Product Information Detail Record',
		'section' => '4.9',
		'fields' => [
			['RecordedProductIdentifier', 'Recorded product identifier', 20, 20, A, M, 'Unique identifier assigned to the recorded product by the society; may be identical to either the EAN/UPC code or manufacturer\'s catalogue number.'],
			['EANUPCCode', 'EAN/UPC code', 40, 13, N, O, 'Bar code value of product\'s European Article Number or Universal Product Code.'],
			['ProductCatalogueNumber', 'Product catalogue number', 53, 18, A, M, 'Catalogue number assigned to the product by the manufacturer.'],
			['SoundCarrierType', 'Sound carrier type', 71, 3, A, O, 'BIEM standard sound carrier type code.'],
			['SoundCarrierTitle', 'Sound carrier title', 74, 60, A, M, 'Title of the sound carrier which includes this work.'],
			['SoundCarrierCountryOfOriginTerritoryCode', 'Sound carrier country of origin territory code', 134, 4, L, O, 'TIS code of the country in which the sound carrier was compiled/recorded.', $tis],
			['SoundCarrierCountryOfOriginTerritoryCodeValidFromDate', 'Sound carrier country of origin territory code valid from date', 138, 8, D, C, 'Valid from date of the sound carrier country of origin territory code.'],
			['SoundCarrierCountryOfOriginTerritoryAbbreviatedName', 'Sound carrier country of origin territory abbreviated name', 146, 20, A, C, 'TIS abbreviated name of the sound carrier country of origin territory code.'],
			['SoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate', 'Sound carrier country of origin territory abbreviated name valid from date', 166, 8, D, C, 'Valid from date of the sound carrier country of origin territory abbreviated name.'],
			['Filler', 'Filler', 174, 40, N, O, 'Filler (previously contained track information).'],
			['ProductTracks', 'Product tracks', 214, 6, N, O, 'Total number of tracks in the product.'],
			['PackQuantity', 'Pack quantity', 220, 6, N, O, 'Number of items/sides in a multi-item set (e.g. CDs, sides, cassettes).'],
			['ItemTracks', 'Item tracks', 226, 6, N, O, 'Number of tracks in the item/side containing the reported works.'],
			['TrackProrateBasis', 'Track prorate basis', 232, 1, A, O, 'Encoded basis of prorating royalties: "T" = by track, "D" = by duration, "S" = by item/side.'],
			['ProductTotalDuration', 'Product total duration', 233, 6, T, O, 'Total duration of the product, including musical and non-musical works, expressed in hours, minutes and seconds.'],
			['ProductMusicDuration', 'Product music duration', 239, 6, T, O, 'Total duration of the musical works in the product expressed in hours, minutes and seconds.'],
			['ReleaseDate', 'Release date', 245, 8, D, O, 'Date when the product was released for sale.'],
		],
	],

	// ---------------------------------------------------------------- MWN transaction
	'MWN' => [
		'kind' => 'header',
		'title' => 'Musical Work Notification Transaction Header',
		'section' => '5.1',
		'details' => ['OIP', 'MDS', 'MDR', 'MDT', 'MIP', 'ICC', 'ADJ', 'FEO', 'WEP', 'WEA', 'WER', 'WBI', 'WUI'],
		'fields' => [
			['SocietyWorkIdentifier', 'Society work identifier', 20, 14, A, M, 'Unique identifier assigned to the work by the remitting society.'],
			['OriginalWorkTitle', 'Original work title', 34, 60, A, M, 'Title of the work as registered by the creator.'],
			['LocalWorkTitle', 'Local work title', 94, 60, A, O, 'Title of a local version of the work if the local version has been used, otherwise blank.'],
			['ISWC', 'ISWC', 154, 11, A, O, 'International Standard Work Code assigned to the work.'],
			['CompositeWorkIndicator', 'Composite work indicator', 165, 1, N, O, 'Indicates a single (= 1) or composite (= 2) work that is part of another work containing multiple works but not as samples; "Single" is assumed if absent.'],
			['CompositeWorkIdentifier', 'Composite work identifier', 166, 14, A, C, 'Unique identifier of the composite work.'],
			['CompositeWorkTitle', 'Composite work title', 180, 60, A, C, 'Title of the composite work.'],
			['WorkPercentageOfComposite', 'Work percentage of composite', 240, 8, N, O, 'Should be provided where possible if composite work indicator is 2; percentage by duration of the work within the composite work.', ['Decimals' => PERCENTAGE]],
			['InstrumentalOrVocalUse', 'Instrumental or vocal use', 248, 1, A, O, 'Code indicating whether the performed version is instrumental or vocal: I = instrumental, V = vocal, U = unknown.'],
			['MusicalWorkDistributionCategory', 'Musical work distribution category (genre)', 249, 3, L, O, 'Musical work distribution category (genre) of the work.', ['LookupTable' => 'MusicWorkDistributionCategory']],
			['OpusNumber', 'Opus number', 252, 25, A, O, 'Opus number of the work.'],
			['SongCodeOfPublisher', 'Song code of publisher', 277, 14, A, O, 'Publisher song code submitted when registered; meaningful only when the recipient is the registering publisher.'],
		],
	],
	'OIP' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Other Interested Party Detail Record',
		'section' => '5.2',
		'fields' => [
			['OtherIPName', 'Other IP name', 20, 90, A, M, 'Name of the interested party.'],
			['OtherIPFirstName', 'Other IP first name', 110, 45, A, O, 'First name of the interested party.'],
			['OtherIPDescription', 'Other IP description', 155, 45, A, M, 'Textual description of the OIP interest in the work; for example "Conductor", "Solo Pianist", "Record Label".'],
		],
	],
	'MDS' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Musical Work Distribution Status Detail Record',
		'section' => '5.3',
		'fields' => [
			['MDSIdentifier', 'MDS Identifier', 20, 3, N, M, 'MDS (Musical Work Distribution Status) identifier within the musical work. First MDS receives 1 and is incremented by 1 for each following MDS record within a MWN transaction.'],
			['TypeOfShareStructure', 'Type of share structure', 23, 1, N, M, 'Indicates the presence of interested party records in the musical work: 1 = all right owners are individually identified, 2 = some, but not all, right owners are individually identified, 0 = unknown.'],
			['PaymentRuleIndicator', 'Payment rule indicator', 24, 1, A, O, 'Used to indicate which (if any) CISAC Rule was invoked for this payment to this sharer. W = Warsaw, R = Rome, or blank.'],
			['WorkStatusStartDate', 'Work Status start date', 25, 8, D, O, 'Date this distribution work status is valid from for the specified territories and rights; empty if earlier than the start of the distribution period as per SDN-6.'],
			['WorkStatusEndDate', 'Work Status end date', 33, 8, D, O, 'Date this distribution work status is valid till for the specified territories and rights; empty if later than the end of the distribution period as per SDN-7.'],
		],
	],
	'MDR' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Musical Work Distribution Status Right Detail Record',
		'section' => '5.4',
		'fields' => [
			['RightCode', 'Right Code', 20, 2, L, M, 'Right code of the single right as defined in the IPI System.', ['LookupTable' => 'IpiRightCode']],
			['TypeOfRightCategory', 'Type of right category', 22, 3, L, C, 'A code representing the right category to which the right code MDR-4 refers. Must be present if SDN-5 is "BOT".', $rightCategory],
		],
	],
	'MDT' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Musical Work Distribution Status Territory Detail Record',
		'section' => '5.5',
		'fields' => [
			['InterestTerritoryTISN', 'Interest territory TISN', 20, 4, L, M, 'TIS code of the territory of interest of the related Work Distribution Status.', $tis],
			['InterestTerritoryTISNValidFromDate', 'Interest territory TISN valid from date', 24, 8, D, O, 'Valid from date of the interest territory code.'],
			['InterestTerritoryTISAN', 'Interest territory TISAN', 32, 20, A, M, 'TIS abbreviated name of the interest territory code.'],
			['InterestTerritoryTISANValidFromDate', 'Interest territory TISAN valid from date', 52, 8, D, O, 'Valid from date of the interest territory abbreviated name.'],
			['IncludeExclude', 'Include/exclude', 60, 1, A, O, 'Indication to include ("+") the reported territory, or exclude ("-") it from an included territory group; if omitted, a plus is assumed.'],
		],
	],
	'MIP' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Musical Work Interested Party Detail Record',
		'section' => '5.6',
		'fields' => [
			['InterestedPartyNumber', 'Interested Party number', 20, 11, A, M, 'Unique identifier assigned to the interested party by the remitting society (IPI-4); this may or may not be the interested party\'s IP-NAME-NUMBER.'],
			['IPSociety', 'IP Society', 31, 3, L, M, 'CISAC code of the society that the remitting society believes this interested party is affiliated with.', $society],
			['IPRole', 'IP role', 34, 2, A, M, 'Interested party\'s role in the musical work (Works IP Role table of ISAVI-0059R4).'],
			['ShareNumerator', 'Share numerator', 36, 5, N, C, 'Share numerator.'],
			['ShareDenominator', 'Share denominator', 41, 5, N, C, 'Share denominator.'],
			['SharePercentage', 'Share percentage', 46, 8, N, C, 'Share as a percentage.', ['Decimals' => PERCENTAGE]],
			['NationalAgreementNumber', 'National agreement number', 54, 14, A, O, 'Unique identifier assigned to the agreement by the remitting society under which this interested party (sharer) has acquired rights to this work.'],
			['NationalAdministratorNumber', 'National administrator number', 68, 11, A, O, 'Unique identifier assigned to the administrator by the remitting society (an interested party number, IPI-4).'],
			['ContractIndicator', 'Contract indicator', 79, 1, A, O, 'Indication of a contractual arrangement. Where an interested party (right owner) is represented by another interested party in the same work, the parties will have the same contract indicator value.'],
		],
	],
	'ICC' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Interested Party Categorized Contingency Payments Detail Record',
		'section' => '5.7',
		'fields' => [
			['ReferenceIdentifier', 'Reference identifier', 20, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['ExploitationSourceIdentifier', 'Exploitation source identifier', 35, 20, A, C, 'Identifier assigned to the source by the remitting society (ESI-4).'],
			['Currency', 'Currency', 55, 3, L, M, 'Code identifying the currency of the reported contingency payment amounts.', $currency],
			['SourceSocietyContingencyAmount', 'Source society contingency amount', 58, 12, N, O, 'Amount paid by source collection society for extraordinary situations.', ['Decimals' => AMOUNT]],
			['SourceSocietyContingencyAmountSign', 'Source society contingency amount sign', 70, 1, A, C, 'Sign of the preceding amount ("+" or "-").'],
			['RemittingSocietyContingencyAmount', 'Remitting society contingency amount', 71, 12, N, O, 'Amount paid by remitting collection society for extraordinary situations.', ['Decimals' => AMOUNT]],
			['RemittingSocietyContingencyAmountSign', 'Remitting society contingency amount sign', 83, 1, A, C, 'Sign of the preceding amount ("+" or "-").'],
			['ContingencyRate', 'Contingency rate', 84, 8, N, O, 'Percentage rate used to calculate the contingency.', ['Decimals' => PERCENTAGE]],
			['DistributionCategory', 'Distribution category (type)', 92, 2, L, O, 'Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).', $category],
			['InterestedPartyNumber', 'Interested Party number', 94, 11, A, M, 'Unique identifier assigned to the interested party by the remitting society (IPI-4).'],
		],
	],
	'ADJ' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Adjustment Detail Record',
		'section' => '5.8',
		'fields' => [
			['ReferenceIdentifier', 'Reference identifier', 20, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['OriginalReferenceIdentifier', 'Original reference identifier', 35, 15, A, M, 'Reference identifier of the original transaction being corrected; a single zero ("0") when not available.'],
			['OriginalDistributionIdentifier', 'Original distribution identifier', 50, 10, A, C, 'Distribution identifier of the original payment. Mandatory for debits.'],
			['OriginalInterestedPartyNumber', 'Original interested party number', 60, 11, A, O, 'Unique identifier of the interested party (right owner) as previously reported by the submitter.'],
			['OriginalIPName', 'Original IP name', 71, 90, A, O, 'Name of the interested party as previously reported by the submitter.'],
			['OriginalIPFirstName', 'Original IP first name', 161, 45, A, O, 'First name of the interested party as previously reported by the submitter.'],
			['IncorrectShareNumerator', 'Incorrect share numerator', 206, 5, N, O, 'Numerator of the incorrectly reported share.'],
			['IncorrectShareDenominator', 'Incorrect share denominator', 211, 5, N, O, 'Denominator of the incorrectly reported share.'],
			['IncorrectSharePercentage', 'Incorrect share percentage', 216, 8, N, O, 'Percentage of the incorrectly reported share.', ['Decimals' => PERCENTAGE]],
			['CorrectShareNumerator', 'Correct share numerator', 224, 5, N, C, 'Numerator of the correct share.'],
			['CorrectShareDenominator', 'Correct share denominator', 229, 5, N, C, 'Denominator of the correct share.'],
			['CorrectSharePercentage', 'Correct share percentage', 234, 8, N, C, 'Percentage of the correct share.', ['Decimals' => PERCENTAGE]],
			['AdjustmentReasonCode', 'Adjustment reason code', 242, 2, L, M, 'Code indicating the reason for the adjustment (Adjustment Reason table).', ['LookupTable' => 'AdjustmentReason', 'LookupNumeric' => true]],
			['AdjustmentReasonCommentary', 'Adjustment reason commentary', 244, 80, A, O, 'Additional comments relating to the reason for the adjustment.'],
			['AdjustmentReferenceNumber', 'Adjustment reference number', 324, 30, A, M, 'A number or code assigned to the adjustment by the submitter to be used in all subsequent communication regarding the adjustment.'],
			['AdjustmentAmount', 'Adjustment amount', 354, 12, N, M, 'Amount of the adjustment.', ['Decimals' => AMOUNT]],
			['AdjustmentAmountSign', 'Adjustment amount sign', 366, 1, A, M, 'Sign of the adjustment amount: "+" (positive) for a credit, or "-" (negative) for a debit.'],
			['OriginalDistributionCategoryType', 'Original distribution category type', 367, 2, L, C, 'Source of use generating royalties in the original distribution data (for adjustments to "E", "F" or "M" file payments).', $category],
			['OriginalContainerIdentifier', 'Original container identifier', 369, 20, A, O, 'The recorded product (RPI) or audio-visual program (API) identifier.'],
			['AdjustmentCurrency', 'Adjustment currency', 389, 3, L, O, 'The currency code of the adjustment amount. If omitted the SDN currency is assumed.', $currency],
		],
	],
	'FEO' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Fees in Error Notification to Original Society Detail Record',
		'section' => '5.9',
		'fields' => [
			['ReferenceIdentifier', 'Reference identifier', 20, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['DistributionCategoryType', 'Distribution Category Type', 35, 2, L, M, 'Source of use generating royalties, e.g. radio, TV, cinema, sound carriers.', $category],
			['FeeInErrorReasonCode', 'Fee in Error reason code', 37, 3, L, O, 'Code representing the reason for the fee in error by the submitter of the report (Receiving Society) to the Original Society (Returned Royalty Reason table).', ['LookupTable' => 'ReturnedRoyaltyReason']],
			['TypeOfRightCategory', 'Type of right category', 40, 3, L, M, 'The type of right associated with the original payment: PER, MEC, BOT or SYN.', $rightCategory],
			['OriginalReferenceIdentifier', 'Original reference identifier', 43, 15, A, O, 'Reference identifier of the original transaction detail record from the Original Society that caused this Fee in Error.'],
			['OriginalDistributionIdentifier', 'Original distribution identifier', 58, 10, A, M, 'Identifier of the Original Society\'s distribution that remitted the payment.'],
			['OriginalAdjustmentIndicator', 'Original adjustment indicator', 68, 1, B, M, 'Indicates whether the Original Society\'s original payment was the result of an adjustment.'],
			['FullShareIndicator', 'Full share indicator', 69, 1, B, M, 'Indicates whether the full share is being returned.'],
			['OriginalAmount', 'Original amount', 70, 12, N, C, 'Amount received in the original payment from the Original Society. Required if full share is being returned.', ['Decimals' => AMOUNT]],
			['OriginalAmountSign', 'Original amount sign', 82, 1, A, C, 'Sign of the preceding amount ("+" or "-"). Required if the original amount is populated.'],
			['FeeInErrorAmount', 'Fee in Error amount', 83, 12, N, M, 'Amount received from the Original Society that was in error.', ['Decimals' => AMOUNT]],
			['FeeInErrorAmountSign', 'Fee in Error amount sign', 95, 1, A, M, 'Sign of the preceding amount ("+" or "-").'],
			['OriginalSocietyWorkIdentifier', 'Original society work identifier', 96, 14, A, M, 'Identifier of the musical work as allocated by the Original Society as originally reported.'],
			['OriginalWorkTitle', 'Original work title', 110, 60, A, M, 'Title of the musical work as originally reported.'],
			['ISWC', 'ISWC', 170, 13, A, O, 'ISWC number of the resolved work.'],
			['ISRC', 'ISRC', 183, 12, A, O, 'ISRC number of the resolved work.'],
			['OriginalSocietyAVWorkIdentifier', 'Original society AV work identifier', 195, 15, A, O, 'Unique identifier assigned to the audiovisual work by the Original Society and as originally reported.'],
			['OriginalAVWorkTitle', 'Original AV work title', 210, 60, A, O, 'Title of the audiovisual work as originally reported by the Original Society.'],
			['OriginalInterestedPartyNumber', 'Original interested party number', 270, 11, A, M, 'Unique identifier assigned to the interested party (right owner) by the Original Society as originally reported.'],
			['OriginalIPName', 'Original IP name', 281, 90, A, M, 'Name of the interested party, as originally reported by the Original Society.'],
			['OriginalIPFirstName', 'Original IP first name', 371, 45, A, O, 'First name of the interested party, as originally reported by the Original Society.'],
			['OriginalShareNumerator', 'Original share numerator', 416, 5, N, C, 'Originally reported share numerator.'],
			['OriginalShareDenominator', 'Original share denominator', 421, 5, N, C, 'Originally reported share denominator.'],
			['OriginalSharePercentage', 'Original share percentage', 426, 8, N, C, 'Originally reported share as a percentage, if the share was expressed as a percentage.', ['Decimals' => PERCENTAGE]],
			['OriginalIPRole', 'Original IP role', 434, 2, A, O, 'Interested party\'s role in the musical work as originally reported by the Original Society.'],
			['ResolvedIPSociety', 'Resolved IP society', 436, 3, L, M, 'CISAC code for the society to which the resolved interested party (right owner) is affiliated if the Intended Society is known; 099 if unknown.', $society],
			['ResolvedIPNameNumber', 'Resolved IP-NAME-NUMBER', 439, 11, A, O, 'IP-NAME-NUMBER of the interested party as identified by the submitter of the report (Receiving Society) if the Intended Society is known.'],
			['ResolvedIPName', 'Resolved IP name', 450, 90, A, C, 'Name of the interested party as identified by the submitter of the report (Receiving Society) if the Intended Society is not 099.'],
			['ResolvedIPFirstName', 'Resolved IP first name', 540, 45, A, O, 'First name of the interested party as identified by the submitter of the report (Receiving Society) if the Intended Society is not 099.'],
			['ReturnedShareNumerator', 'Returned share numerator', 585, 5, N, C, 'Returned share numerator.'],
			['ReturnedShareDenominator', 'Returned share denominator', 590, 5, N, C, 'Returned share denominator.'],
			['ReturnedSharePercentage', 'Returned share percentage', 595, 8, N, C, 'Returned share as a percentage.', ['Decimals' => PERCENTAGE]],
			['Currency', 'Currency', 603, 3, L, M, 'Code identifying the currency of the amount from the Original Society as indicated in the CRD file.', $currency],
		],
	],
	'WEP' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Work Exploitation, Work Performance Detail Record',
		'section' => '5.10',
		'fields' => [
			['ReferenceIdentifier', 'Reference identifier', 20, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['DistributionCategory', 'Distribution category (type)', 35, 2, L, M, 'Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).', $category],
			['ExploitationSourceIdentifier', 'Exploitation source identifier', 37, 20, A, M, 'Unique identifier assigned to the source by the remitting society (ESI-4).'],
			['Quantity', 'Quantity', 57, 8, N, M, 'Number of performances/usages.'],
			['AggregationPeriodType', 'Aggregation period type', 65, 1, L, M, 'Code describing the period covered by this record (Aggregation Period table).', ['LookupTable' => 'AggregationPeriod']],
			['ExploitationDate', 'Exploitation date', 66, 8, D, O, 'Date of performance for itemised list reporting, or the start date of an aggregation period.'],
			['ExploitationTime', 'Exploitation time', 74, 4, T, O, 'Time of performance (HHMM) for itemised list reporting.'],
			['ISRC', 'ISRC', 78, 12, A, O, 'International Standard Recording Code of the recording (broadcast only).'],
			['PerformingArtistLastName', 'Performing Artist last name', 90, 45, A, O, 'Last name of a person or full name of a group that has performed the work on a recording or in public.'],
			['PerformingArtistFirstName', 'Performing Artist first name', 135, 30, A, O, 'First name associated with the performing artist identified in the previous field.'],
			['SurveyType', 'Survey type', 165, 1, A, O, 'Type of performance reporting: C = Census, S = Sampled, A = Analogy, U = Unknown/Not applicable.'],
			['DayOfWeekCode', 'Day-of-week code', 166, 1, N, O, 'Day of week grouping: 1 = weekday, 2 = weekend day, 0 = not applicable or unknown.'],
			['BasisOfRateCalculation', 'Basis of rate calculation', 167, 1, L, M, 'Code representing the basis upon which the performance credit is calculated (Basis of Rate Calculation table).', ['LookupTable' => 'BasisOfRateCalculation']],
			['MinuteSecondPointValue', 'Minute/Second/Point Value', 168, 10, N, O, 'Value of one minute of broadcast.'],
			['BonusLevelPerformanceIndicator', 'Bonus Level Performance Indicator', 178, 2, A, O, 'To be defined by each Society.'],
			['NationalGroupingIdentifier', 'National grouping identifier', 180, 11, A, O, 'Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).'],
			['Currency', 'Currency', 191, 3, L, M, 'Code of the currency of royalty, tax and commission amounts.', $currency],
			['GrossRoyaltyAmount', 'Gross royalty amount', 194, 12, N, M, 'Amount of available royalty for the current sharer before deduction of any commissions and/or taxes.', ['Decimals' => AMOUNT]],
			['TaxRate', 'Tax rate', 206, 8, N, M, 'Percentage of royalty deducted for legislated taxation payments; zero if not applicable.', ['Decimals' => PERCENTAGE]],
			['TaxAmount', 'Tax amount', 214, 12, N, M, 'Amount of tax withheld by the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['CommissionAmount', 'Commission amount', 226, 12, N, M, 'Amount of commission deducted by the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSociety', 'Source society', 238, 3, L, O, 'CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing); zero if not applicable.', $society],
			['SourceSocietyTaxAmount', 'Source society tax amount', 241, 12, N, M, 'Amount of tax withheld by the source society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSocietyCommissionAmount', 'Source society commission amount', 253, 12, N, M, 'Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['RemittedRoyaltyAmount', 'Remitted royalty amount', 265, 12, N, M, 'The net amount of distributed royalties for the sharer from this exploitation in the currency described in SDN-14.', ['Decimals' => AMOUNT]],
		],
	],
	'WEA' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Work Exploitation, Audiovisual Program Performance Detail Record',
		'section' => '5.11',
		'fields' => [
			['ReferenceIdentifier', 'Reference identifier', 20, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['DistributionCategory', 'Distribution category (type)', 35, 2, L, M, 'Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).', $category],
			['ExploitationSourceIdentifier', 'Exploitation source identifier', 37, 20, A, M, 'Unique identifier assigned to the source by the remitting society (ESI-4).'],
			['Quantity', 'Quantity', 57, 8, N, M, 'Number of performances/usages.'],
			['AggregationPeriodType', 'Aggregation period type', 65, 1, L, M, 'Code describing the period covered by this record (Aggregation Period table).', ['LookupTable' => 'AggregationPeriod']],
			['ExploitationDate', 'Exploitation date', 66, 8, D, O, 'Date of performance for itemised list reporting, or the start date of an aggregation period.'],
			['ExploitationTime', 'Exploitation time', 74, 4, T, O, 'Time of performance (HHMM).'],
			['SocietyAVWorkIdentifier', 'Society AV work identifier', 78, 15, A, M, 'Unique identifier assigned to the audiovisual work by the remitting society (API-4).'],
			['DayOfWeekCode', 'Day-of-week code', 93, 1, N, O, '(Broadcast) Day of week grouping: 1 = week day, 2 = weekend day.'],
			['Origin', 'Origin', 94, 1, A, O, 'Code showing the origin of the work (cue) within this AV production (Origin table of ISAVI-0059R4).'],
			['CueSequence', 'Cue sequence', 95, 3, N, O, 'Sequence of this cue (musical work) within the program\'s cue sheet.'],
			['Duration', 'Duration', 98, 6, T, M, 'Duration of this musical work usage in the AV production in hours, minutes and seconds.'],
			['ProductCatalogueNumber', 'Product catalogue number', 104, 18, A, O, 'Catalogue number assigned to the product by the manufacturer if the work was cued from a recording.'],
			['SurveyType', 'Survey type', 122, 1, A, O, 'Type of performance reporting: C = Census, S = Sampled, A = Analogy. Broadcast only.'],
			['BasisOfRateCalculation', 'Basis of rate calculation', 123, 1, L, M, 'Code representing the basis upon which the performance credit is calculated (Basis of Rate Calculation table).', ['LookupTable' => 'BasisOfRateCalculation']],
			['NationalGroupingIdentifier', 'National grouping identifier', 124, 11, A, O, 'Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).'],
			['Currency', 'Currency', 135, 3, L, M, 'Code of the currency of royalty, tax and commission amounts.', $currency],
			['GrossRoyaltyAmount', 'Gross royalty amount', 138, 12, N, M, 'Amount of available royalties before deduction of any commissions and/or taxes.', ['Decimals' => AMOUNT]],
			['TaxRate', 'Tax rate', 150, 8, N, M, 'Percentage of royalty deducted for legislated taxation payments; may be zero.', ['Decimals' => PERCENTAGE]],
			['TaxAmount', 'Tax amount', 158, 12, N, M, 'Amount of tax withheld by the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['CommissionAmount', 'Commission amount', 170, 12, N, M, 'Amount of commission deducted by the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSociety', 'Source society', 182, 3, L, O, 'CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing); zero if not applicable.', $society],
			['SourceSocietyTaxAmount', 'Source society tax amount', 185, 12, N, M, 'Amount of tax withheld by the source society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSocietyCommissionAmount', 'Source society commission amount', 197, 12, N, M, 'Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['RemittedRoyaltyAmount', 'Remitted royalty amount', 209, 12, N, M, 'The net amount of distributed royalties for the sharer from this exploitation in the currency described in SDN-14.', ['Decimals' => AMOUNT]],
		],
	],
	'WER' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Work Exploitation, Recording Use/Sale Detail Record',
		'section' => '5.12',
		'fields' => [
			['ReferenceIdentifier', 'Reference identifier', 20, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['DistributionCategory', 'Distribution category (type)', 35, 2, L, M, 'Source of use generating royalties (e.g. radio, TV, cinema, sound carriers).', $category],
			['ExploitationSourceIdentifier', 'Exploitation source identifier', 37, 20, A, M, 'Unique identifier assigned to the source by the remitting society (ESI-4).'],
			['Quantity', 'Quantity', 57, 8, N, M, 'Number of sales.'],
			['RecordedProductNumber', 'Recorded product number', 65, 20, A, O, 'Unique identifier assigned to the recorded product by the remitting society (RPI-4). May be identical to either the EAN/UPC code or manufacturer\'s catalogue number.'],
			['ISRC', 'ISRC', 85, 12, A, O, 'International Standard Recording Code of the recording reproduced in this exploitation.'],
			['CountryOfLicensingTerritoryCode', 'Country of licensing territory code', 97, 4, L, O, 'TIS code of the country/territory in which the reproduction license was granted. This may or may not be the same as the ESI-7 exploitation territory code.', $tis],
			['CountryOfLicensingTerritoryCodeValidFromDate', 'Country of licensing territory code valid from date', 101, 8, D, C, 'Valid from date of the country of licensing territory code.'],
			['CountryOfLicensingTerritoryAbbreviatedName', 'Country of licensing territory abbreviated name', 109, 20, A, C, 'TIS abbreviated name of the country of licensing territory code.'],
			['CountryOfLicensingTerritoryAbbreviatedNameValidFromDate', 'Country of licensing territory abbreviated name valid from date', 129, 8, D, C, 'Valid from date of the country of licensing territory abbreviated name.'],
			['BasePriceType', 'Base price type', 137, 1, L, O, 'Type of selling price paid to record manufacturer or reseller (Price Type table).', ['LookupTable' => 'PriceType']],
			['SaleType', 'Sale type', 138, 3, L, O, 'Encoded type of sale (Sale Type table).', ['LookupTable' => 'SaleType']],
			['SalesPeriodStart', 'Sales period start', 141, 8, D, M, 'Start date of the sales period.'],
			['SalesPeriodEnd', 'Sales period end', 149, 8, D, M, 'End date of the sales period.'],
			['RoyaltyBasisPrice', 'Royalty basis price', 157, 12, N, O, 'The sale price/amount (in local currency) from which royalties are calculated.', ['Decimals' => AMOUNT]],
			['TrackCountryOfOriginTerritoryCode', 'Track country of origin territory code', 169, 4, L, O, 'TIS code of the country in which this track was recorded.', $tis],
			['TrackCountryOfOriginTerritoryCodeValidFromDate', 'Track country of origin territory code valid from date', 173, 8, D, C, 'Valid from date of the track country of origin territory code.'],
			['TrackCountryOfOriginTerritoryAbbreviatedName', 'Track country of origin territory abbreviated name', 181, 20, A, C, 'TIS abbreviated name of the track country of origin territory code.'],
			['TrackCountryOfOriginTerritoryAbbreviatedNameValidFromDate', 'Track country of origin territory abbreviated name valid from date', 201, 8, D, C, 'Valid from date of the track country of origin territory abbreviated name.'],
			['Duration', 'Duration', 209, 6, T, O, 'Duration of this work in the track, in hours, minutes and seconds.'],
			['TrackSharePercentage', 'Track share percentage', 215, 8, N, O, 'Track prorate = "S" only: duration of work as a percentage of product music duration.', ['Decimals' => PERCENTAGE]],
			['CommissionRate', 'Commission rate', 223, 8, N, M, 'Percentage of royalty retained as commission by the remitting society; zero if not applicable.', ['Decimals' => PERCENTAGE]],
			['NationalGroupingIdentifier', 'National grouping identifier', 231, 11, A, O, 'Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).'],
			['Currency', 'Currency', 242, 3, L, M, 'Code of the currency of royalty, tax and commission amounts and royalty basis price.', $currency],
			['GrossRoyaltyAmount', 'Gross royalty amount', 245, 12, N, M, 'Amount of available royalties before deduction of any commissions or taxes.', ['Decimals' => AMOUNT]],
			['TaxRate', 'Tax rate', 257, 8, N, M, 'Percentage of royalty deducted for legislated taxation payments; zero if not applicable.', ['Decimals' => PERCENTAGE]],
			['TaxAmount', 'Tax amount', 265, 12, N, M, 'Amount of tax withheld by the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['CommissionAmount', 'Commission amount', 277, 12, N, M, 'Amount of commission deducted by the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSociety', 'Source society', 289, 3, L, O, 'CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing); zero if not applicable.', $society],
			['SourceSocietyTaxAmount', 'Source society tax amount', 292, 12, N, M, 'Amount of tax withheld by the source society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSocietyCommissionAmount', 'Source society commission amount', 304, 12, N, O, 'Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['RemittedRoyaltyAmount', 'Remitted royalty amount', 316, 12, N, M, 'The net amount of distributed royalties for all sharers from this exploitation in the currency described in SDN-14.', ['Decimals' => AMOUNT]],
			['AggregationPeriodType', 'Aggregation period type', 328, 1, L, O, 'Code describing the period covered by this record (Aggregation Period table).', ['LookupTable' => 'AggregationPeriod']],
		],
	],
	'WBI' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Work Exploitation, Performance Bonus Indications Detail Record',
		'section' => '5.13',
		'fields' => [
			['WorkExploitationReferenceIdentifier', 'Work exploitation reference identifier', 20, 15, A, M, 'The reference identifier of the WEA, WEP, or WER to which this bonus payment relates.'],
			['ReferenceIdentifier', 'Reference identifier', 35, 15, A, M, 'Unique identifier of this record (validation rule C).'],
			['BonusLevelPerformanceIndicator', 'Bonus Level Performance Indicator', 50, 5, A, M, 'A code used to identify the type of bonus payment; to be defined by each society.'],
			['NationalGroupingIdentifier', 'National grouping identifier', 55, 11, A, O, 'Optional identifier to allow societies to group earnings (e.g. by publishing sub-catalogue agreement).'],
			['Currency', 'Currency', 66, 3, L, M, 'Code of the currency of royalty, tax and commission amounts.', $currency],
			['GrossRoyaltyAmount', 'Gross royalty amount', 69, 12, N, M, 'Amount of available royalties before deduction of any commissions and/or taxes.', ['Decimals' => AMOUNT]],
			['TaxRate', 'Tax rate', 81, 8, N, M, 'Percentage of royalty deducted for legislated taxation payments; zero if not applicable.', ['Decimals' => PERCENTAGE]],
			['TaxAmount', 'Tax amount', 89, 12, N, M, 'Amount of tax withheld by the remitting society; may be zero.', ['Decimals' => AMOUNT]],
			['CommissionAmount', 'Commission amount', 101, 12, N, M, 'Amount of commission deducted by the remitting society; may be zero.', ['Decimals' => AMOUNT]],
			['SourceSociety', 'Source society', 113, 3, L, O, 'CISAC code of the society that provided these royalties to the remitting society (for foreign income or central licensing).', $society],
			['SourceSocietyTaxAmount', 'Source society tax amount', 116, 12, N, M, 'Amount of tax withheld by the source society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['SourceSocietyCommissionAmount', 'Source society commission amount', 128, 12, N, M, 'Amount of commission deducted by the source collection society prior to sending these royalties to the remitting society; zero if not applicable.', ['Decimals' => AMOUNT]],
			['RemittedRoyaltyAmount', 'Remitted royalty amount', 140, 12, N, M, 'The net amount of distributed royalties for all sharers from this exploitation in the currency described in SDN-14.', ['Decimals' => AMOUNT]],
		],
	],
	'WUI' => [
		'kind' => 'detail', 'header' => 'MWN',
		'title' => 'Work Exploitation, Unidentified Performance Information Detail Record',
		'section' => '5.14',
		'fields' => [
			['UPIReferenceNumber', 'UPI reference number', 20, 9, N, O, 'The reference number from the UPI (Unidentified Performance Information) record to which the preceding WEx relates.'],
		],
	],

	// ---------------------------------------------------------------- AHP transaction
	'AHP' => [
		'kind' => 'header',
		'title' => 'Ad Hoc Payment Transaction',
		'section' => '6.1',
		'details' => [],
		'fields' => [
			['InterestedPartyNumber', 'Interested Party number', 20, 11, A, M, 'Unique identifier assigned to the interested party by the remitting society (IPI-4); this may or may not be the interested party\'s IP-NAME-NUMBER.'],
			['IPSociety', 'IP Society', 31, 3, L, M, 'CISAC code of the society that the remitting society believes this interested party is affiliated with.', $society],
			['Currency', 'Currency', 34, 3, L, M, 'Code of the currency of royalty, tax and commission amounts.', $currency],
			['PaymentAmount', 'Payment amount', 37, 12, N, M, 'Amount of available royalties before deduction of any commissions and/or taxes.', ['Decimals' => AMOUNT]],
			['PaymentSign', 'Payment sign', 49, 1, A, M, 'Sign of the payment: "+" (positive) for a credit, or "-" (negative) for a debit.'],
			['TaxRate', 'Tax rate', 50, 8, N, M, 'Percentage of royalty deducted for legislated taxation payments; zero if not applicable.', ['Decimals' => PERCENTAGE]],
			['TaxAmount', 'Tax amount', 58, 12, N, M, 'Amount of tax withheld by the remitting society; may be zero.', ['Decimals' => AMOUNT]],
			['CommissionAmount', 'Commission amount', 70, 12, N, M, 'Amount of commission deducted by the remitting society; may be zero.', ['Decimals' => AMOUNT]],
			['RemittedRoyaltyAmount', 'Remitted royalty amount', 82, 12, N, M, 'The amount of payment net of any commission and tax, in the currency described in SDN-14.', ['Decimals' => AMOUNT]],
			['Comments', 'Comments', 94, 128, A, O, 'Free-form comments, used to communicate any information specific to the payment.'],
		],
	],

	// ---------------------------------------------------------------- SIN transaction
	'SIN' => [
		'kind' => 'header',
		'title' => 'Society-specific Information Notification Transaction Header',
		'section' => '7.1',
		'details' => ['SID'],
		'fields' => [
			['SIDType', 'SID type', 20, 6, A, M, 'A unique detail type code as agreed between parties to the exchange. The first three positions must be the CISAC code of the recipient society, or zeroes if the recipient is not a society.'],
		],
	],
	'SID' => [
		'kind' => 'detail', 'header' => 'SIN',
		'title' => 'Society-specific Information Detail Record',
		'section' => '7.2',
		'fields' => [
			['SIDType', 'SID type', 20, 6, A, M, 'Code agreed between the exchange parties to identify the type of SID detail record.'],
			['ReferenceTransactionSequence', 'Reference Transaction sequence', 26, 8, N, M, 'Transaction sequence number of the transaction in this file to which the SID data relates; zero if not applicable.'],
			['ReferenceRecordSequence', 'Reference Record sequence', 34, 8, N, M, 'Record sequence number of the detail record within the reference transaction in this file to which the SID data relates; zero if not applicable.'],
			['ReferenceIdentifier', 'Reference identifier', 42, 15, A, M, 'Unique identifier of this record.'],
			['Payload', 'Society-specific data', 57, 549, A, O, 'Fields, their contents, and validation rules from this point on are defined by agreement between the exchange partners.'],
		],
	],

	// ---------------------------------------------------------------- RGT transaction
	'RGT' => [
		'kind' => 'header',
		'title' => 'Royalty Grand Totals Transaction',
		'section' => '8.1',
		'details' => [],
		'fields' => [
			['WExRemittedRoyaltyAmount', 'WEx remitted royalty amount', 20, 14, N, M, 'Accumulation of Remitted royalty amount values in all WEx records.', ['Decimals' => AMOUNT]],
			['ICCSourceSocietyContingencyAmount', 'ICC source society contingency amount', 34, 14, N, M, 'Net accumulation of Source society contingency amount values in ICC records.', ['Decimals' => AMOUNT]],
			['ICCSourceSocietyContingencyAmountSign', 'ICC source society contingency amount sign', 48, 1, A, M, 'Sign of the preceding amount ("+" or "-").'],
			['ICCRemittingSocietyContingencyAmount', 'ICC remitting society contingency amount', 49, 14, N, M, 'Net accumulation of Remitting society contingency amount values in ICC records.', ['Decimals' => AMOUNT]],
			['ICCRemittingSocietyContingencyAmountSign', 'ICC remitting society contingency amount sign', 63, 1, A, M, 'Sign of the preceding amount ("+" or "-").'],
			['ADJAdjustmentAmount', 'ADJ adjustment amount', 64, 14, N, M, 'Net accumulation of Adjustment amount values in ADJ records.', ['Decimals' => AMOUNT]],
			['ADJAdjustmentAmountSign', 'ADJ adjustment amount sign', 78, 1, A, M, 'Sign of the preceding amount ("+" or "-").'],
			['FEOReturnAmount', 'FEO return amount', 79, 14, N, M, 'Net accumulation of Return amount values in FEO records.', ['Decimals' => AMOUNT]],
			['FEOReturnAmountSign', 'FEO return amount sign', 93, 1, A, M, 'Sign of the preceding amount ("+" or "-").'],
			['WEPGrossRoyaltyAmount', 'WEP Gross royalty amount', 94, 14, N, M, 'Accumulation of Gross royalty amount values in WEP records.', ['Decimals' => AMOUNT]],
			['WEAGrossRoyaltyAmount', 'WEA Gross royalty amount', 108, 14, N, M, 'Accumulation of Gross royalty amount values in WEA records.', ['Decimals' => AMOUNT]],
			['WERGrossRoyaltyAmount', 'WER Gross royalty amount', 122, 14, N, M, 'Accumulation of Gross royalty amount values in WER records.', ['Decimals' => AMOUNT]],
			['AHPGrossAmount', 'AHP Gross amount', 136, 14, N, M, 'Accumulation of Remitted royalty amount values in AHP records.', ['Decimals' => AMOUNT]],
		],
	],

	// ---------------------------------------------------------------- ACK transaction
	'ACK' => [
		'kind' => 'header',
		'title' => 'Acknowledgement Transaction Header',
		'section' => '9.1',
		'details' => ['SPW', 'UPA'],
		'fields' => [
			['RemittingSocietyDistributionIdentifier', 'Remitting society distribution identifier', 20, 10, A, M, 'The unique identifier for this distribution, allocated by the remitting society (SDN-4 of the acknowledged file).'],
			['AccountingPeriodStart', 'Accounting period start', 30, 8, D, M, 'Date of the start of the period being accounted by this distribution (SDN-6).'],
			['AccountingPeriodEnd', 'Accounting period end', 38, 8, D, M, 'Date of the end of the period being accounted by this distribution (SDN-7).'],
			['FileName', 'File name', 46, 64, A, M, 'The name of the original distribution file as allocated by the submitter and sent to the recipient.'],
		],
	],
	'SPW' => [
		'kind' => 'detail', 'header' => 'ACK',
		'title' => 'Successful Process (Work) Detail Record',
		'section' => '9.2',
		'fields' => [
			['SocietyWorkIdentifier', 'Society work identifier', 20, 14, A, M, 'Unique identifier assigned to the work by the remitting society (MWN-4).'],
			['ISWC', 'ISWC', 34, 11, A, O, 'International Standard Work Code allocated to the work by the recipient.'],
		],
	],
	'UPA' => [
		'kind' => 'detail', 'header' => 'ACK',
		'title' => 'Unsuccessful Process Advice Detail Record',
		'section' => '9.3',
		'fields' => [
			['OriginalRecordType', 'Original record type', 20, 3, L, M, 'CRD record code of the record in which the problem was encountered.', ['LookupTable' => 'RecordType']],
			['OriginalTransactionSequence', 'Original transaction sequence', 23, 8, N, M, 'Transaction sequence number of the record at fault.'],
			['OriginalRecordSequence', 'Original record sequence', 31, 8, N, M, 'Record sequence number of the record at fault.'],
			['OriginalReferenceIdentifier', 'Original reference identifier', 39, 15, A, M, 'Value of the original transaction\'s reference identifier, if one was present.'],
			['SocietyWorkIdentifier', 'Society work identifier', 54, 14, A, C, 'Unique identifier assigned to the work by the remitting society. Must be present if the UPA refers to an MWN transaction detail record.'],
			['ColumnNumber', 'Column number', 68, 2, N, M, 'At-fault column number ("No") in the CRD layout for the original record type.'],
			['NameOfColumn', 'Name of column', 70, 40, A, C, 'At-fault column name ("Column Name") in the CRD layout for the original record type.'],
			['ErrorCode', 'Error code', 110, 3, L, C, 'Encoded error type, as per "Error Types" table.', ['LookupTable' => 'ErrorType']],
			['ErrorDescription', 'Error description', 113, 256, A, C, 'A narrative description of the error when the condition is not described by an "error code" value.'],
		],
	],
];

// ---------------------------------------------------------------------------
// Rendering
// ---------------------------------------------------------------------------

$formatConst = [
	A => 'FormatData::FORMAT_TYPE_ALPHANUMERIC',
	N => 'FormatData::FORMAT_TYPE_NUMERIC',
	D => 'FormatData::FORMAT_TYPE_DATE',
	T => 'FormatData::FORMAT_TYPE_TIME',
	B => 'FormatData::FORMAT_TYPE_BOOLEAN',
	L => 'FormatData::FORMAT_TYPE_LOOKUP',
];
$requiredConst = [
	M => 'RequiredData::REQUIRED_TYPE_MANDATORY',
	O => 'RequiredData::REQUIRED_TYPE_OPTIONAL',
	C => 'RequiredData::REQUIRED_TYPE_CONDITIONAL',
];

function phpString(string $s): string
{
	return '"' . addcslashes($s, "\\\"\$") . '"';
}

function renderField(array $f, array $formatConst, array $requiredConst): string
{
	[$key, $name, $start, $size, $type, $req, $description] = $f;
	$extras = $f[7] ?? [];
	$lines = [];
	$lines[] = "\t\t\$this->_addField('{$key}', [";
	$lines[] = "\t\t\t\"Name\"\t\t\t=> " . phpString($name) . ",";
	$lines[] = "\t\t\t\"Start\"\t\t\t=> {$start},";
	$lines[] = "\t\t\t\"Size\"\t\t\t=> {$size},";
	$lines[] = "\t\t\t\"Format\"\t\t=> {$formatConst[$type]},";
	$lines[] = "\t\t\t\"Required\"\t\t=> {$requiredConst[$req]},";
	$lines[] = "\t\t\t\"Description\"\t=> " . phpString($description) . ",";
	if (isset($extras['LookupTable'])) {
		$lines[] = "\t\t\t\"LookupTable\"\t=> \"CRD22\\\\{$extras['LookupTable']}\",";
	}
	if (!empty($extras['LookupNumeric'])) {
		$lines[] = "\t\t\t\"LookupNumeric\"\t=> true,";
	}
	if (isset($extras['Decimals'])) {
		$d = $extras['Decimals'];
		if ($d === AMOUNT) {
			$lines[] = "\t\t\t\"Decimals\"\t\t=> self::DECIMALS_AMOUNT,";
		} elseif ($d === PERCENTAGE) {
			$lines[] = "\t\t\t\"Decimals\"\t\t=> self::DECIMALS_PERCENTAGE,";
		} else {
			$lines[] = "\t\t\t\"Decimals\"\t\t=> {$d},";
		}
	}
	if (array_key_exists('DefaultValue', $extras)) {
		$lines[] = "\t\t\t\"DefaultValue\"\t=> " . var_export($extras['DefaultValue'], true) . ",";
	}
	$lines[] = "\t\t]);";
	return implode("\n", $lines);
}

function renderAccessors(array $fields): string
{
	$set = [];
	$get = [];
	foreach ($fields as $f) {
		$key = $f[0];
		$set[] = "\tpublic function set{$key}(\$value = null)\n\t{\n\t\t\$this->field('{$key}')->setValue(\$value);\n\t\treturn \$this;\n\t}";
		$get[] = "\tpublic function get{$key}()\n\t{\n\t\treturn \$this->field('{$key}')->getRawValue();\n\t}";
	}
	return "\n\n\t/**\n\t * ==============================================\n\t * SETTERS\n\t * ==============================================\n\t */\n"
		. implode("\n", $set)
		. "\n\n\n\t/**\n\t * ==============================================\n\t * GETTERS\n\t * ==============================================\n\t */\n"
		. implode("\n", $get) . "\n";
}

function renderHeader(string $type, array $def, array $formatConst, array $requiredConst): string
{
	$fields = implode("\n", array_map(fn($f) => renderField($f, $formatConst, $requiredConst), $def['fields']));
	$details = $def['details'];
	$detailConst = $details ? "['" . implode("', '", $details) . "']" : '[]';
	$creators = '';
	foreach ($details as $d) {
		$creators .= "\n\tpublic function create{$d}Record(): \\Cwrphp\\Model\\CRD22\\Record\\DetailRecord\\{$d}\n\t{\n\t\treturn \$this->createDetail('{$d}');\n\t}\n";
	}
	$getters = '';
	foreach ($details as $d) {
		$getters .= "\n\t/** @return \\Cwrphp\\Model\\CRD22\\Record\\DetailRecord\\{$d}[] */\n\tpublic function get{$d}Records(): array\n\t{\n\t\treturn \$this->getDetailRecordsOfType('{$d}');\n\t}\n";
	}
	$accessors = renderAccessors($def['fields']);

	return <<<PHP
<?php

declare(strict_types=1);

namespace Cwrphp\\Model\\CRD22\\Record\\TransactionHeaderRecord;

use Cwrphp\\Data\\FormatData;
use Cwrphp\\Data\\RequiredData;
use Cwrphp\\Trait\\CrdPrefixHeader;
use Cwrphp\\Model\\CRD22\\Structure\\TransactionGroup;

/**
 * {$type}: {$def['title']} (CRD 2.2 Rev0, {$def['section']})
 */
final class {$type} extends BaseTransactionHeaderRecord
{
	use CrdPrefixHeader;

	/** Detail record types this transaction may contain, in no particular order. */
	public const DETAIL_RECORD_TYPES = {$detailConst};

	public function __construct(TransactionGroup \$TransactionGroup)
	{
		parent::__construct('{$type}');

		\$this->TransactionGroup = \$TransactionGroup;

		\$this->addPrefixData();

{$fields}

		return \$this;
	}


	/**
	 * ==============================================
	 * DETAIL RECORDS
	 * ==============================================
	 */
{$creators}{$getters}{$accessors}}

PHP;
}

function renderDetail(string $type, array $def, array $formatConst, array $requiredConst): string
{
	$fields = implode("\n", array_map(fn($f) => renderField($f, $formatConst, $requiredConst), $def['fields']));
	$header = $def['header'];
	$accessors = renderAccessors($def['fields']);

	return <<<PHP
<?php

declare(strict_types=1);

namespace Cwrphp\\Model\\CRD22\\Record\\DetailRecord;

use Cwrphp\\Data\\FormatData;
use Cwrphp\\Data\\RequiredData;
use Cwrphp\\Model\\CRD22\\Structure\\TransactionGroup;
use Cwrphp\\Model\\CRD22\\Record\\TransactionHeaderRecord\\{$header};

/**
 * {$type}: {$def['title']} (CRD 2.2 Rev0, {$def['section']}). Belongs to an {$header} transaction.
 */
final class {$type} extends BaseDetailRecord
{
	public function __construct(TransactionGroup \$TransactionGroup, {$header} \$Header)
	{
		parent::__construct('{$type}', \$TransactionGroup, \$Header);

{$fields}

		return \$this;
	}

	public function get{$header}(): {$header}
	{
		return \$this->Header;
	}
{$accessors}}

PHP;
}

// ---------------------------------------------------------------------------
// Layout sanity: contiguous fields, each record ends where the spec says
// ---------------------------------------------------------------------------
foreach ($layouts as $type => $def) {
	$next = 20;
	foreach ($def['fields'] as $f) {
		if ($f[2] !== $next) {
			fwrite(STDERR, "{$type}: field {$f[0]} starts at {$f[2]}, expected {$next}\n");
			exit(1);
		}
		$next += $f[3];
	}
}

$written = 0;
foreach ($layouts as $type => $def) {
	$dir = $def['kind'] === 'header' ? 'TransactionHeaderRecord' : 'DetailRecord';
	$path = "{$out}/{$dir}/{$type}.php";
	$code = $def['kind'] === 'header'
		? renderHeader($type, $def, $formatConst, $requiredConst)
		: renderDetail($type, $def, $formatConst, $requiredConst);

	if (file_exists($path) && !$force) {
		echo "skip  {$path} (exists)\n";
		continue;
	}
	if ($dryRun) {
		echo "would write {$path} (" . strlen($code) . " bytes)\n";
		continue;
	}
	if (!is_dir(dirname($path))) {
		mkdir(dirname($path), 0777, true);
	}
	file_put_contents($path, $code);
	echo "wrote {$path}\n";
	$written++;
}
echo "{$written} classes written\n";
