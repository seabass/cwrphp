<?php

declare(strict_types=1);

namespace Cwrphp\System;

class FileInterface extends Root
{
	private $Transmission;

	public $file_version
	public $creation_date
	public $submitter_code;
	public $receiver_society;

	public function __construct()
	{
		parent::__construct();

		$this->file_version = 1;
	}



	public function loadTransmission(\Cwrphp\Model\Structure\Transmission $Transmission)
	{
		$this->Transmission = $Transmission;

		// Update creation_date from Transmission
	}



	public function setFileContents(string $FileContents)
	{
		$this->$FileContents = $FileContents;

	}

	public function getFilename()
	{

		/*
		CWyynnnnsss_rrr.Vxx

		CW: Header indicating it is a CWR file.
		yy: Year.
		nnnn: Sequence.
		sss: Sender. 2 or 3 digits.
		rrr: Receiver. 2 or 3 digits.
		xx: Version of the CWR standard (version x.x).
		*/
		return sprintf(
			"CW%s%04d%s_%03d.V%02d",
			substr($this->creation_date, 2, 2),
			$this->file_version,
			$this->submitter_code,
			$this->receiver_society,
			str_replace(".", "", $this->getConfig('CWR_Version'))
		);
	}
}