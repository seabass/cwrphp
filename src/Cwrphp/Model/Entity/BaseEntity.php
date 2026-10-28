<?php

declare(strict_types=1);

namespace Cwrphp\Model\Entity;

use Cwrphp\LookupProcessor;

/**
 * A party to a transmission (sender or receiver): publisher, society, agency or writer.
 * Shared by every exchange format; the HDR of each format reads its values.
 */
class BaseEntity
{
	private $EntityName;
	private $EntityType; // PB, SO, AA, WR
	private $EntityID; // IPI name number or society code
	private $EntitySocietyCode;

	private $ContactName;
	private $ContactID;

	public function __construct()
	{
	}

	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getEntityType()
	{
		return $this->EntityType;
	}

	public function getEntityName()
	{
		return $this->EntityName;
	}

	public function getEntityID()
	{
		return $this->EntityID;
	}

	public function getEntitySocietyCode()
	{
		return $this->EntitySocietyCode;
	}

	public function getContactName()
	{
		return $this->ContactName;
	}

	public function getContactID()
	{
		return $this->ContactID;
	}

	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setEntityType($EntityType)
	{
		$EntityType = strtoupper((string) $EntityType);
		if ((new LookupProcessor('SenderType'))->findValue($EntityType)) {
			$this->EntityType = $EntityType;
		}
		return $this;
	}

	public function setEntityName($EntityName)
	{
		$this->EntityName = strtoupper((string) $EntityName);
		return $this;
	}

	public function setEntityID($EntityID)
	{
		$this->EntityID = (int) $EntityID;
		return $this;
	}

	public function setEntitySocietyCode($EntitySocietyCode)
	{
		$this->EntitySocietyCode = strtoupper((string) $EntitySocietyCode);
		return $this;
	}

	public function setContactName($ContactName)
	{
		$this->ContactName = strtoupper((string) $ContactName);
		return $this;
	}

	public function setContactID($ContactID)
	{
		$this->ContactID = (int) $ContactID;
		return $this;
	}
}
