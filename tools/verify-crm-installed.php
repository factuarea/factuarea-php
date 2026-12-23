<?php

/** Offline installed-consumer check; never configures credentials or sends HTTP. */
declare(strict_types=1);

use Composer\Autoload\ClassLoader;
use Composer\InstalledVersions;
use Factuarea\Sdk\SDKConfiguration;

$autoload = $argv[1] ?? null;
if (! is_string($autoload) || ! is_file($autoload)) {
    throw new InvalidArgumentException('Supply the private consumer vendor/autoload.php path.');
}
$loader = require $autoload;
if (! $loader instanceof ClassLoader || ! $loader->isClassMapAuthoritative()) {
    throw new RuntimeException('The consumer must use an authoritative Composer classmap.');
}
$package = InstalledVersions::getInstallPath('factuarea/factuarea-php');
$root = $package === null ? false : realpath($package);
if ($root === false || is_link($package)) {
    throw new RuntimeException('A physical SDK package copy is required.');
}
$classmap = $loader->getClassMap();
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/src/Custom/Crm', FilesystemIterator::SKIP_DOTS));
$hashes = [];
foreach ($files as $file) {
    if (! $file instanceof SplFileInfo || ! $file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getRealPath();
    $source = $path === false ? false : file_get_contents($path);
    if ($source === false || preg_match('/^namespace ([^;]+);/m', $source, $namespace) !== 1) {
        throw new RuntimeException('A CRM namespace is missing.');
    }
    $class = $namespace[1].'\\'.$file->getBasename('.php');
    if (! isset($classmap[$class]) || realpath($classmap[$class]) !== $path
        || (! class_exists($class) && ! interface_exists($class) && ! enum_exists($class))
        || (new ReflectionClass($class))->getFileName() !== $path) {
        throw new RuntimeException('The installed classmap does not resolve its own CRM class: '.$class);
    }
    $hashes[substr($path, strlen($root) + 1)] = hash_file('sha256', $path);
}
ksort($hashes);
$example = $root.'/examples/crm.php';
require $example;
if (! function_exists('runFactuareaCrmExample') || (new ReflectionFunction('runFactuareaCrmExample'))->getFileName() !== $example) {
    throw new RuntimeException('The installed Lead example is not callable.');
}
$configuration = new SDKConfiguration();
echo json_encode([
    'status' => 'PASS',
    'package' => 'factuarea/factuarea-php',
    'installed_version' => InstalledVersions::getPrettyVersion('factuarea/factuarea-php'),
    'installed_path' => $root,
    'php' => PHP_VERSION,
    'authoritative_classmap' => true,
    'physical_copy' => true,
    'crm_classes' => count($hashes),
    'crm_source_manifest_sha256' => hash('sha256', json_encode($hashes, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)),
    'crm_openapi_sha256' => hash_file('sha256', $root.'/spec/crm-openapi.json'),
    'crm_effects_sha256' => hash_file('sha256', $root.'/spec/crm-effects.json'),
    'crm_operations_sha256' => hash_file('sha256', $root.'/spec/crm-operations.json'),
    'example_sha256' => hash_file('sha256', $example),
    'runtime_sdk_version' => $configuration->sdkVersion,
    'http_requests' => 0,
], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n";
