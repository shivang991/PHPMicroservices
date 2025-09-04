<?php

declare(strict_types=1);

use App\Common\Exceptions\HttpException;

/**
 * Render a json response
 */
function renderJson(array $data)
{
    header('Content-Type: application/json');
    $json = json_encode($data);
    if ($json === false) {
        $err = json_last_error_msg();
        echo "{\"error\":\"json encode failed with error: $err\"}";
        return;
    }

    echo $json;
}

function renderThrowable(Throwable $throwable)
{
    $statusCode = 500;

    if ($throwable instanceof HttpException) {
        $statusCode = $throwable->getHttpStatusCode();
    }

    http_response_code($statusCode);

    if (isProd()) {
        renderJson([
            "error" => [
                "message" => $throwable->getMessage()
            ],
            "data" => null
        ]);
        return;
    }

    renderJson([
        "error" => [
            "message" => $throwable->getMessage(),
            "trace" => $throwable->getTrace()
        ],
        "data" => null
    ]);
}
