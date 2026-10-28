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

use League\CLImate\CLImate;
use Cwrphp\Validation\Edit;
use Cwrphp\Validation\TransmissionValidator;
use Cwrphp\Validation\ValidationContext;
use Cwrphp\Validation\Profile\ProfileRegistry;
use Cwrphp\Validation\Profile\ProfileRule;
use Cwrphp\Validation\Profile\SocietyProfile;
use Cwrphp\Validation\Profile\VersionRange;

$climate = new CLImate();
$validator = new TransmissionValidator();

$show = function ($report) use ($climate) {
	$climate->out($report->getSummary());
	foreach ($report as $violation) {
		$climate->error((string) $violation);
	}
	$climate->br();
};


/**
 * =================================================================
 * Society profiles
 * =================================================================
 * A SocietyProfile holds what a receiver requires beyond the CWR specification:
 * accepted versions, extra edits, suppressed or overridden spec edits and FR
 * defaults. Rules can be scoped to a format/version/revision. Profiles are
 * selected automatically from the receiver code of the file.
 * */
$climate->border();
$climate->out('Built-in profiles');
$climate->border();
foreach (ProfileRegistry::builtIn()->all() as $profile) {
	$climate->out(sprintf(
		'%s (society %03d, receivers %s) accepts %s',
		$profile->getName(),
		$profile->getSocietyCode(),
		implode('/', array_map(fn($c) => sprintf('%03d', $c), $profile->getReceiverCodes())),
		implode(', ', array_map('strval', $profile->getAcceptedVersions())) ?: 'any version',
	));
	$climate->comment('  source: ' . $profile->getSource());
}
$climate->br();


/**
 * =================================================================
 * Sending to The MLC (receiver 034)
 * =================================================================
 * */
$climate->border();
$climate->out('Validated for The MLC (034): valid registration');
$climate->border();
$Transmission->setReceiverSocietyCode('034');
$show($validator->validate($Transmission, ValidationContext::forTransmission($Transmission)->setReportUnverifiable(false)));

$climate->border();
$climate->out('Validated for The MLC: controlled publisher is a placeholder, territory is Germany only');
$climate->border();
$SPU_1->setPublisherName('COPYRIGHT CONTROL');
$SPT_1->setTISNumericCode(276);
$show($validator->validate($Transmission, ValidationContext::forTransmission($Transmission)->setReportUnverifiable(false)));
$SPU_1->setPublisherName('Materia Collections');
$SPT_1->setTISNumericCode(2136);


/**
 * =================================================================
 * Version acceptance
 * =================================================================
 * */
$climate->border();
$climate->out('GEMA accepts CWR 2.2 only; pretend this is a 2.1 file');
$climate->border();
$ctx = ValidationContext::forTransmission($Transmission)->setReceivingSocieties('035')->setFileVersion(2.1)->setFileRevision(null)->setReportUnverifiable(false);
$show($validator->validate($Transmission, $ctx));


/**
 * =================================================================
 * Your own profile
 * =================================================================
 * Rules may be limited to a version or revision; the same class will later
 * carry CRD rules via VersionRange::crd().
 * */
$climate->border();
$climate->out('A custom profile: house rules, version-scoped');
$climate->border();

$house = new class extends SocietyProfile {
	public function getSocietyCode(): int
	{
		return 999;
	}
	public function getName(): string
	{
		return 'HOUSE';
	}
	public function getAcceptedVersions(): array
	{
		return [VersionRange::cwr(2.2)->revisions(1, 2)];
	}
	public function rules(): array
	{
		return [
			// This receiver tolerates publishers owning more than 50% PR
			ProfileRule::suppress('SPU-F13', 'NWR-T4'),
			// ... but insists on an ISWC from CWR 2.2 on
			ProfileRule::add('NWR', Edit::field(1, 'ISWC')->tr()->describe('ISWC is required by this receiver')->mustBeEntered())
				->forVersions(VersionRange::cwr()->from(2.2)),
			// and applies "Y" instead of "N" when Shares Change is invalid
			ProfileRule::default('SPT-F11', 'Y'),
		];
	}
};

$ctx = ValidationContext::forTransmission($Transmission)->setProfiles($house)->setReportUnverifiable(false);
$NWR->setISWC(null);
$show($validator->validate($Transmission, $ctx));
$NWR->setISWC("T-924.031.300-2");

// Register it for a receiver code so it is picked up automatically
$registry = ProfileRegistry::builtIn()->register($house);
$ctx = ValidationContext::forTransmission($Transmission)->setReceivingSocieties(999)->setProfileRegistry($registry)->setReportUnverifiable(false);
$climate->out('Profiles in force for receiver 999: ' . implode(', ', array_map(fn($p) => $p->getName(), $ctx->getProfiles())));
