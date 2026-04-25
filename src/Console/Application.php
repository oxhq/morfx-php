<?php

declare(strict_types=1);

namespace Oxhq\Morfx\Console;

use Oxhq\Morfx\Downloader;
use Oxhq\Morfx\Installer;
use Oxhq\Morfx\NativeBinary;
use Oxhq\Morfx\Platform;
use Oxhq\Morfx\ProcessRunner;
use Throwable;

final class Application
{
    public const WRAPPER_VERSION = '0.1.0';
    public const NATIVE_VERSION = '0.4.0';
    public const REPOSITORY = 'oxhq/morfx';

    public function run(array $argv): int
    {
        $args = array_slice($argv, 1);
        $command = $args[0] ?? null;

        try {
            return match ($command) {
                'wrapper:help' => $this->help(),
                'wrapper:version' => $this->wrapperVersion(),
                'wrapper:doctor' => $this->doctor(),
                'wrapper:install' => $this->install(),
                default => $this->forward($args),
            };
        } catch (Throwable $exception) {
            fwrite(STDERR, 'morfx wrapper error: ' . $exception->getMessage() . PHP_EOL);
            return 1;
        }
    }

    private function help(): int
    {
        fwrite(STDOUT, <<<TXT
Morfx Composer wrapper

Usage:
  vendor/bin/morfx [morfx arguments...]
  vendor/bin/morfx wrapper:install
  vendor/bin/morfx wrapper:doctor
  vendor/bin/morfx wrapper:version

Environment:
  MORFX_BINARY         Use an existing native Morfx binary instead of the cached one.
  MORFX_SKIP_DOWNLOAD Refuse automatic downloads; requires MORFX_BINARY or a cached binary.

TXT);

        return 0;
    }

    private function wrapperVersion(): int
    {
        fwrite(STDOUT, sprintf(
            "morfx-php %s\nmorfx native %s\n",
            self::WRAPPER_VERSION,
            self::NATIVE_VERSION
        ));

        return 0;
    }

    private function doctor(): int
    {
        $platform = Platform::detect();
        $native = $this->nativeBinary($platform);

        fwrite(STDOUT, 'Morfx PHP wrapper doctor' . PHP_EOL);
        fwrite(STDOUT, 'wrapper_version: ' . self::WRAPPER_VERSION . PHP_EOL);
        fwrite(STDOUT, 'native_version: ' . self::NATIVE_VERSION . PHP_EOL);
        fwrite(STDOUT, 'platform: ' . $platform->key() . PHP_EOL);
        fwrite(STDOUT, 'package_root: ' . NativeBinary::packageRoot() . PHP_EOL);
        fwrite(STDOUT, 'binary: ' . $native->path() . PHP_EOL);
        fwrite(STDOUT, 'binary_source: ' . $native->source() . PHP_EOL);
        fwrite(STDOUT, 'binary_ready: ' . ($native->exists() ? 'yes' : 'no') . PHP_EOL);

        if (!$native->exists()) {
            fwrite(STDOUT, 'next_step: vendor/bin/morfx wrapper:install' . PHP_EOL);
            return 1;
        }

        return 0;
    }

    private function install(): int
    {
        $binary = $this->installNative();
        fwrite(STDOUT, 'Installed Morfx native binary: ' . $binary . PHP_EOL);

        return 0;
    }

    private function forward(array $args): int
    {
        $platform = Platform::detect();
        $native = $this->nativeBinary($platform);

        if (!$native->exists()) {
            if (NativeBinary::skipDownload()) {
                throw new \RuntimeException(
                    'native binary is missing and MORFX_SKIP_DOWNLOAD=1 is set; set MORFX_BINARY or run wrapper:install without MORFX_SKIP_DOWNLOAD'
                );
            }

            $binary = $this->installNative();
            fwrite(STDERR, 'Installed Morfx native binary: ' . $binary . PHP_EOL);
            $native = $this->nativeBinary($platform);
        }

        return (new ProcessRunner())->run($native->path(), $args);
    }

    private function installNative(): string
    {
        $platform = Platform::detect();
        $installer = new Installer(
            self::REPOSITORY,
            self::NATIVE_VERSION,
            $platform,
            new Downloader()
        );

        return $installer->install();
    }

    private function nativeBinary(Platform $platform): NativeBinary
    {
        return NativeBinary::resolve(self::NATIVE_VERSION, $platform);
    }
}
