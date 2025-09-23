<?php

namespace App\Common\Http;

class UploadedFile
{
    /**
     * @param string $name Filename of the uploaded file
     * @param string $type Mime type of the uploaded file
     * @param string $tmpName Location of the temporary file stored on disk
     * @param int $errorCode Error associated with the uploaded file
     * @param int $size Size of the uploaded file in bytes
     */
    public function __construct(
        public string $name,
        public string $type,
        public string $tmpName,
        public int $errorCode,
        public int $size
    ) {}


    /**
     * Get error information associated with the uploaded file
     * @return array{error: string, status: HttpStatusCode}|null
     */
    public function getErrorInfo()
    {
        if ($this->errorCode === UPLOAD_ERR_OK) return null;

        $errorMsg = "";
        $status = HttpStatusCode::INTERNAL_SERVER_ERROR;

        if ($this->errorCode === UPLOAD_ERR_INI_SIZE) {
            $errorMsg = "The uploaded file exceeds the upload_max_filesize directive in php.ini";
            $status = HttpStatusCode::BAD_REQUEST;
        }

        if ($this->errorCode === UPLOAD_ERR_FORM_SIZE) {
            $errorMsg = "The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form";
            $status = HttpStatusCode::BAD_REQUEST;
        }

        if ($this->errorCode === UPLOAD_ERR_PARTIAL) {
            $errorMsg = "The uploaded file was only partially uploaded";
            $status = HttpStatusCode::BAD_REQUEST;
        }

        if ($this->errorCode === UPLOAD_ERR_NO_FILE) {
            $errorMsg = "No file was uploaded";
            $status = HttpStatusCode::BAD_REQUEST;
        }

        if ($this->errorCode === UPLOAD_ERR_NO_TMP_DIR) {
            $errorMsg = "The upload directory is missing or is not writable";
            $status = HttpStatusCode::INTERNAL_SERVER_ERROR;
        }

        if ($this->errorCode === UPLOAD_ERR_CANT_WRITE) {
            $errorMsg = "The server lacks permissions to write to the temporary directory";
            $status = HttpStatusCode::INTERNAL_SERVER_ERROR;
        }

        if ($this->errorCode === UPLOAD_ERR_EXTENSION) {
            $errorMsg = "Unknown issue while uploading the file";
            $status = HttpStatusCode::INTERNAL_SERVER_ERROR;
        }

        return ["error" => $errorMsg, "status" => $status];
    }
}
