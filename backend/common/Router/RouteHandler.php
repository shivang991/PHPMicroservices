<?php

declare(strict_types=1);

namespace App\Common\Router;

use App\Common\Http\HttpRequestMethod;
use Attribute;

#[Attribute]
class RouteHandler
{
    public function __construct(public HttpRequestMethod $method, public string $path) {}
}
