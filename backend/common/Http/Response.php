<?php

declare(strict_types=1);

namespace App\Common\Http;

use App\Common\Router\RouteMatch;
use Throwable;

class Response
{
    public function __construct(
        protected string|array $content,
        protected HttpStatusCode $status,
        protected array $headers,
        protected $isStandardResponse = false,
    ) {}

    protected static function getDefaultHeaders()
    {
        return [];
    }

    public static function fromFailedRouteMatch(RouteMatch $routeMatch)
    {
        return new Response(
            content: getResponseArray(error: ["meessage" => $routeMatch->getFailureMessage()]),
            status: $routeMatch->getFailureHttpStatus(),
            headers: self::getDefaultHeaders(),
            isStandardResponse: true
        );
    }

    public static function fromThrowable(Throwable $throwable)
    {
        $content = getResponseArray(error: [
            "message" => $throwable->getMessage(),
            "trace" => isProd() ? null : $throwable->getTrace()
        ]);

        return new Response(
            content: $content,
            status: HttpStatusCode::INTERNAL_SERVER_ERROR,
            headers: self::getDefaultHeaders(),
            isStandardResponse: true
        );
    }


    public static function ok(array $data)
    {
        return new Response(
            content: getResponseArray($data),
            status: HttpStatusCode::OK,
            headers: self::getDefaultHeaders(),
            isStandardResponse: true
        );
    }

    public static function badRequest(array $data)
    {
        return new Response(
            content: getResponseArray($data),
            status: HttpStatusCode::BAD_REQUEST,
            headers: self::getDefaultHeaders(),
            isStandardResponse: true
        );
    }

    public static function internalServerError(string $error)
    {
        return new Response(
            content: getResponseArray(error: ["message" => $error]),
            status: HttpStatusCode::INTERNAL_SERVER_ERROR,
            headers: self::getDefaultHeaders(),
            isStandardResponse: true
        );
    }

    public function appendImplementationErrors(array $errList)
    {
        if (!is_array($this->content) || !$this->isStandardResponse || isProd()) return;
        $this->content["implementation_errors"] = $errList;
        return $this;
    }

    /**
     * Render the response
     */
    public function render()
    {
        http_response_code($this->status->value);
        foreach ($this->headers as $header => $value) {
            header("$header: $value");
        }
        if (is_array($this->content)) {
            renderJson($this->content);
            return;
        }
        echo $this->content;
    }
}
