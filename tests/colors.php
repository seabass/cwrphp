<?php

/**
 * This file is part of the CwrPHP package.
 * 
 * (c) Sebastian Wolff <seabass88@gmail.com>
 * 
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

require(dirname(dirname(__FILE__)) . '/bootstrap.php');
Cwr\Bootstrap::init();

use Codedungeon\PHPCliColors\Color;
use Cwr\Output\DataElementColorFormatter;
$colors = [
    'white',
    'red',
    'blue',
    'green',
    'cyan',
    'yellow',
    'magenta',
    'gray',
    'purple',
];

foreach ($colors as $colorItem) {
    $method = $colorItem;
    $bold_method = 'bold_' . $colorItem;
    $light_method = 'light_' . $colorItem;
    $bg_method = 'bg_' . $colorItem;

    echo Color::$method() . $method . '  '
        . Color::reset()
        . Color::$bold_method() . $bold_method . '  '
        . Color::reset()
        . Color::$light_method() . $light_method . '  '
        . Color::reset()
        . Color::$bg_method() . $bg_method . '  '
        . Color::reset()
        . Color::$bg_method(true) . $bg_method . '(true)'
        . Color::black() . 'black()' . '  '
        . Color::reset()
        . PHP_EOL;
}
/*
foreach ($colors as $colorItem) {
    $method = $colorItem;
    $bold_method = 'bold_' . $colorItem;
    $light_method = 'light_' . $colorItem;
    $bg_method = 'bg_' . $colorItem;

    echo Color::$method() . "Regular {$colorItem}, "
        . Color::reset()
        . Color::$bold_method() . "Bold {$colorItem}, "
        . Color::reset()
        . Color::$light_method() . "Light {$colorItem}, "
        . Color::reset()
        . Color::$bg_method() . "Background {$colorItem}, "
        . Color::reset()
        . Color::$bg_method(true) . "Bold White on Background {$colorItem}, "
        . Color::black() . "Black on Background {$colorItem}"
        . Color::reset()
        . PHP_EOL;
}
*/
exit;