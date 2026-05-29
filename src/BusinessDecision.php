<?php

namespace HongXunPan\BusinessDecision;

use HongXunPan\BusinessDecision\Exceptions\BusinessDecisionException;
use LogicException;

final class BusinessDecision
{
    private bool $allowed;
    private ?BusinessError $error;

    private function __construct(bool $allowed, ?BusinessError $error)
    {
        $this->allowed = $allowed;
        $this->error = $error;
    }

    public static function allowed(): self
    {
        return new self(true, null);
    }

    public static function denied(BusinessError $error): self
    {
        return new self(false, $error);
    }

    public function isAllowed(): bool
    {
        return $this->allowed;
    }

    public function isDenied(): bool
    {
        return !$this->allowed;
    }

    public function error(): ?BusinessError
    {
        return $this->error;
    }

    public function requireError(): BusinessError
    {
        if ($this->error === null) {
            throw new LogicException('允许的业务决策没有拒绝原因。');
        }

        return $this->error;
    }

    public function throwIfDenied(): void
    {
        if ($this->isDenied()) {
            throw new BusinessDecisionException($this->requireError());
        }
    }

    public function toArray(): array
    {
        return [
            'allowed' => $this->isAllowed(),
            'denied' => $this->isDenied(),
            'error' => $this->error?->toArray(),
        ];
    }
}
