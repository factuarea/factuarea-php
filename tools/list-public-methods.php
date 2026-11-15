<?php

declare(strict_types=1);

/**
 * Lists the public methods of the generated layer by reflection, one `Class::method`
 * per line, sorted. Same filter as Tests/Custom/PurchaseScans/PurchaseScansNamingTest
 * (no statics, no constructor, no getUrl). Used before and after a regeneration to
 * prove that no method name of the existing API changes.
 *
 * Usage: php tools/list-public-methods.php > method-names.txt
 */
require __DIR__.'/../vendor/autoload.php';

$root = realpath(__DIR__.'/../src');
$lines = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
    $rel = substr($file->getPathname(), strlen($root) + 1);
    if (! str_ends_with($rel, '.php') || str_starts_with($rel, 'Custom/') || str_starts_with($rel, 'Models/')
        || str_starts_with($rel, 'Utils/') || str_starts_with($rel, 'Hooks/')) {
        continue;
    }
    $class = 'Factuarea\\Sdk\\'.str_replace('/', '\\', substr($rel, 0, -4));
    if (! class_exists($class)) {
        continue;
    }
    $reflection = new ReflectionClass($class);
    if ($reflection->isAbstract() || $reflection->isInterface()) {
        continue;
    }
    foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
        if ($method->isStatic() || $method->isConstructor() || $method->getName() === 'getUrl'
            || $method->getDeclaringClass()->getName() !== $class) {
            continue;
        }
        $lines[] = $class.'::'.$method->getName();
    }
}
sort($lines);
echo implode("\n", $lines), "\n";
