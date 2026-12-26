<?php

declare(strict_types=1);

namespace Cwrphp\Model\CWR21\Structure;

use Cwrphp\Model;
use Cwrphp\Model\CWR21\Record as Record;
use Cwrphp\Model\CWR21\GenericDataStructure\Collection;
use Cwrphp\Model\CWR21\Structure\Group as Group;
use Cwrphp\Model\CWR21\Entity as Entity;

final class Transmission extends \Cwrphp\Model\Transmission
{
	public $SendingEntity;
	public $ReceivingEntity;

	/**
	 * CWR version this model implements.
	 */
	public const CWR_VERSION = 2.1;

	public function getCwrVersion(): float
	{
		return self::CWR_VERSION;
	}

	public function __construct()
	{
		parent::__construct();

		$this->SendingEntity = new \Cwrphp\Model\CWR21\Entity\SendingEntity($this);
		$this->ReceivingEntity = new \Cwrphp\Model\CWR21\Entity\ReceivingEntity($this);


		// Create Records and Structures (in order of export)
		$this->_addRecord('HDR', new Record\ControlRecord\HDR($this));
		$this->_addStructure('Groups', new Collection());
		$this->_addRecord('TRL', new Record\ControlRecord\TRL($this));
	}



	public function createGroup($TransactionType)
	{
		// Transaction types of CWR 2.1: AGR | NWR | REV | ISW | EXC | ACK

		$Group = new Group($this, $TransactionType);
		$this->_data[Model::MODEL_TYPE_STRUCTURE]['Groups'][] = $Group;

		$GroupID = $this->iterateGroupID();
		$Group->setGroupID($GroupID);

		return $Group;
	}

}
