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

	/**
	 * CWR version this model implements.
	 */
	public const CWR_VERSION = 2.2;

	/**
	 * CWR 2.2 revisions this model writes and reads. Revisions only append fields (Rev3:
	 * NWR/REV/ISW/EXC revocation, anomalous work and AI fields, PWR relinquishment) or reinterpret
	 * existing ones (Rev3: HDR Sender Type + Sender ID read as one SenderIdentifier).
	 */
	public const REVISIONS = [0, 1, 2, 3];

	/**
	 * First revision with the Rev3 changes (CWR19-1070R3).
	 */
	public const REVISION_3 = 3;

	public function getCwrVersion(): float
	{
		return self::CWR_VERSION;
	}

	/**
	 * The revision this file declares in HDR (parsed value, or the CWR_REVISION setting for a
	 * transmission being built); null when the HDR leaves it blank.
	 */
	public function getFileRevision(): ?int
	{
		$hdr = $this->_data[Model::MODEL_TYPE_RECORD]['HDR'] ?? null;
		if (!$hdr) {
			return null;
		}
		$value = $hdr->field('Revision')->getRawValue();
		return is_int($value) ? $value : null;
	}

	/**
	 * Write this transmission as the given CWR 2.2 revision (HDR Revision), independent of the
	 * CWR_REVISION setting. Revision 3 adds the Rev3 fields and the SenderIdentifier HDR.
	 */
	public function setFileRevision(int $revision)
	{
		if (!in_array($revision, self::REVISIONS, true)) {
			throw new \Cwrphp\Exception\InvalidArgumentException("CWR 2.2 revision {$revision} is not implemented");
		}
		$element = $this->_data[Model::MODEL_TYPE_RECORD]['HDR']->field('Revision');
		$element->setValue($revision);
		$element->disableDynamicValue();
		return $this;
	}

	/**
	 * Whether this file follows CWR 2.2 Revision 3 or later.
	 */
	public function isRevision3(): bool
	{
		$revision = $this->getFileRevision();
		return $revision !== null && $revision >= self::REVISION_3;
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
