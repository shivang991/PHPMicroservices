<?php

declare(strict_types=1);

namespace App\Common\Router;

use Attribute;

#[Attribute]
class RouteHandler
{
    public function __construct(public string $method, public string $path) {}
}
