<?php

declare(strict_types=1);

namespace Oxhq\Morfx\Tests;

use Oxhq\Morfx\Platform;
use PHPUnit\Framework\TestCase;

final class PlatformTest extends TestCase
{
    public function testNormalizesWindowsAmd64Archive(): void
    {
        $platform = new Platform('windows', 'amd64');

        self::assertSame('windows-amd64', $platform->key());
        self::assertSame('morfx_0.4.0_windows_amd64.zip', $platform->archiveName('0.4.0'));
        self::assertSame('morfx.exe', $platform->executableName());
    }

    public function testNormalizesLinuxArmArchive(): void
    {
        $platform = new Platform('linux', 'arm64');

        self::assertSame('morfx_0.4.0_linux_arm64.tar.gz', $platform->archiveName('v0.4.0'));
        self::assertSame('morfx', $platform->executableName());
    }

    public function testRejectsUnsupportedWindowsArmRelease(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Windows arm64');

        (new Platform('windows', 'arm64'))->archiveName('0.4.0');
    }
}

