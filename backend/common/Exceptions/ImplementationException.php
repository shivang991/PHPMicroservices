<?php

namespace App\Common\Exceptions;

use Exception;

/**
 * Exception thrown when the implementation is invalid
 */
class ImplementationException extends Exception
{
    public function __construct(string $message)
    {
        parent::__construct("[INVALID IMPLEMENTATION]: $message");
    }
}
