<?php

/**
 * This file is part of the CwrPHP package.
 *
 * (c) Sebastian Wolff <seabass88@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */


// Import Transmission from example 01
require('example-01-basic.php');


// cli export
//$app->enableDebugger();
echo $Transmission->getFormattedTextColored();
//echo $Transmission->getFormattedText();

