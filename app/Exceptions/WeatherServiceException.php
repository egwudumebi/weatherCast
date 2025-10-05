<?php

namespace App\Exceptions;

use Exception;

class WeatherServiceException extends Exception
{
    protected $errorCode;
    protected $serviceResponse;

    public function __construct($message, $errorCode = null, $serviceResponse = null, $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->errorCode = $errorCode;
        $this->serviceResponse = $serviceResponse;
    }

    public function getErrorCode()
    {
        return $this->errorCode;
    }

    public function getServiceResponse()
    {
        return $this->serviceResponse;
    }

    public function toArray()
    {
        return [
            'message' => $this->getMessage(),
            'error_code' => $this->getErrorCode(),
            'service_response' => $this->getServiceResponse(),
        ];
    }
}
