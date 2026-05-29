<?php

namespace HongXunPan\BusinessDecision;

use HongXunPan\BusinessDecision\Exceptions\UndefinedBusinessErrorException;

abstract class BusinessErrorCatalog
{
    protected const DEFINITIONS = [];

    public static function make(string $code, array $extra = [], ?string $messageOverride = null): BusinessError
    {
        $definitions = static::DEFINITIONS;
        if (!array_key_exists($code, $definitions)) {
            throw new UndefinedBusinessErrorException($code, static::class);
        }

        $definition = $definitions[$code];
        $definitionExtra = isset($definition['extra']) && is_array($definition['extra'])
            ? $definition['extra']
            : [];

        return new BusinessError(
            $code,
            $messageOverride !== null ? $messageOverride : (string)($definition['message'] ?? $code),
            array_merge($definitionExtra, $extra)
        );
    }

    public static function when(
        bool $condition,
        string $code,
        array $extra = [],
        ?string $messageOverride = null
    ): ?BusinessError {
        if (!$condition) {
            return null;
        }

        return static::make($code, $extra, $messageOverride);
    }

    public static function decisionWhen(
        bool $condition,
        string $code,
        array $extra = [],
        ?string $messageOverride = null
    ): BusinessDecision {
        $error = static::when($condition, $code, $extra, $messageOverride);
        if ($error === null) {
            return BusinessDecision::allowed();
        }

        return BusinessDecision::denied($error);
    }
}
