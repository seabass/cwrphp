<?php

declare(strict_types=1);

namespace Cwrphp\Exception;

/**
 * Thrown when a caller passes a value the library cannot accept
 * (bad format code, bad required code, unknown record type, ...).
 */
class InvalidArgumentException extends \Cwrphp\Exception {}
