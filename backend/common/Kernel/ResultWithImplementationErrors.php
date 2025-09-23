<?php

namespace App\Common\Kernel;

/**
 * @template T
 */
class ResultWithImplementationErrors
{

    /**
     * @var T
     */
    public mixed $value;

    /**
     * @var array{message:string,file:string,line:int}[]
     */
    protected array $implementationErrors = [];

    public function addImplementationError(string $message)
    {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);

        $file = "";
        $line = -1;

        if (count($backtrace)) {
            $file = $backtrace[0]["file"] ?? "";
            $line = $backtrace[0]["line"] ?? -1;
        }

        $this->implementationErrors[] = [
            "message" => $message,
            "file" => $file,
            "line" => $line
        ];
    }

    public function mergeImplementationErrors(ResultWithImplementationErrors $other)
    {
        $this->implementationErrors = array_merge($this->implementationErrors, $other->implementationErrors);
        return $this;
    }

    public function getImplementationErrors()
    {
        return $this->implementationErrors;
    }
}
