<?php

declare(strict_types=1);

namespace App\Common\Router;

use App\Common\Http\HttpStatusCode;
use Closure;
use Exception;

class RouteMatch
{

    /**
     * @param HttpStatusCode|null $failureHttpStatus
     * @param string|null $failureMessage
     * @param URL|null $url
     * @param Closure|null $closure
     * @param string[]|null $arguments
     */
    public function __construct(
        protected ?HttpStatusCode $failureHttpStatus,
        protected ?string $failureMessage,
        protected ?URL $url,
        protected ?Closure $closure,
        protected ?array $arguments,
    ) {}

    public static function failureMatchNotFound()
    {
        return new RouteMatch(
            HttpStatusCode::NOT_FOUND,
            "Resource not found",
            null,
            null,
            null
        );
    }

    public static function failureMethodNotAllowed()
    {
        return new RouteMatch(
            HttpStatusCode::METHOD_NOT_ALLOWED,
            "Method not allowed",
            null,
            null,
            null
        );
    }

    public static function successMatch(URL $url, Closure $closure, array $arguments)
    {
        return new RouteMatch(
            null,
            null,
            $url,
            $closure,
            $arguments
        );
    }

    public function isFailure()
    {
        return $this->closure === null || $this->arguments === null || $this->url === null;
    }

    public function isSuccess()
    {
        return $this->failureHttpStatus !== null || $this->failureMessage !== null;
    }


    public function getClosure(): Closure
    {
        if ($this->closure) return $this->closure;
        throw new Exception("Cannot get closure for a failed match");
    }

    public function getArguments(): array
    {
        if ($this->arguments) return $this->arguments;
        throw new Exception("Cannot get arguments for a failed match");
    }

    public function getURL(): URL
    {
        if ($this->url) return $this->url;
        throw new Exception("Cannot get URL object for a failed match");
    }

    public function getFailureMessage(): string
    {
        if ($this->failureMessage) return $this->failureMessage;
        throw new Exception("Cannot get failure message for a success match");
    }

    public function getFailureHttpStatus(): HttpStatusCode
    {
        if ($this->failureHttpStatus) return $this->failureHttpStatus;
        throw new Exception("Cannot get failure HTTP status for a success match");
    }
}
