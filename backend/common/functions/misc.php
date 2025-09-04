<?php

/**
 * Dump the given variable.
 */
function dd(mixed $data)
{
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
}

/**
 * Get the absolute path to the given file.
 */
function basePath(string $path = ""): string
{
    return dirname(__DIR__, 2) . str_replace('/', DIRECTORY_SEPARATOR, '/' . $path);
}

/**
 * Find the first element in the array that satisfies the given callback.
 *
 * @param array $array
 * @param callable $callback
 * @return mixed|null
 */
function array_find(array $array, callable $callback)
{
    foreach ($array as $key => $value) {
        if ($callback($value)) {
            return $value;
        }
    }
    return null;
}
