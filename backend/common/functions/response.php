<?php

declare(strict_types=1);

/**
 * Render a json response
 */
function renderJson(array $data)
{
    header('Content-Type: application/json');
    $json = json_encode($data);
    if ($json === false) {
        $err = json_last_error_msg();
        echo "{\"error\":{\"message\":\"json encode failed with error: $err\"}}";
        return;
    }

    echo $json;
}

/**
 * Get standard api response associative array
 * @param array $data
 * @param array{message:string,trace:array}|null $error
 * @return array{data: array|null, error: array|null}
 */
function getResponseArray(?array $data = null, ?array $error = null)
{
    return [
        "data" => $data,
        "error" => $error
    ];
}
