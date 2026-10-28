<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Cwrphp\Validation\Edit;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Support\Identifiers;

/**
 * Edits of the Society Distribution Notification transaction: SDN and its detail records
 * CCR, TDI, ESI, IPI, API and RPI (CRD 2.2 Rev0 §4, CRD 3.0 Rev5 §4).
 */
final class SdnGroupEdits
{
	use CrdEditHelpers;

	public static function SDN(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "SDN".')->mustEqual('SDN'),

			Edit::field(2, 'RemittingSocietyDistributionIdentifier')->tr()
				->describe('Remitting society distribution identifier. In combination with the type of right category, the distribution identifier must be unique within all CRD transmissions from the submitter to the recipient.')
				->mustBeEntered(),

			Edit::field(3, 'TypeOfRightCategory')->tr()
				->describe('Type of right category. Must be a valid code for the type of right category; one of PER, MEC, BOT, SYN.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::field(4, 'AccountingPeriodStart')->tr()->describe('Accounting period start. Must be a valid date.')->mustBeEntered()->mustBeValidDate(),
			Edit::field(5, 'AccountingPeriodEnd')->tr()->describe('Accounting period end. Must be a valid date.')->mustBeEntered()->mustBeValidDate()
				->check(function ($r) {
					$start = $r->getAccountingPeriodStart();
					$end = $r->getAccountingPeriodEnd();
					return !($start instanceof \DateTimeInterface && $end instanceof \DateTimeInterface) || $end >= $start ? true : 'Accounting period end is before the accounting period start';
				}),

			Edit::field(6, 'RecipientCode')->fr()
				->describe('Recipient Society / Publisher code. Must be either a valid CISAC society code, or the existing IP-NAME-NUMBER of a publisher member, if reporting to a member.')
				->mustBeEntered()
				->check(function ($r) {
					$code = $r->getRecipientCode();
					if (!is_int($code)) {
						return false;
					}
					if ($code <= 999) {
						return (new \Cwrphp\LookupProcessor('SocietyCode'))->findValue($code) !== false ? true : sprintf('%03d is not a CISAC society code', $code);
					}
					return true; // an IPI name number: verified against IPI by the receiver
				}),

			Edit::field(7, 'NameOfRecipient')->tr()
				->describe('Name of recipient. Must be the name identified by the Recipient Society/Publisher code.')
				->mustBeEntered()
				->check(function ($r) {
					$code = $r->getRecipientCode();
					if (!is_int($code) || $code > 999) {
						return true;
					}
					$society = (new \Cwrphp\LookupProcessor('SocietyCode'))->findValue($code);
					if (!is_array($society)) {
						return true;
					}
					$norm = fn($s) => preg_replace('/[^A-Z0-9]/', '', strtoupper(\Cwrphp\Formatter\Formatter::toAscii((string) $s)));
					$given = $norm($r->getNameOfRecipient());
					$known = $norm($society['code'] ?? '');
					return $given === '' || $known === '' || str_starts_with($given, $known) || str_starts_with($known, $given) ? true : sprintf('Name of recipient "%s" does not match society %03d (%s)', $r->getNameOfRecipient(), $code, $society['code']);
				}),

			Edit::field(8, 'BankPaymentDate')->fr()->default(null)
				->describe('Bank payment date. Must be a valid date (FR, set date to zeroes).')
				->mustBeValidDate(),

			Edit::field(9, 'AmountDecimalPlaces')->tr()->until(2.2)
				->describe('Amount decimal places. Must be 0, 2 or 4.')
				->mustBeEntered()->mustBeIn([0, 2, 4]),
			Edit::field(9, 'AmountDecimalPlaces')->tr()->since(3.0)
				->describe('Amount decimal places. Must be 0, 2, 4 or 6.')
				->mustBeEntered()->mustBeIn([0, 2, 4, 6]),

			Edit::field(10, 'PercentageDecimalPlaces')->tr()
				->describe('Percentage decimal places. Must be 2 or 4.')
				->mustBeEntered()->mustBeIn([2, 4]),

			Edit::field(11, 'VersionNumber')->tr()
				->describe('Version number. Must be a valid version and revision number as defined in the CRD EDI version number domain ("0220" for 2.2 Rev0; "0300", "0301", "03.02" to "03.05" for 3.0).')
				->mustBeEntered()
				->check(function ($r, ValidationContext $ctx) {
					$value = trim((string) $r->getVersionNumber());
					$t = $r->getTransmission();
					if (!$t) {
						return true;
					}
					$allowed = $t::VERSION === 2.2 ? ['0220'] : array_values(\Cwrphp\Model\CRD30\Structure\Transmission::VERSION_NUMBERS);
					return in_array($value, $allowed, true) ? true : sprintf('"%s" is not a CRD %.1f version number (expected one of %s)', $value, $t::VERSION, implode(', ', $allowed));
				}),

			Edit::field(12, 'RemittanceCurrency')->tr()
				->describe('Remittance Currency. Must be a valid ISO-4217 currency code and reflects the currency used by the sending society in its payment to the account of the receiving society.')
				->mustBeEntered()->mustMatchLookup(),

			Edit::record(1)->er()
				->describe('Only one SDN is permitted in a file.')
				->check(fn($r, ValidationContext $ctx) => !CrdIndex::for($ctx)->hasTransmission() || CrdIndex::for($ctx)->countRecords('SDN') === 1),

			Edit::record(2)->er()
				->describe('There must be one SDN record in the file, and it must be the first record in the SDN group.')
				->check(function ($r) {
					$group = $r->getTransactionGroup() ? $r->getTransactionGroup()->getGroup() : null;
					return !$group || $group->getTransactionType() === 'SDN';
				}),
		];
	}

