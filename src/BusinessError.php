<?php

namespace HongXunPan\BusinessDecision;

class BusinessError
{
    private string $code;
    private string $message;
    private array $extra;

    public function __construct(string $code, string $message, array $extra = [])
    {
        $this->code = $code;
        $this->message = $message;
        $this->extra = $extra;
    }

    public function code(): string
    {
        return $this->code;
    }

    public function message(): string
    {
        return $this->message;
    }

    public function extra(): array
    {
        return $this->extra;
    }

    public function withExtra(array $extra): self
    {
        return new self(
            $this->code,
            $this->message,
            array_merge($this->extra, $extra)
        );
    }

    public function withMessage(string $message): self
    {
        return new self($this->code, $message, $this->extra);
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'message' => $this->message,
            'extra' => $this->extra,
        ];
    }

    public function toBlocker(): array
    {
        return array_merge([
            'code' => $this->code,
            'message' => $this->message,
        ], $this->extra);
    }
}
