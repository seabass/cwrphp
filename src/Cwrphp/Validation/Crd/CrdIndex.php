<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Crd;

use Cwrphp\Model\Crd\Structure\Transmission;
use Cwrphp\Validation\ValidationContext;

/**
 * Cross-record facts of one CRD file, built once per validation and shared by the edits
 * (CRD is a forward-reference model: SDN details declare identifiers that MWN details use).
 *
 * Identifiers are compared through Transmission::normaliseIdentifier() (trimmed, upper
 * case, numeric identifiers without leading zeros).
 */
final class CrdIndex
{
	private ?Transmission $transmission;

	/**
	 * @var array<string, array<string, int>> kind => normalised identifier => number of declarations
	 */
	private array $declared = ['ESI' => [], 'IPI' => [], 'API' => [], 'RPI' => [], 'CCR' => []];
	/**
	 * @var array<string, array<string, true>> kind => normalised identifier => referenced
	 */
	private array $referenced = ['ESI' => [], 'IPI' => [], 'API' => [], 'RPI' => []];
	/**
	 * @var array<string, true> currencies used by amount-carrying records (upper case)
	 */
	private array $currencies = [];
	/**
	 * @var array<string, int> normalised work identifier + composite identifier => occurrences
	 */
	private array $works = [];
	/**
	 * @var array<string, int> normalised reference identifiers (rule C) => occurrences
	 */
	private array $references = [];
	/**
	 * @var array<string, int> record type => count across the file
	 */
	private array $recordCounts = [];
	/**
	 * @var string[] transaction types of the groups in file order
	 */
	private array $groupTypes = [];

	public static function for(ValidationContext $ctx): self
	{
		return $ctx->memo('crd.index', fn() => new self($ctx->getTransmission()));
	}

	public function __construct($transmission)
	{
		$this->transmission = $transmission instanceof Transmission ? $transmission : null;
		if ($this->transmission) {
			$this->build();
		}
	}

	public function hasTransmission(): bool
	{
		return $this->transmission !== null;
	}

	public function getTransmission(): ?Transmission
	{
		return $this->transmission;
	}

	private function build(): void
	{
		foreach ($this->transmission->getGroups() as $group) {
			$this->groupTypes[] = $group->getTransactionType();
			foreach ($group->getTransactions() as $header) {
				$this->count($header->getRecordType());
				$this->visit($header);
				foreach ($header->getDetailRecords() as $record) {
					$this->count($record->getRecordType());
					$this->visit($record);
				}
			}
		}
	}

	private function count(string $type): void
	{
		$this->recordCounts[$type] = ($this->recordCounts[$type] ?? 0) + 1;
	}

