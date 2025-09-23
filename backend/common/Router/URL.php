<?php

declare(strict_types=1);

namespace App\Common\Router;

use App\Common\Kernel\ResultWithImplementationErrors;
use Exception;

class URL
{

    /**
     * Summary of __construct
     * @param string[] $staticSegments Static segments - empty if not static
     * @param array $dynamicParamNames Parameter names for dynamic segments - empty if not dynamic
     * @param int $size Number of segments in the URL
     * @param int $dynamicSize Number of **dynamic** segments in the URL
     */
    public function __construct(
        protected array $staticSegments,
        protected array $dynamicParamNames,
        protected int $size,
        protected int $dynamicSize
    ) {}

    /**
     * Create a URL object for a given valid pattern/string
     * @param string $urlString
     * @return ResultWithImplementationErrors<URL>
     */
    public static function fromString(string $urlString)
    {
        $parts = explode("/", $urlString);
        $staticSegments = [];
        $dynamicParamNames = [];
        $size = 0;
        $dynamicSize = 0;

        /**
         * @var ResultWithImplementationErrors<URL>
         */
        $result = new ResultWithImplementationErrors();

        foreach ($parts as $urlPart) {
            if ($urlPart === "") continue;

            // Parse path parameters
            if (str_starts_with($urlPart, ":")) {
                $matches = [];

                // variable name should:
                // - only contain alphabets, numbers or underscores
                // - start with an alphabet or an underscore
                $didMath = preg_match_all("/^\:([_a-zA-Z][_a-zA-Z0-9]*)$/", $urlPart, $matches);

                if ($didMath) {
                    $paramName = $matches[1][0];
                } else {
                    $result->addImplementationError("Invalid URL parameter name: $urlPart while parsing $urlString");
                    $paramName = "_invalid_$dynamicSize";
                }

                // handle dynamic part
                if (array_search($paramName, $dynamicParamNames) !== false) {
                    $result->addImplementationError("Cannot have duplicate  parameters. Found duplicate \"$paramName\" while parsing $urlString");
                    $paramName = "_invalid_$dynamicSize";
                }
                array_push($staticSegments, "");
                array_push($dynamicParamNames, $paramName);
                $size++;
                $dynamicSize++;
                continue;
            }

            // handle static part
            array_push($staticSegments, $urlPart);
            array_push($dynamicParamNames, "");
            $size++;
        }

        $result->value = new URL(
            staticSegments: $staticSegments,
            dynamicParamNames: $dynamicParamNames,
            size: $size,
            dynamicSize: $dynamicSize
        );

        return $result;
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

        if ($this->size !== count($urlParts)) {
            throw new Exception("Cannot extract parameters from given URI. Given: $uri, Extracting For: $this");
        }
        $parameters = [];
        for ($i = 0; $i < $this->size; $i++) {
            $paramName = $this->dynamicParamNames[$i];

            if ($paramName === "") continue;

            $parameters[$paramName] = $urlParts[$i];
        }

        return $parameters;
    }
}
