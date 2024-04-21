<?php

/**
 * This file is part of the CWRPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace CWR\Traits;

use CWR;

trait RequiredParameterTrait
{
	/**
	 * M	Mandatory
	 * C	Conditional
	 * O	Optional
	 */

	const AVAILABLE_CHOICES = ['M', 'C', 'O'];

	protected $data = "O"; // default

	
	public function __construct($value = null) {
		if($value) {
			$this->setRequired($value);
		}
		return $this;
	}

	public function setRequired(string $value = '')
	{
		// TODO: catch bad data

		switch (strtoupper((string) $value)) {
			case true:
			case 1:
			case 'M':
				$this->data = "M";
				break;

			case 'C':
				$this->data = "C";
				break;
			
			// false, 0, defaults
			default:
				$this->data = 'O';
				break;
		}
	}


	// Link conditions here?


	public function getRequired()
	{
		return $this->data;
	}
}
