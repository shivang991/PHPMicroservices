<?php

namespace App\Common\Router;

use App\Common\Exceptions\HttpException;
use Exception;
use ReflectionClass;

class Router
{

    /** @var Route[] */
    protected $routes = [];

    public function handleRequest()
    {
        $requestMethod = $_SERVER["REQUEST_METHOD"];
        $uri = parse_url($_SERVER["REQUEST_URI"])["path"];

        foreach ($this->routes as $route) {
            if ($route->isMatch($uri)) {
                $route->callHandler($requestMethod, $uri);
                return;
            }
        }

        throw HttpException::notFound();
    }

    public function registerController(string $className)
    {
        $reflection = new ReflectionClass($className);

        $controllerInstance = new $className();

        foreach ($reflection->getMethods() as $method) {

            foreach ($method->getAttributes() as $attribute) {

                if ($attribute->getName() === RouteHandler::class) {
                    /** @var RouteHandler */
                    $routeData = $attribute->newInstance();

                    $url = new URL($routeData->path);

                    $route = array_find($this->routes, fn($route) => $route->isURLSame($url));

                    if ($route === null) {
                        $route = new Route($url);
                        $this->addRoute($route);
                    }

                    $route->addHandler(
                        httpMethod: $routeData->method,
                        url: $url,
                        methodName: $method->getName(),
                        controllerInstance: $controllerInstance,
                    );
                }
            }
        }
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
            $m = ($high + $low) / 2;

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
