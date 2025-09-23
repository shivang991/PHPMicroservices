<?php

declare(strict_types=1);

namespace App\Common\Http;

class Request
{
    protected string|null $path = null;

    public function getMethodName()
    {
        return $_SERVER["REQUEST_METHOD"];
    }

    public function getPath(): string
    {
        if ($this->path) return $this->path;

        $this->path = parse_url(url: $_SERVER["REQUEST_URI"])["path"];
        return $this->path;
    }

    public function getQueryParam(string $key): string
    {
        return $_GET[$key] ?? "";
    }

    public function getContentType(): string
    {
        return $_SERVER["HTTP_CONTENT_TYPE"] ?? "";
    }

    public function getBody(): array
    {
        $contentType = $this->getContentType();
        if ($contentType === "application/json") {
            $raw = file_get_contents("php://input");
            return json_decode($raw, true);
        }

        return $_POST;
    }

    public function getFiles(string $key)
    {
        if (!array_key_exists($key, $_FILES)) return null;

        /**
         * @var UploadedFile[]
         */
        $files = [];

        $item = $_FILES[$key];

        if (!is_array($item["name"])) {
            array_push($files, new UploadedFile(
                name: $item["name"],
                type: $item["type"],
                tmpName: $item["tmp_name"],
                errorCode: $item["error"],
                size: $item["size"]
            ));
            return $files;
        }

        $fileCount = count($item["name"]);

        for ($i = 0; $i < $fileCount; $i++) {
            array_push($files, new UploadedFile(
                name: $item["name"][$i],
                type: $item["type"][$i],
                tmpName: $item["tmp_name"][$i],
                errorCode: $item["error"][$i],
                size: $item["size"][$i]
            ));
        }

        return $files;
    }
}
