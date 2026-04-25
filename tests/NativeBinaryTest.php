<?php

declare(strict_types=1);

namespace Oxhq\Morfx\Tests;

use Oxhq\Morfx\Console\Application;
use Oxhq\Morfx\NativeBinary;
use Oxhq\Morfx\Platform;
use PHPUnit\Framework\TestCase;

final class NativeBinaryTest extends TestCase
{
    public function testBuildsStableCachePath(): void
    {
        $path = NativeBinary::cachedPath('0.4.0', new Platform('windows', 'amd64'));

        self::assertStringContainsString('.morfx', $path);
        self::assertStringContainsString('v0.4.0', $path);
        self::assertStringEndsWith('morfx.exe', $path);
    }

    public function testComposerMetadataMatchesNativeVersionConstant(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__ . '/../composer.json'), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(Application::NATIVE_VERSION, $composer['extra']['morfx-native-version']);
    }
}
