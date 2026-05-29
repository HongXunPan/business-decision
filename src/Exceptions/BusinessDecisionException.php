<?php

namespace HongXunPan\BusinessDecision\Exceptions;

use HongXunPan\BusinessDecision\BusinessError;
use RuntimeException;

class BusinessDecisionException extends RuntimeException
{
    private BusinessError $businessError;

    public function __construct(BusinessError $businessError)
    {
        parent::__construct($businessError->message());
        $this->businessError = $businessError;
    }

    public function businessError(): BusinessError
    {
        return $this->businessError;
    }
}
