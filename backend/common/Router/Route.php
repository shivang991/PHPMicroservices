<?php

namespace App\Common\Router;

use App\Common\Http\HttpRequestMethod;
use App\Common\Http\HttpStatusCode;
use App\Common\Kernel\ResultWithImplementationErrors;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionUnionType;

class Route
{
    /**
     * Map of method name to respective callable
     * @var array<string, \Closure>
     */
    protected array $methodToCallables = [];


    /**
     * Map of method name to argument array
     * @var array<string, array{name:string,type:string}[]>
     */
    public array $methodToArguments = [];

    public function __construct(public URL $url) {}

    /**
     * Check if given URL represents the route URL with just the difference of parameter names
     */
    public function isURLSame(URL $other)
    {
        return $this->url->isSame($other);
    }


    public function getDynamicSize()
    {
        return $this->url->getDynamicSize();
    }

    /**
     * Get RouteMatch object if given uri is a match for the route url
     */
    public function getMatchOrNull(string $httpMethod, string $uri)
    {
        if (!$this->url->isMatch($uri)) return null;

        if (!array_key_exists($httpMethod, $this->methodToCallables)) {
            return RouteMatch::failureMethodNotAllowed();
        }

        $callable = $this->methodToCallables[$httpMethod];
        $arguments = $this->methodToArguments[$httpMethod];

        return RouteMatch::successMatch($this->url, $callable, $arguments);
    }

    /**
     * Add a handler for the given HTTP method
     */
    public function addHandler(HttpRequestMethod $httpMethod, URL $url, object $controllerInstance, string $methodName)
    {
        /**
         * @var ResultWithImplementationErrors<null>
         */
        $result = new ResultWithImplementationErrors();
        $hasImplementationErr = false;


        // Make sure the URL is the same as the one being added
        if (!$this->url->isSame($url)) {
            $result->addImplementationError("Cannot add handler because URLs do not match. \"$url\" !== \"$this->url\"");
            $hasImplementationErr = true;
        }

        $reflection = ReflectionMethod::createFromMethodName(get_class($controllerInstance) . "::$methodName");

        $routeUrlParams = $this->url->getParameterNames();
        $o2 = $url->getParameterNames();

        $arguments = [];
        foreach ($reflection->getParameters() as $parameter) {
            $name = $parameter->getName();
            $type = "string";
            $reflectionType = $parameter->getType();

            if ($reflectionType instanceof ReflectionUnionType) {
                $result->addImplementationError("Union types not allowed for handler parameters. Given: $reflectionType");
                $hasImplementationErr = true;
                continue;
            }
            if ($reflectionType instanceof ReflectionNamedType) {
                $type = $reflectionType->getName();
            }

            // if it is a URL param, ensure that type is one of string, bool, int or float 
            // and align parameter name with the "orignal" route URL
            $o2I = array_search($name, $o2);
            if ($o2I !== false) {
                $name = $routeUrlParams[$o2I];
            }

            $arguments[] = ["name" => $name, "type" => $type];
        }

        if (!$hasImplementationErr) {
            $this->methodToCallables[$httpMethod->value] = fn(array $args) => $controllerInstance->$methodName(...$args);
            $this->methodToArguments[$httpMethod->value] = $arguments;
        }

        return $result;
    }
}
