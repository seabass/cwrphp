<?php

declare(strict_types=1);

namespace Cwrphp\Validation\Profile;

use Cwrphp\Validation\Profile\Societies\GemaProfile;
use Cwrphp\Validation\Profile\Societies\TheMlcProfile;

/**
 * Looks up the SocietyProfile for a receiver code. The built-in registry holds the
 * profiles shipped with the library; register your own or replace it on the context.
 */
final class ProfileRegistry
{
	/**
	 * @var array<int, SocietyProfile> receiver code => profile
	 */
	private array $byReceiver = [];
	/**
	 * @var SocietyProfile[]
	 */
	private array $profiles = [];

	public static function builtIn(): self
	{
		$registry = new self();
		$registry->register(new TheMlcProfile());
		$registry->register(new GemaProfile());
		return $registry;
	}

	public static function empty(): self
	{
		return new self();
	}

	public function register(SocietyProfile $profile): self
	{
		$this->profiles[] = $profile;
		foreach ($profile->getReceiverCodes() as $code) {
			$this->byReceiver[(int) $code] = $profile; // later registrations win
		}
		return $this;
	}

	public function forReceiver(int $code): ?SocietyProfile
	{
		return $this->byReceiver[$code] ?? null;
	}

	/**
	 * Distinct profiles for a list of receiver codes.
	 *
	 * @param int[] $codes
	 * @return SocietyProfile[]
	 */
	public function forReceivers(array $codes): array
	{
		$found = [];
		foreach ($codes as $code) {
			$profile = $this->forReceiver((int) $code);
			if ($profile && !in_array($profile, $found, true)) {
				$found[] = $profile;
			}
		}
		return $found;
	}

	/**
	 * @return SocietyProfile[]
	 */
	public function all(): array
	{
		return $this->profiles;
	}
}