	private function visit($r): void
	{
		$type = $r->getRecordType();
		switch ($type) {
			case 'CCR':
				$this->declare('CCR', $r->getCurrencyCode());
				break;
			case 'ESI':
				$this->declare('ESI', $r->getExploitationSourceIdentifier());
				break;
			case 'IPI':
				$this->declare('IPI', $r->getInterestedPartyNumber());
				break;
			case 'API':
				$this->declare('API', $r->getSocietyAVWorkIdentifier());
				break;
			case 'RPI':
				$this->declare('RPI', $r->getRecordedProductIdentifier());
				break;
			case 'MWN':
				$key = Transmission::normaliseIdentifier($r->getSocietyWorkIdentifier()) . '|' . Transmission::normaliseIdentifier($r->getCompositeWorkIdentifier());
				$this->works[$key] = ($this->works[$key] ?? 0) + 1;
				break;
			case 'MIP':
				$this->refer('IPI', $r->getInterestedPartyNumber());
				$this->refer('IPI', $r->getNationalAdministratorNumber());
				break;
			case 'ICC':
				$this->refer('IPI', $r->getInterestedPartyNumber());
				$this->refer('ESI', $r->getExploitationSourceIdentifier());
				$this->currency($r->getCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'ADJ':
				$this->refer('API', $r->getOriginalContainerIdentifier());
				$this->refer('RPI', $r->getOriginalContainerIdentifier());
				if ($r->hasField('OriginalExploitationSourceIdentifier')) {
					$this->refer('ESI', $r->getOriginalExploitationSourceIdentifier());
				}
				$this->currency($r->getAdjustmentCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'FEO':
				$this->currency($r->getCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'WEP':
				$this->refer('ESI', $r->getExploitationSourceIdentifier());
				$this->currency($r->getCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'WEA':
				$this->refer('ESI', $r->getExploitationSourceIdentifier());
				$this->refer('API', $r->getSocietyAVWorkIdentifier());
				if ($r->hasField('RecordedProductNumber')) {
					$this->refer('RPI', $r->getRecordedProductNumber());
				}
				$this->currency($r->getCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'WER':
				$this->refer('ESI', $r->getExploitationSourceIdentifier());
				$this->refer('RPI', $r->getRecordedProductNumber());
				if ($r->hasField('SocietyAVWorkIdentifier')) {
					$this->refer('API', $r->getSocietyAVWorkIdentifier());
				}
				$this->currency($r->getCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'WBI':
				$this->currency($r->getCurrency());
				$this->reference($r->getReferenceIdentifier());
				break;
			case 'AHP':
				$this->refer('IPI', $r->getInterestedPartyNumber());
				$this->currency($r->getCurrency());
				break;
		}
	}

	private function declare(string $kind, $id): void
	{
		$key = Transmission::normaliseIdentifier($id);
		if ($key !== '') {
			$this->declared[$kind][$key] = ($this->declared[$kind][$key] ?? 0) + 1;
		}
	}

	private function refer(string $kind, $id): void
	{
		$key = Transmission::normaliseIdentifier($id);
		if ($key !== '') {
			$this->referenced[$kind][$key] = true;
		}
	}

	private function currency($code): void
	{
		$code = strtoupper(trim((string) $code));
		if ($code !== '') {
			$this->currencies[$code] = true;
		}
	}

	private function reference($id): void
	{
		$key = Transmission::normaliseIdentifier($id);
		if ($key !== '') {
			$this->references[$key] = ($this->references[$key] ?? 0) + 1;
		}
	}

	// --- queries

	/**
	 * Whether an identifier was declared by a record of that kind (ESI, IPI, API, RPI, CCR).
	 */
	public function isDeclared(string $kind, $id): bool
	{
		return isset($this->declared[$kind][Transmission::normaliseIdentifier($id)]);
	}

	/**
	 * Number of records declaring the identifier (duplicates when > 1).
	 */
	public function declarations(string $kind, $id): int
	{
		return $this->declared[$kind][Transmission::normaliseIdentifier($id)] ?? 0;
	}

	/**
	 * Whether an identifier declared in the SDN group is used by at least one record.
	 */
	public function isReferenced(string $kind, $id): bool
	{
		return isset($this->referenced[$kind][Transmission::normaliseIdentifier($id)]);
	}

	/**
	 * Currencies used by amount-carrying records, upper case, without the SDN remittance currency.
	 */
	public function currenciesOtherThan(?string $remittance): array
	{
		$remittance = strtoupper(trim((string) $remittance));
		return array_values(array_filter(array_keys($this->currencies), fn($c) => $c !== $remittance));
	}

	/**
	 * How often a work (society work identifier + composite identifier) occurs as an MWN.
	 */
	public function workOccurrences($workId, $compositeId): int
	{
		return $this->works[Transmission::normaliseIdentifier($workId) . '|' . Transmission::normaliseIdentifier($compositeId)] ?? 0;
	}

	/**
	 * How often a reference identifier (rule C) is used in the file.
	 */
	public function referenceOccurrences($id): int
	{
		return $this->references[Transmission::normaliseIdentifier($id)] ?? 0;
	}

	public function countRecords(string $type): int
	{
		return $this->recordCounts[$type] ?? 0;
	}

	/**
	 * @return string[] group transaction types in file order
	 */
	public function getGroupTypes(): array
	{
		return $this->groupTypes;
	}
}
