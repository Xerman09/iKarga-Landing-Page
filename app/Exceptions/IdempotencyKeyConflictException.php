<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Raised when an Idempotency-Key was already used for a different resource or tenant.
 * Callers must answer with a conflict and never replay the other record.
 */
class IdempotencyKeyConflictException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('This Idempotency-Key has already been used. Send a new key.');
    }
}
