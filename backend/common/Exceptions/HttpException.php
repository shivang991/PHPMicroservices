<?php

namespace App\Common\Exceptions;

use Exception;

class HttpException extends Exception
{
    public function __construct(string $message, protected int $httpStatusCode = 500)
    {
        parent::__construct($message, $httpStatusCode);
    }

    public function getHttpStatusCode()
    {
        return $this->httpStatusCode;
    }

    public static function notFound(string $message = "Resource Not Found")
    {
        return new HttpException($message, 404);
    }

    public static function methodNotAllowed(string $providedMethod)
    {
        return new HttpException("$providedMethod is not allowed for the requested resource", 405);
    }

    public static function internalServerError(string $message = "Internal Server Error")
    {
        return new HttpException($message);
    }
}
