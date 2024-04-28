<?php

declare(strict_types=1);

namespace Cwrphp\Model\Entity;

use \Cwrphp\Model;
use \Cwrphp\Data\DataElement;
use \Cwrphp\Trait\PrefixHeader;
use Respect\Validation\Rules;
use \Cwrphp\LookupProcessor;
use Respect\Validation\Exceptions\NestedValidationException;


class BaseEntity extends Model
{
	// Publisher/Society
	private $EntityName;
	private $EntityType; // PB, SO, AA
	private $EntityID; // IPI Number
	private $EntitySocietyCode;

	// Contact
	private $ContactName;
	private $ContactID;

	public function __construct()
	{
		parent::__construct();
	}



	/**
	 * ==============================================
	 * GETTERS
	 * ==============================================
	 */
	public function getEntityType() {
		return $this->EntityType;
	}

	public function getEntityName() {
		return $this->EntityName;
	}

	public function getEntityID() {
		return $this->EntityID;
	}

	public function getEntitySocietyCode() {
		return $this->EntitySocietyCode;
	}

	public function getContactName() {
		return $this->ContactName;
	}

	public function getContactID() {
		return $this->ContactID;
	}

	/**
	 * ==============================================
	 * SETTERS
	 * ==============================================
	 */
	public function setEntityType($EntityType)
	{

		$LookupProcessor = new LookupProcessor('SenderType');

		$EntityType = strtoupper((string) $EntityType);

		$foundValue = $LookupProcessor->findValue($EntityType);
		if($foundValue)
		{
			$this->EntityType = strtoupper((string) $EntityType);
		} else
		{
			// throw stuff around
		}
	}

	public function setEntityName($EntityName)
	{
		$this->EntityName = strtoupper((string) $EntityName);
	}

	public function setEntityID($EntityID)
	{
		$this->EntityID = (int) $EntityID;
	}

	public function setEntitySocietyCode($EntitySocietyCode)
	{
		$this->EntitySocietyCode = strtoupper((string) $EntitySocietyCode);
	}

	public function setContactName($ContactName)
	{
		$this->ContactName = strtoupper((string) $ContactName);
	}

	public function setContactID($ContactID)
	{
		$this->ContactID = (int) $ContactID;
	}

}