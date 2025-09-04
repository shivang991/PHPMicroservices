<?php

namespace App\Common\Router;

use App\Common\Exceptions\HttpException;
use App\Common\Exceptions\ImplementationException;
use Exception;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionUnionType;

class Route
{
    protected const array SUPPORTED_HTTP_METHODS = [
        "GET",
        "POST",
        "PUT",
        "DELETE",
        "PATCH",
    ];

    protected const array SUPPORTED_PARAM_TYPES = [
        "string",
        "int",
        "float",
        "bool",
    ];

    /**
     * Map of method name to respective callable
     * @var array<string, callable>
     */
    protected array $methodToCallables = [];


    /**
     * Map of method name to argument array
     * @var array<string, array{name:string,type:string}[]>
     */
    protected array $methodToArguments = [];

    public function __construct(protected URL $url) {}

    /**
     * Check if given URL represents the route URL with just the difference of parameter names
     */
    public function isURLSame(URL $other)
    {
        return $this->url->isSame($other);
    }

    /**
     * Check if given URI matches the route
     */
    public function isMatch(string $uri)
    {
        return $this->url->isMatch($uri);
    }

    public function getDynamicSize()
    {
        return $this->url->getDynamicSize();
    }

    /**
     * Call the handler for the given HTTP method and URI
     */
    public function callHandler(string $httpMethod, string $uri)
    {
        if (!array_key_exists($httpMethod, $this->methodToCallables)) {
            throw HttpException::methodNotAllowed($httpMethod);
        }

        $callable = $this->methodToCallables[$httpMethod];
        $arguments = $this->methodToArguments[$httpMethod];


        // Resolve parameters
        $args = [];
        $extractedParameters = $this->url->extractParameters($uri);
        foreach ($arguments as $argument) {
            $argV = $extractedParameters[$argument["name"]];

            switch ($argument["type"]) {
                case "string":
                    array_push($args, (string)$argV);
                    break;
                case "int":
                    array_push($args, (int)$argV);
                    break;
                case "float":
                    array_push($args, (float)$argV);
                    break;
                case "bool":
                    array_push($args, (bool)$argV);
                    break;
            }
        }

        $callable($args);
    }

    /**
     * Add a handler for the given HTTP method
     */
    public function addHandler(string $httpMethod, URL $url, object $controllerInstance, string $methodName)
    {
        if (!in_array($httpMethod, self::SUPPORTED_HTTP_METHODS)) {
            throw new ImplementationException("Handler for $url registered with invalid HTTP method: $httpMethod");
        }

        // Make sure the URL is the same as the one being added
        if (!$this->url->isSame($url)) {
            throw new ImplementationException("Cannot add handler because URLs do not match. \"$url\" !== \"$this->url\"");
        }

        $reflection = ReflectionMethod::createFromMethodName(get_class($controllerInstance) . "::$methodName");

        $routeUrlParams = $this->url->getParameterNames();
        $controllerUrlParams = $url->getParameterNames();

        $this->methodToArguments[$httpMethod] = [];
        foreach ($reflection->getParameters() as $parameter) {
            $name = $parameter->getName();
            $type = "string";
            $reflectionType = $parameter->getType();

            if ($reflectionType instanceof ReflectionUnionType) {
                throw new ImplementationException("Union types not allowed for handler parameters. Given: $reflectionType");
            }
            if ($reflectionType instanceof ReflectionNamedType) {
                $type = $reflectionType->getName();
            }

            if (!in_array($type, self::SUPPORTED_PARAM_TYPES)) {
                throw new ImplementationException("Unsupported type for handler parameter. Given: $type");
            }

            $controllerParamIndex = array_search($name, $controllerUrlParams);
            if ($controllerParamIndex !== false) {
                $name = $routeUrlParams[$controllerParamIndex];
            }

            array_push($this->methodToArguments[$httpMethod], [
                "name" => $name,
                "type" => $type,
            ]);
        }

        $this->methodToCallables[$httpMethod] = fn(array $args) => $controllerInstance->$methodName(...$args);
    }
}
