<?php

declare(strict_types=1);

namespace App\Common\Router;

use Closure;

class RouteMatch
{

    /**
     * Summary of __construct
     * @param \Closure $closure
     * @param array{name:string, type: string}[] $arguments
     * @param \App\Common\Router\URL $url
     */
    public function __construct(public Closure $closure, public array $arguments, public URL $url) {}
}
