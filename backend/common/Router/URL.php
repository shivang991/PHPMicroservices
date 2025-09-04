<?php

declare(strict_types=1);

namespace App\Common\Router;

use App\Common\Exceptions\HttpException;
use App\Common\Exceptions\ImplementationException;
use Exception;

class URL
{

    /** @var string[] Static segments - empty if not static */
    protected $staticSegments = [];

    /** @var string[] Parameter names for dynamic segments - empty if not dynamic */
    protected $dynamicParamNames = [];

    protected $size = 0;
    protected $dynamicSize = 0;

    protected function addStaticPart(string $urlPart)
    {
        array_push($this->staticSegments, $urlPart);
        array_push($this->dynamicParamNames, "");
        $this->size++;
    }

    protected function addDynamicPart(string $paramName)
    {
        array_push($this->staticSegments, "");
        array_push($this->dynamicParamNames, $paramName);
        $this->size++;
        $this->dynamicSize++;
    }

    public function __construct(string $urlString)
    {
        $parts = explode("/", $urlString);

        foreach ($parts as $urlPart) {
            if ($urlPart === "") continue;

            // Parse path parameters
            if (str_starts_with($urlPart, ":")) {
                $matches = [];

                // variable name should:
                // - only contain alphabets, numbers or underscores
                // - start with an alphabet or an underscore
                $didMath = preg_match_all("/^\:([_a-zA-Z][_a-zA-Z0-9]*)$/", $urlPart, $matches);

                if (!$didMath) {
                    throw new ImplementationException(message: "Invalid URL parameter name: $urlPart");
                }

                $varName = $matches[1][0];
                $this->addDynamicPart($varName);
                continue;
            }

            $this->addStaticPart($urlPart);
        }
    }

    /**
     * Returns the URL as a string
     */
    public function __toString()
    {
        $url = "";

        for ($i = 0; $i < $this->size; $i++) {
            $segment = $this->staticSegments[$i];
            if ($segment === "") {
                $segment = ":" . $this->dynamicParamNames[$i];
            }

            $url .= "/$segment";
        }

        return $url;
    }


    /**
     * Check if 2 urls are the same with just the difference of parameter names
     */
    public function isSame(URL $other)
    {
        if ($this->size !== $other->size) return false;

        for ($i = 0; $i < $this->size; $i++) {
            // static parts should always match
            if ($this->staticSegments[$i] !== $other->staticSegments[$i]) return false;

            // dynamic parts should match their emptiness
            if (($this->dynamicParamNames[$i] === "") !== ($other->dynamicParamNames[$i] === "")) return false;
        }

        return true;
    }

    /**
     * Returns true if given uri is a match
     */
    public function isMatch(string $uri)
    {
        $urlParts = array_values(array_filter(explode("/", $uri), fn($p) => $p !== ""));
        if ($this->size !== count($urlParts)) return false;

        if ($this->dynamicSize === 0) {
            return implode("/", $urlParts) === implode("/", $this->staticSegments);
        }

        for ($i = 0; $i < $this->size; $i++) {
            $segmentToMatch = $urlParts[$i];
            $staticSegment = $this->staticSegments[$i];

            if ($staticSegment === "") {
                continue;
            }

            if ($staticSegment !== $segmentToMatch) {
                return false;
            }
        }

        return true;
    }

    public function getParameterNames()
    {
        return array_values(array_filter($this->dynamicParamNames, fn($p) => $p !== ""));
    }

    /**
     * Get number of parameters present in the url
     */
    public function getDynamicSize()
    {
        return $this->dynamicSize;
    }

    /**
     * Extracts the parameters from the given URL
     *
     * @return array<string, string>
     */
    public function extractParameters(string $uri)
    {
        $urlParts = array_values(array_filter(explode("/", $uri), fn($p) => $p !== ""));
        if ($this->size !== count($urlParts))
            throw HttpException::internalServerError("Cannot extract parameters from given URI. Given: $uri, Extracting For: $this");
        $parameters = [];
        for ($i = 0; $i < $this->size; $i++) {
            $paramName = $this->dynamicParamNames[$i];

            if ($paramName === "") continue;

            $parameters[$paramName] = $urlParts[$i];
        }

        return $parameters;
    }
}
