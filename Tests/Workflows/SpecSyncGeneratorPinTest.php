<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Workflows;

use PHPUnit\Framework\TestCase;

/**
 * The Spec sync job can write to the repository, so it only runs a generator of
 * a known version whose download matches a known SHA-256.
 */
final class SpecSyncGeneratorPinTest extends TestCase
{
    private static function read(string $path): string
    {
        return (string) file_get_contents(__DIR__.'/../../'.$path);
    }

    public function test_the_downloaded_generator_is_a_fixed_release_checked_before_unpacking(): void
    {
        $workflow = self::read('.github/workflows/spec-sync.yml');

        $this->assertStringNotContainsString('releases/latest', $workflow);
        $this->assertMatchesRegularExpression('/SPEAKEASY_SHA256: [0-9a-f]{64}\b/', $workflow);
        $checked = strpos($workflow, 'sha256sum --check --strict');
        $this->assertNotFalse($checked);
        $this->assertGreaterThan($checked, strpos($workflow, 'unzip '));
        $this->assertStringContainsString('speakeasy run --target all --auto-yes --skip-testing --pinned', $workflow);
    }

    public function test_the_workflow_and_the_generator_configuration_name_the_same_version(): void
    {
        $this->assertSame(1, preg_match('/SPEAKEASY_VERSION: "([0-9.]+)"/', self::read('.github/workflows/spec-sync.yml'), $job));
        $this->assertSame(1, preg_match('/^speakeasyVersion: ([0-9.]+)$/m', self::read('.speakeasy/workflow.yaml'), $config));

        $this->assertSame($job[1], $config[1]);
    }
}
