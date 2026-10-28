<?php

declare(strict_types=1);

namespace Cwrphp\Exception;

/**
 * Thrown when the transmission/group/transaction structure is used incorrectly
 * (e.g. creating a detail record under a parent that cannot hold it).
 */
class StructureException extends \Cwrphp\Exception {}
