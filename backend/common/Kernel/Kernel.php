<?php

declare(strict_types=1);

namespace App\Common\Kernel;

use App\Common\Http\Request;
use App\Common\Http\Response;
use App\Common\Router\Router;
use App\Common\ServiceContainer\ServiceContainer;

class Kernel
{

    protected Router $router;
    protected ServiceContainer $serviceContainer;

    /**
     * @var array[][]
     */
    protected array $implementationErrors = [];

    public function __construct()
    {
        $this->router = new Router();
        $this->serviceContainer = new ServiceContainer();
    }

    public function registerController(string $className)
    {
        $result = $this->router->registerController($className);
        $this->implementationErrors[] = $result->getImplementationErrors();
    }

    public function registerService(string $serviceClass)
    {
        $this->serviceContainer->registerService($serviceClass);
    }

    public function handleRequest()
    {
        $request = new Request();

        $match = $this->router->findRouteMatch($request->getMethodName(), $request->getPath());

        if ($match->isFailure()) {
            Response::fromFailedRouteMatch($match)
                ->appendImplementationErrors($this->implementationErrors)
                ->render();
            return;
        }

        $urlParams = $match->getURL()->extractParameters($request->getPath());

        // Resolve parameters
        $args = [];
        foreach ($match->getArguments() as $argument) {
            // Resolve route parameters
            if (array_key_exists($argument["name"], $urlParams)) {
                $argV = $urlParams[$argument["name"]];

                if (
                    $argument["type"] !== "string" &&
                    $argument["type"] !== "int" &&
                    $argument["type"] !== "float" &&
                    $argument["type"] !== "bool"
                ) {
                }

                settype($argV, $argument["type"]);
                array_push($args, $argV);
                continue;
            }

            // Resolve services
            if ($this->serviceContainer->isRegistered($argument["type"])) {
                array_push($args, $this->serviceContainer->resolveService($argument["type"]));
                continue;
            }

            // Resolve the Request object
            if ($argument["type"] === Request::class) {
                array_push($args, $request);
                continue;
            }

            Response::internalServerError("Cannot resolve parameter {$argument["name"]}, type: {$argument["type"]}")
                ->appendImplementationErrors(...$this->implementationErrors)
                ->render();
            return;
        }

        $returnVal = call_user_func($match->getClosure(), $args);

        if ($returnVal instanceof Response) {
            $returnVal
                ->appendImplementationErrors(...$this->implementationErrors)
                ->render();
            return;
        }

        if (is_array($returnVal)) {
            renderJson($returnVal);
            return;
        }

        if (is_string($returnVal)) {
            echo $returnVal;
            return;
        }
    }
}