	public static function SDN_transaction(): array
	{
		return [
			Edit::transaction(1)->fr()
				->describe('CCR records are mandatory in any file containing more than one currency code value.')
				->check(function ($tg, ValidationContext $ctx) {
					$index = CrdIndex::for($ctx);
					if (!$index->hasTransmission()) {
						return true;
					}
					$sdn = $tg->getTransaction();
					$missing = array_filter($index->currenciesOtherThan($sdn->getRemittanceCurrency()), fn($c) => !$index->isDeclared('CCR', $c));
					return $missing ? 'No CCR record for currency ' . implode(', ', $missing) : true;
				}),

			Edit::transaction(2)->fr()
				->describe('There must be at least one IPI record in a file.')
				->check(fn($tg) => count($tg->getDetailRecordsOfType('IPI')) >= 1),

			Edit::transaction(3)->fr()
				->describe('There must be at least one ESI record in a file (one per source of use of music for which royalties are being reported).')
				->when(fn($tg, ValidationContext $ctx) => CrdIndex::for($ctx)->hasTransmission() && (CrdIndex::for($ctx)->countRecords('WEP') + CrdIndex::for($ctx)->countRecords('WEA') + CrdIndex::for($ctx)->countRecords('WER')) > 0)
				->check(fn($tg) => count($tg->getDetailRecordsOfType('ESI')) >= 1),
		];
	}

