<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR22\Structure;

use Cwrphp\Model;
use Cwrphp\Model\CWR22\Record as Record;
use Cwrphp\Model\CWR22\GenericDataStructure\Collection;
use Cwrphp\Model\CWR22\Structure\Group as Group;
use Cwrphp\Model\CWR22\Entity as Entity;

final class Transmission extends \Cwrphp\Model\Transmission
{
	public $SendingEntity;
	public $ReceivingEntity;

	/** CWR version this model implements. */
	public const CWR_VERSION = 2.2;

	public function getCwrVersion(): float
	{
		return self::CWR_VERSION;
	}

	public function __construct()
	{
		parent::__construct();

		$this->SendingEntity = new \Cwrphp\Model\CWR22\Entity\SendingEntity($this);
		$this->ReceivingEntity = new \Cwrphp\Model\CWR22\Entity\ReceivingEntity($this);


		// Create Records and Structures (in order of export)
		$this->_addRecord('HDR', new Record\ControlRecord\HDR($this));
		$this->_addStructure('Groups', new Collection());
		$this->_addRecord('TRL', new Record\ControlRecord\TRL($this));
	}



	public function createGroup($TransactionType)
	{
		// TODO: verify $TransactionType, should be AGR | NWR | REV | | ISW | ACK

		$Group = new Group($this, $TransactionType);
		$this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'][] = $Group;

		$GroupID = $this->iterateGroupID();
		$Group->setGroupID($GroupID);

		return $Group;
	}

}
