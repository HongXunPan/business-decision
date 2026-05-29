<?php

spl_autoload_register(static function (string $class): void {
    $prefix = 'HongXunPan\\BusinessDecision\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

use HongXunPan\BusinessDecision\BusinessDecision;
use HongXunPan\BusinessDecision\BusinessError;
use HongXunPan\BusinessDecision\BusinessErrorCatalog;
use HongXunPan\BusinessDecision\Exceptions\BusinessDecisionException;
use HongXunPan\BusinessDecision\Exceptions\UndefinedBusinessErrorException;
use HongXunPan\BusinessDecision\Package;

class TestErrorCatalog extends BusinessErrorCatalog
{
    public const CANNOT_PUBLISH = 'cannot_publish';
    public const VERSION_CONFLICT = 'version_conflict';

    protected const DEFINITIONS = [
        self::CANNOT_PUBLISH => [
            'message' => '当前状态不允许发布',
            'extra' => [
                'field' => 'publish_status',
            ],
        ],
        self::VERSION_CONFLICT => [
            'message' => '数据已更新，请刷新后重试',
        ],
    ];
}

$failures = [];

$assertSame = static function ($expected, $actual, string $message) use (&$failures): void {
    if ($expected !== $actual) {
        $failures[] = $message . '，期望：' . var_export($expected, true) . '，实际：' . var_export($actual, true);
        return;
    }

    echo '[通过] ' . $message . PHP_EOL;
};

$assertTrue = static function (bool $actual, string $message) use (&$failures): void {
    if ($actual !== true) {
        $failures[] = $message . '，期望：true，实际：' . var_export($actual, true);
        return;
    }

    echo '[通过] ' . $message . PHP_EOL;
};

$assertNull = static function ($actual, string $message) use (&$failures): void {
    if ($actual !== null) {
        $failures[] = $message . '，期望：null，实际：' . var_export($actual, true);
        return;
    }

    echo '[通过] ' . $message . PHP_EOL;
};

$assertSame('hongxunpan/business-decision', Package::NAME, '包名常量正确');
$assertSame(Package::class, 'HongXunPan\\BusinessDecision\\Package', '包标识类命名空间正确');

$error = new BusinessError('cannot_publish', '当前状态不允许发布', ['status' => 'archived']);
$assertSame('cannot_publish', $error->code(), 'BusinessError code 正确');
$assertSame('当前状态不允许发布', $error->message(), 'BusinessError message 正确');
$assertSame(['status' => 'archived'], $error->extra(), 'BusinessError extra 正确');
$assertSame([
    'code' => 'cannot_publish',
    'message' => '当前状态不允许发布',
    'extra' => ['status' => 'archived'],
], $error->toArray(), 'BusinessError toArray 正确');
$assertSame([
    'code' => 'cannot_publish',
    'message' => '当前状态不允许发布',
    'status' => 'archived',
], $error->toBlocker(), 'BusinessError toBlocker 平铺 extra');
$assertSame(['status' => 'archived', 'reason' => '状态错误'], $error->withExtra(['reason' => '状态错误'])->extra(), 'BusinessError withExtra 合并上下文');
$assertSame('覆盖文案', $error->withMessage('覆盖文案')->message(), 'BusinessError withMessage 返回新文案');

$allowed = BusinessDecision::allowed();
$assertTrue($allowed->isAllowed(), 'BusinessDecision allowed 为允许');
$assertSame(false, $allowed->isDenied(), 'BusinessDecision allowed 不为拒绝');
$assertNull($allowed->error(), 'BusinessDecision allowed 无错误');
$allowed->throwIfDenied();
$assertSame([
    'allowed' => true,
    'denied' => false,
    'error' => null,
], $allowed->toArray(), 'BusinessDecision allowed toArray 正确');

$denied = BusinessDecision::denied($error);
$assertSame(false, $denied->isAllowed(), 'BusinessDecision denied 不为允许');
$assertTrue($denied->isDenied(), 'BusinessDecision denied 为拒绝');
$assertSame($error, $denied->error(), 'BusinessDecision denied 携带错误');
$assertSame($error, $denied->requireError(), 'BusinessDecision requireError 返回错误');
$assertSame([
    'allowed' => false,
    'denied' => true,
    'error' => $error->toArray(),
], $denied->toArray(), 'BusinessDecision denied toArray 正确');

try {
    $denied->throwIfDenied();
    $failures[] = 'BusinessDecision denied 应抛出 BusinessDecisionException';
} catch (BusinessDecisionException $exception) {
    $assertSame($error, $exception->businessError(), 'BusinessDecisionException 携带 BusinessError');
    $assertSame('当前状态不允许发布', $exception->getMessage(), 'BusinessDecisionException message 使用业务错误文案');
}

$catalogError = TestErrorCatalog::make(TestErrorCatalog::CANNOT_PUBLISH, ['status' => 'draft']);
$assertSame('cannot_publish', $catalogError->code(), 'BusinessErrorCatalog make code 正确');
$assertSame('当前状态不允许发布', $catalogError->message(), 'BusinessErrorCatalog make message 正确');
$assertSame(['field' => 'publish_status', 'status' => 'draft'], $catalogError->extra(), 'BusinessErrorCatalog make 合并 extra');
$assertNull(TestErrorCatalog::when(false, TestErrorCatalog::CANNOT_PUBLISH), 'BusinessErrorCatalog when false 返回 null');
$assertSame('version_conflict', TestErrorCatalog::when(true, TestErrorCatalog::VERSION_CONFLICT)->code(), 'BusinessErrorCatalog when true 返回错误');
$assertTrue(TestErrorCatalog::decisionWhen(false, TestErrorCatalog::CANNOT_PUBLISH)->isAllowed(), 'BusinessErrorCatalog decisionWhen false 返回 allowed');
$assertTrue(TestErrorCatalog::decisionWhen(true, TestErrorCatalog::CANNOT_PUBLISH)->isDenied(), 'BusinessErrorCatalog decisionWhen true 返回 denied');
$assertSame('覆盖文案', TestErrorCatalog::make(TestErrorCatalog::CANNOT_PUBLISH, [], '覆盖文案')->message(), 'BusinessErrorCatalog 支持 message override');

try {
    TestErrorCatalog::make('missing_code');
    $failures[] = '未定义错误码应抛出 UndefinedBusinessErrorException';
} catch (UndefinedBusinessErrorException $exception) {
    $assertSame('missing_code', $exception->businessErrorCode(), 'UndefinedBusinessErrorException 记录错误码');
    $assertSame(TestErrorCatalog::class, $exception->catalogClass(), 'UndefinedBusinessErrorException 记录目录类');
}

if ($failures !== []) {
    foreach ($failures as $failure) {
        fwrite(STDERR, '[失败] ' . $failure . PHP_EOL);
    }

    exit(1);
}

echo 'Business Decision core 测试通过。' . PHP_EOL;
