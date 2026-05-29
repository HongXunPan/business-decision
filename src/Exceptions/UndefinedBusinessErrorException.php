<?php

namespace HongXunPan\BusinessDecision\Exceptions;

use InvalidArgumentException;

class UndefinedBusinessErrorException extends InvalidArgumentException
{
    private string $businessErrorCode;
    private string $catalogClass;

    public function __construct(string $businessErrorCode, string $catalogClass)
    {
        parent::__construct('未定义的业务错误：' . $businessErrorCode . '，目录：' . $catalogClass);
        $this->businessErrorCode = $businessErrorCode;
        $this->catalogClass = $catalogClass;
    }

    public function businessErrorCode(): string
    {
        return $this->businessErrorCode;
    }

    public function catalogClass(): string
    {
        return $this->catalogClass;
    }
}
