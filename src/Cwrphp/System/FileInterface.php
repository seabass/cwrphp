<?php

declare(strict_types=1);

namespace Cwrphp\System;

use Cwrphp\Trait\ConfigTrait;

class FileInterface extends \Cwrphp\Root
{
	use ConfigTrait;

	private $Transmission;
	private $SequenceNumber;

	public function __construct()
	{
		parent::__construct();
	}



	public function loadTransmission(\Cwrphp\Model\Structure\Transmission $Transmission)
	{
		$this->Transmission = $Transmission;

	}



	public function setSequenceNumber(int $SequenceNumber)
	{
		$this->SequenceNumber = $SequenceNumber;
	}


	public function getFileBaseName()
	{
		if (!$this->Transmission) {
			return false;
		}

		/*
		CWyynnnnsss_rrr.Vxx

		CW – identifies a CWR file
		yy – identifies the year
		nnnn – is the sequence # assigned by the publisher
		sss – is the sender (2 or 3 char code for publisher, or the 3 digit code for society)
		rrr – is the receiver (2 or 3 char code for publisher, or the 3 digit code for society)
		Vxx – is the version
		*/



		$HDR_Record = $this->Transmission->__getRecord('HDR');
		$Year_2d = substr($HDR_Record->__getFieldFormattedValue('CreationDate'), 2, 2);

		$SendingEntityID = $this->Transmission->getSenderSocietyCode();
		$ReceivingEntityID = $this->Transmission->getReceiverSocietyCode();

		return sprintf(
			"CW%s%04d%s_%03d",
			$Year_2d,
			$this->SequenceNumber,
			$SendingEntityID,
			$ReceivingEntityID,
		);
	}

	public function getFileExtension()
	{
		if (!$this->Transmission) {
			return false;
		}

		$Version = $this->getConfig('CWR_VERSION');

		return sprintf(
			"V%02d",
			str_replace(".", "", (string) $Version),
		);
	}

	public function getFileName()
	{

		/*
		CWyynnnnsss_rrr.Vxx

		CW – identifies a CWR file
		yy – identifies the year
		nnnn – is the sequence # assigned by the publisher
		sss – is the sender (2 or 3 char code for publisher, or the 3 digit code for society)
		rrr – is the receiver (2 or 3 char code for publisher, or the 3 digit code for society)
		Vxx – is the version
		*/
		return $this->getFileBaseName() . '.' . $this->getFileExtension();
	}
}
