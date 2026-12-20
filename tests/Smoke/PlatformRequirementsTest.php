<?php

namespace Phpactor\Tests\Smoke;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

/**
 * ext-posix does not exist on Windows, it must not be required there.
 */
class PlatformRequirementsTest extends TestCase
{
    public function testBinaryStartsWithTheExtensionsOfThisPlatform(): void
    {
        $process = new Process([PHP_BINARY, __DIR__ . '/../../bin/phpactor', '--version']);
        $process->run();

        self::assertSame(0, $process->getExitCode(), $process->getOutput() . $process->getErrorOutput());
        self::assertStringContainsString('Phpactor', $process->getOutput());
    }

    public function testComposerDoesNotRequirePosix(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__ . '/../../composer.json'), true, 512, JSON_THROW_ON_ERROR);

        self::assertIsArray($composer);
        $required = $composer['require'];
        $suggested = $composer['suggest'] ?? [];
        self::assertIsArray($required);
        self::assertIsArray($suggested);
        self::assertArrayNotHasKey('ext-posix', $required);
        self::assertArrayHasKey('ext-posix', $suggested);
    }
}
