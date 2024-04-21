<?php

/**
 * This file is part of the CWRPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require(dirname(dirname(__FILE__)) . '/src/CWR/Application.php');

use CWR\Application;


$CWRTransmissionApplication = new Application;

/*
$Sender = new CWR\Sender; // Sender is an abstraction of an interested party
$Recipient = new CWR\Recipient; // Recipient is an abstraction of an interested party
*/

// Create the Transmission

$CWRTransmissionApplication->Transmission->setSenderType('PB');
$CWRTransmissionApplication->Transmission->setSenderName('MATERIA COLLECTIONS');
$CWRTransmissionApplication->Transmission->setSenderID(123456789);



