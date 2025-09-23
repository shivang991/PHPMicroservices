<?php

namespace App\Common\Router;

use App\Common\Kernel\ResultWithImplementationErrors;
use ReflectionClass;

class Router
{

    /** @var Route[] */
    protected $routes = [];

    public function __construct() {}

    public function findRouteMatch(string $requestMethod, string $uri)
    {
        foreach ($this->routes as $route) {
            $match = $route->getMatchOrNull($requestMethod, $uri);
            if ($match) return $match;
        }

        return RouteMatch::failureMatchNotFound();
    }

    public function registerController(string $className)
    {
        /**
         * @var ResultWithImplementationErrors<null>
         */
        $result = new ResultWithImplementationErrors();
        $reflection = new ReflectionClass($className);

        $controllerInstance = new $className();

        foreach ($reflection->getMethods() as $method) {
            foreach ($method->getAttributes() as $attribute) {

                if ($attribute->getName() === RouteHandler::class) {
                    /** @var RouteHandler */
                    $routeData = $attribute->newInstance();

                    $urlResult = URL::fromString($routeData->path);

                    $route = array_find($this->routes, fn($route) => $route->isURLSame($urlResult->value));

                    if ($route === null) {
                        $route = new Route($urlResult->value);
                        $this->addRoute($route);
                    }

                    $addHandlerResult = $route->addHandler(
                        httpMethod: $routeData->method,
                        url: $urlResult->value,
                        methodName: $method->getName(),
                        controllerInstance: $controllerInstance,
                    );

                    $result
                        ->mergeImplementationErrors($urlResult)
                        ->mergeImplementationErrors($addHandlerResult);
                }
            }
        }
        return $result;
    }

    /**
     * Add a new route to the registered routes array
     * while maintaining ascendending order of parameter count
     */
    public function addRoute(Route $route)
    {
        // Find insert position using binary search
        $high = count($this->routes) - 1;
        $low = 0;

        $routeDynSize = $route->getDynamicSize();

        while ($high >= $low) {
            $m = (int)(($high + $low) / 2);

            if ($this->routes[$m]->getDynamicSize() > $routeDynSize) {
                $high = $m - 1;
                continue;
            }

            if ($this->routes[$m]->getDynamicSize() < $routeDynSize) {
                $low = $m + 1;
                continue;
            }

            $low = $m;
            break;
        }

        $insertPos = $low;
        $this->routes = array_merge(
            array_slice($this->routes, 0, $insertPos),
            [$route],
            array_slice($this->routes, $insertPos)
        );
    }
}
