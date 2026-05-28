<?php

require_once __DIR__ . '/../src/Package.php';

use HongXunPan\BusinessDecision\Package;

$failures = [];

$assertSame = static function ($expected, $actual, string $message) use (&$failures): void {
    if ($expected !== $actual) {
        $failures[] = $message . '，期望：' . var_export($expected, true) . '，实际：' . var_export($actual, true);
        return;
    }

    echo '[通过] ' . $message . PHP_EOL;
};

$assertSame('hongxunpan/business-decision', Package::NAME, '包名常量正确');
$assertSame(Package::class, 'HongXunPan\\BusinessDecision\\Package', '包标识类命名空间正确');

if ($failures !== []) {
    foreach ($failures as $failure) {
        fwrite(STDERR, '[失败] ' . $failure . PHP_EOL);
    }

    exit(1);
}

echo 'Business Decision skeleton 测试通过。' . PHP_EOL;