	public static function CCR(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "CCR".')->mustEqual('CCR'),
			Edit::field(2, 'CurrencyCode')->tr()
				->describe('Currency code. Must be a valid ISO-4217 currency code. Must not be the same as SDN-14.')
				->mustBeEntered()->mustMatchLookup()
				->check(fn($r) => self::remittanceCurrency($r) === null || strtoupper(trim((string) $r->getCurrencyCode())) !== self::remittanceCurrency($r) ? true : 'The remittance currency needs no conversion rate'),
			Edit::field(3, 'Rate')->tr()
				->describe('Rate. Must be the conversion rate, expressed as a factor with 6 decimal places, used to convert a royalty amount from a specific currency to the currency of remittance.')
				->mustBeEntered()->mustBeNumeric()
				->check(fn($r) => !is_int($r->getRate()) || $r->getRate() > 0 ? true : 'A conversion rate of zero is not usable'),
			Edit::record(1)->tr()
				->describe('One CCR per currency: the currency code must not be declared twice.')
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->declarations('CCR', $r->getCurrencyCode()) <= 1),
		];
	}

	public static function TDI(): array
	{
		return [
			Edit::field(4, 'RecordType')->rr()->describe('Record type. Use "TDI". The TDI record may be preceded only by an SDN, or another TDI (FR, ignore record).')
				->check(self::precededBy('HEADER', 'TDI')),
			Edit::field(5, 'AttributeName')->rr()->describe('Attribute name. Name of each attribute must be agreed between the sender and recipient (FR, ignore record).')->mustBeEntered(),
			Edit::field(6, 'AttributeValue')->rr()->describe('Attribute value. Format, length and content of each attribute value must be agreed between the sender and recipient (FR, ignore record).')->mustBeEntered(),
			Edit::field(6.1, 'AttributeValue')->rr()->since(3.0)
				->describe('Attribute value. From CRD 3.0 Rev5 the attribute value is limited to 200 characters.')
				->when(fn($r, ValidationContext $ctx) => ($ctx->getFileRevision() ?? 5) >= 5)
				->check(fn($r) => strlen(rtrim(substr($r->field('AttributeValue')->getFormattedValue(), 0, 468))) <= 200),
		];
	}

	public static function ESI(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "ESI".')->mustEqual('ESI'),
			Edit::field(2, 'ExploitationSourceIdentifier')->tr()->describe('Exploitation source identifier. Must be present.')->mustBeEntered(),
			Edit::field(3, 'ExploitationSourceName')->tr()->describe('Exploitation source name. May not be omitted.')->mustBeEntered(),
			Edit::field(4, 'ExploitationSourceType')->tr()->describe('Exploitation source type. Must be a code defined in the "Exploitation Source Type" table.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(5, 'ExploitationTerritoryCode')->tr()->describe('Exploitation territory code. Must be present and is a valid, existing code in the CIS Territory Information System database.')->mustBeEntered()->mustMatchLookup(),
			Edit::field(6, 'ExploitationTerritoryCodeValidFromDate')->tr()->describe('Exploitation territory code valid from date. Must be the valid from date of the exploitation territory code in the TIS database.')->mustBeValidDate(),
			Edit::field(7, 'ExploitationTerritoryAbbreviatedName')->tr()->describe('Exploitation territory abbreviated name. Must be the name associated with the exploitation territory code in the TIS database.')->mustBeEntered(),
			Edit::field(8, 'ExploitationTerritoryAbbreviatedNameValidFromDate')->tr()->describe('Exploitation territory abbreviated name valid from date. Must be the valid from date of the abbreviated name in the TIS database.')->mustBeValidDate(),

			Edit::record(1)->tr()
				->describe('Only one Exploitation source identifier value is permitted in ESI records in a file.')
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->declarations('ESI', $r->getExploitationSourceIdentifier()) <= 1),
			Edit::record(2)->rr()
				->describe('The Exploitation source identifier must occur in at least one WEA, WEP or WER record in the same file.')
				->when(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->hasTransmission() && CrdIndex::for($ctx)->countRecords('MWN') > 0)
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->isReferenced('ESI', $r->getExploitationSourceIdentifier())),
		];
	}

	public static function IPI(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "IPI".')->mustEqual('IPI'),
			Edit::field(2, 'InterestedPartyNumber')->tr()->describe('Interested party number. May either be a code assigned to the IP by the submitter or an IP-NAME-NUMBER. The field cannot be empty.')->mustBeEntered(),
			Edit::field(3, 'GenericTypeOfIP')->tr()->describe('Generic type of IP. Must be "C" (creator) or "P" (publisher) only.')->mustBeEntered()->mustBeIn(['C', 'P']),
			Edit::field(4, 'IPNameNumber')->tr()
				->describe('IP-NAME-NUMBER. Must be a valid IP-NAME-NUMBER of the interested party; zeroes when not known. If the interested party number field contains the IP-NAME-NUMBER, both columns must be provided.')
				->mustBeNumeric()
				->check(function ($r) {
					$number = trim((string) $r->getInterestedPartyNumber());
					$ipnn = $r->getIPNameNumber();
					if (ctype_digit($number) && strlen($number) === 11 && is_int($ipnn) && $ipnn !== 0 && (int) $number !== $ipnn) {
						return 'Interested party number looks like an IP-NAME-NUMBER but differs from the IP-NAME-NUMBER column';
					}
					return true;
				}),
			Edit::field(5, 'IPName')->tr()->describe('IP name. Must contain the name of the interested party and cannot be omitted.')->mustBeEntered(),
			Edit::field(6, 'IPName')->tr()->describe('If interested party number contains the IP-NAME-NUMBER, the IP name must be that recorded in the IPI database.')->external('IPI database'),
			Edit::field(8, 'IPFirstName')->tr()->describe('If interested party number contains the IP-NAME-NUMBER, the IP first name must be that recorded in the IPI database.')->external('IPI database'),

			Edit::record(1)->tr()
				->describe('Only one occurrence of an Interested party number value may occur in IPI records in a file.')
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->declarations('IPI', $r->getInterestedPartyNumber()) <= 1),
			Edit::record(3)->rr()
				->describe('The Interested Party Number must occur in at least one MIP or ICC in the same file.')
				->when(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->hasTransmission() && (CrdIndex::for($ctx)->countRecords('MWN') + CrdIndex::for($ctx)->countRecords('AHP')) > 0)
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->isReferenced('IPI', $r->getInterestedPartyNumber())),
		];
	}

	public static function API(): array
	{
		$category = fn($r) => strtoupper(trim((string) $r->getAVWorkCategory()));
		$empty = fn($r, string $key) => $r->field($key)->isEmpty();
		$same = fn($r, string $a, string $b) => strtoupper(trim((string) $r->field($a)->getRawValue())) === strtoupper(trim((string) $r->field($b)->getRawValue()));

		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "API".')->mustEqual('API'),
			Edit::field(2, 'SocietyAVWorkIdentifier')->tr()->describe('Society AV work identifier. Must be unique for the AV work within this file.')
				->mustBeEntered()
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->declarations('API', $r->getSocietyAVWorkIdentifier()) <= 1),
			Edit::field(3, 'ISANIdentifier')->fr()->default(null)
				->describe('ISAN identifier. Must be a valid International Standard Audiovisual Number for the AV work (FR = ignore value).')
				->check(function ($r) {
					$isan = preg_replace('/[\s\-]/', '', (string) $r->getISANIdentifier());
					if ($isan === '') {
						return true;
					}
					// root (12 hex) + episode (4 hex) + check, optional version (8 hex) + check
					if (!preg_match('/^([0-9A-F]{12})([0-9A-F]{4})([0-9A-Z])(?:([0-9A-F]{8})([0-9A-Z]))?$/i', $isan, $m)) {
						return 'ISAN must be 12 + 4 hexadecimal characters and a check character, optionally followed by an 8-character version and its check character';
					}
					return Identifiers::isValidIsan($m[1], $m[2], $m[3], $m[4] ?? null, $m[5] ?? null) ? true : 'ISAN check character does not match';
				}),
			Edit::field(4, 'AVIndexNumber')->tr()->describe('AV Index Number. Must be a valid identifier for the AV work in the CIS AV-Index database.')->external('CIS AV-Index'),
			Edit::field(5, 'Type')->tr()->describe('Type. Must be a value defined in "AV Type" table of ISAVI-0059R4.')->external('AV Index and AVR Lookup Tables ISAVI-0059R4'),
			Edit::field(6, 'AVWorkCategory')->tr()->describe('AV Work Category. "S" for an audiovisual work that is an episodic part of a series, or "F" for a film or any other single work.')->mustBeEntered()->mustBeIn(['S', 'F']),
			Edit::field(7, 'AVWorkTitle')->tr()->describe('AV work title. Must be present if local AV work title is absent.')
				->check(fn($r) => !$empty($r, 'AVWorkTitle') || !$empty($r, 'LocalAVWorkTitle')),
			Edit::field(9, 'LocalAVWorkTitle')->rr()->describe('Local AV work title should be provided only if the value differs from AV work title.')
				->check(fn($r) => $empty($r, 'LocalAVWorkTitle') || !$same($r, 'LocalAVWorkTitle', 'AVWorkTitle')),
			Edit::field(10, 'OriginalEpisodeTitle')->tr()->describe('Episode information is supplied only when the AV work category is "S"; original episode title must be present if local episode title is absent.')
				->when(fn($r) => $category($r) === 'S' && (!$empty($r, 'OriginalEpisodeTitle') || !$empty($r, 'LocalEpisodeTitle') || !$empty($r, 'OriginalEpisodeNumber') || !$empty($r, 'LocalEpisodeNumber')))
				->check(fn($r) => !$empty($r, 'OriginalEpisodeTitle') || !$empty($r, 'LocalEpisodeTitle')),
			Edit::field(12, 'LocalEpisodeTitle')->rr()->describe('Local episode title should be provided only if the value differs from the original episode title.')
				->check(fn($r) => $empty($r, 'LocalEpisodeTitle') || !$same($r, 'LocalEpisodeTitle', 'OriginalEpisodeTitle')),
			Edit::field(13, 'AVWorkCategory')->tr()->describe('If AV Work Category is "S" (series) at least one of the titles of the work must be present (AV work title, Local AV work title, Original episode title or Local episode title).')
				->when(fn($r) => $category($r) === 'S')
				->check(fn($r) => !$empty($r, 'AVWorkTitle') || !$empty($r, 'LocalAVWorkTitle') || !$empty($r, 'OriginalEpisodeTitle') || !$empty($r, 'LocalEpisodeTitle')),
			Edit::field(13.1, 'OriginalEpisodeTitle')->rr()->describe('Episode information (columns 11-14) is supplied only when the audiovisual work category is "S".')
				->when(fn($r) => $category($r) === 'F')
				->check(fn($r) => $empty($r, 'OriginalEpisodeTitle') && $empty($r, 'LocalEpisodeTitle') && $empty($r, 'OriginalEpisodeNumber') && $empty($r, 'LocalEpisodeNumber')),
			Edit::field(16, 'LocalEpisodeNumber')->rr()->describe('Local episode number should be provided only if the value differs from the original episode number.')
				->check(fn($r) => $empty($r, 'LocalEpisodeNumber') || !$same($r, 'LocalEpisodeNumber', 'OriginalEpisodeNumber')),
			Edit::field(17, 'TotalDuration')->tr()->describe('Total duration. If not zero, may not be less than music duration.')
				->check(fn($r) => !is_int($r->getTotalDuration()) || $r->getTotalDuration() === 0 || !is_int($r->getMusicDuration()) || $r->getTotalDuration() >= $r->getMusicDuration()),
			Edit::field(19, 'ProtectedMusicDuration')->tr()->describe('Protected music duration. If not zero, may not be greater than music duration.')
				->check(fn($r) => !is_int($r->getProtectedMusicDuration()) || $r->getProtectedMusicDuration() === 0 || !is_int($r->getMusicDuration()) || $r->getMusicDuration() === 0 || $r->getProtectedMusicDuration() <= $r->getMusicDuration()),
			Edit::field(20, 'CountryOfOriginTerritoryCode')->tr()->describe('Country of origin territory code. Must be a valid country code (or country group code) in the TIS database.')->mustMatchLookup(),
			Edit::field(21, 'CountryOfOriginTerritoryCodeValidFromDate')->tr()->describe('Country of origin territory code valid from date. Must be a valid date.')->mustBeValidDate(),
			Edit::field(23, 'CountryOfOriginTerritoryAbbreviatedNameValidFromDate')->tr()->describe('Country of origin territory abbreviated name valid from date. Must be a valid date.')->mustBeValidDate(),
			Edit::field(24, 'YearOfProduction')->tr()->describe('Year of production. May not be greater than the year portion of the SDN-7 accounting period end.')
				->check(function ($r) {
					$year = $r->getYearOfProduction();
					$sdn = self::sdnOf($r);
					$end = $sdn ? $sdn->getAccountingPeriodEnd() : null;
					return !is_int($year) || $year === 0 || !($end instanceof \DateTimeInterface) || $year <= (int) $end->format('Y');
				}),

			Edit::record(2)->rr()
				->describe('The Society AV work identifier must occur in at least one WEA record in the same file.')
				->when(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->hasTransmission() && CrdIndex::for($ctx)->countRecords('MWN') > 0)
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->isReferenced('API', $r->getSocietyAVWorkIdentifier())),
		];
	}

	public static function RPI(): array
	{
		return [
			Edit::field(1, 'RecordType')->tr()->describe('Record type. Use "RPI".')->mustEqual('RPI'),
			Edit::field(2, 'RecordedProductIdentifier')->tr()->describe('Recorded product identifier. Must be unique within this file.')
				->mustBeEntered()
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->declarations('RPI', $r->getRecordedProductIdentifier()) <= 1),
			Edit::field(3, 'ProductCatalogueNumber')->tr()->describe('Product catalogue number. Must be unique to the recorded product identifier.')
				->mustBeEntered()
				->check(function ($r) {
					$t = $r->getTransmission();
					if (!$t) {
						return true;
					}
					$mine = strtoupper(trim((string) $r->getProductCatalogueNumber()));
					foreach ($t->getSDNRecords('RPI') as $other) {
						if ($other !== $r && strtoupper(trim((string) $other->getProductCatalogueNumber())) === $mine
							&& self::identifierOf($other->getRecordedProductIdentifier()) !== self::identifierOf($r->getRecordedProductIdentifier())) {
							return sprintf('Catalogue number %s is used by recorded products %s and %s', $mine, $other->getRecordedProductIdentifier(), $r->getRecordedProductIdentifier());
						}
					}
					return true;
				}),
			Edit::field(4, 'SoundCarrierType')->tr()->describe('Sound carrier type. Must be a code defined in the BIEM "Standard Sound Carrier" table.')->external('BIEM Standard Sound Carrier table'),
			Edit::field(5, 'SoundCarrierTitle')->tr()->describe('Sound carrier title. Must be present.')->mustBeEntered(),
			Edit::field(6, 'SoundCarrierCountryOfOriginTerritoryCode')->tr()->describe('Sound carrier country of origin territory code. Must be a valid country code in the TIS database.')->mustMatchLookup(),
			Edit::field(7, 'SoundCarrierCountryOfOriginTerritoryCodeValidFromDate')->tr()->describe('Sound carrier country of origin territory code valid from date. Must be a valid date.')->mustBeValidDate(),
			Edit::field(9, 'SoundCarrierCountryOfOriginTerritoryAbbreviatedNameValidFromDate')->tr()->describe('Sound carrier country of origin territory abbreviated name valid from date. Must be a valid date.')->mustBeValidDate(),
			Edit::field(10, 'ProductTracks')->tr()->describe('Product tracks. Must be a number.')->mustBeNumeric(),
			Edit::field(11, 'PackQuantity')->tr()->describe('Pack quantity. Must be a number.')->mustBeNumeric(),
			Edit::field(12, 'ItemTracks')->tr()->describe('Item tracks. Must be a number.')->mustBeNumeric(),
			Edit::field(13, 'TrackProrateBasis')->tr()->describe('Track prorate basis. Must be one of "T" = by track, "D" = by duration, or "S" = by item/side.')->mustBeIn(['T', 'D', 'S']),
			Edit::field(14, 'ProductTotalDuration')->tr()->describe('Product total duration. Must be a number and must not be less than product music duration.')
				->mustBeValidTime()
				->check(fn($r) => !is_int($r->getProductTotalDuration()) || !is_int($r->getProductMusicDuration()) || $r->getProductTotalDuration() === 0 || $r->getProductTotalDuration() >= $r->getProductMusicDuration()),
			Edit::field(15, 'ProductMusicDuration')->tr()->describe('Product music duration. Must be a number.')->mustBeValidTime(),
			Edit::field(16, 'ReleaseDate')->tr()->describe('Release date. Must be a valid date, and must be less than SDN-6 accounting period start.')
				->mustBeValidDate()
				->check(function ($r) {
					$release = $r->getReleaseDate();
					$sdn = self::sdnOf($r);
					$start = $sdn ? $sdn->getAccountingPeriodStart() : null;
					return !($release instanceof \DateTimeInterface && $start instanceof \DateTimeInterface) || $release <= $start ? true : 'Release date is after the accounting period start';
				}),

			Edit::record(2)->rr()
				->describe('The Recorded product identifier must occur in at least one WER in the same file.')
				->when(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->hasTransmission() && CrdIndex::for($ctx)->countRecords('MWN') > 0)
				->check(fn($r, ValidationContext $ctx) => CrdIndex::for($ctx)->isReferenced('RPI', $r->getRecordedProductIdentifier())),
		];
	}
}
