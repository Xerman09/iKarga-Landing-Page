<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Raised when a fuel allowance workflow transition is not allowed from its current status.
 */
class AllowanceStateException extends RuntimeException
{
    public function __construct(public readonly string $currentStatus, string $message)
    {
        parent::__construct($message);
    }
}
