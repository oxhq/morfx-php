<?php

declare(strict_types=1);

namespace Oxhq\Morfx\Tests;

use Oxhq\Morfx\Installer;
use PHPUnit\Framework\TestCase;

final class InstallerTest extends TestCase
{
    public function testParsesSha256Sums(): void
    {
        $content = <<<TXT
a281f1d9ce174d1cd0a8562f005f138e59b90f35a17e15db383422faa40d2d09  morfx_0.4.0_windows_amd64.zip
9e7653168f731c5933655e0eaec8d27c31f4358e8930667c12dffae96ec90da6 *morfx_0.4.0_linux_amd64.tar.gz

TXT;

        self::assertSame([
            'morfx_0.4.0_windows_amd64.zip' => 'a281f1d9ce174d1cd0a8562f005f138e59b90f35a17e15db383422faa40d2d09',
            'morfx_0.4.0_linux_amd64.tar.gz' => '9e7653168f731c5933655e0eaec8d27c31f4358e8930667c12dffae96ec90da6',
        ], Installer::parseChecksums($content));
    }
}

