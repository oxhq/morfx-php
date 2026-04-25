<?php

declare(strict_types=1);

namespace Oxhq\Morfx;

final readonly class Platform
{
    public function __construct(
        public string $os,
        public string $arch,
    ) {
    }

    public static function detect(): self
    {
        return new self(
            self::normalizeOs(PHP_OS_FAMILY),
            self::normalizeArch(php_uname('m') ?: (string) getenv('PROCESSOR_ARCHITECTURE'))
        );
    }

    public static function normalizeOs(string $os): string
    {
        $os = strtolower($os);

        return match (true) {
            str_contains($os, 'windows') => 'windows',
            str_contains($os, 'darwin') => 'darwin',
            str_contains($os, 'linux') => 'linux',
            default => throw new \RuntimeException('unsupported operating system: ' . $os),
        };
    }

    public static function normalizeArch(string $arch): string
    {
        $arch = strtolower($arch);

        return match ($arch) {
            'x86_64', 'amd64' => 'amd64',
            'aarch64', 'arm64' => 'arm64',
            default => throw new \RuntimeException('unsupported CPU architecture: ' . $arch),
        };
    }

    public function key(): string
    {
        return $this->os . '-' . $this->arch;
    }

    public function archiveName(string $version): string
    {
        $version = ltrim($version, 'v');

        return match ($this->os) {
            'windows' => $this->windowsArchive($version),
            'linux', 'darwin' => sprintf('morfx_%s_%s_%s.tar.gz', $version, $this->os, $this->arch),
            default => throw new \RuntimeException('unsupported operating system: ' . $this->os),
        };
    }

    public function executableName(): string
    {
        return $this->os === 'windows' ? 'morfx.exe' : 'morfx';
    }

    private function windowsArchive(string $version): string
    {
        if ($this->arch !== 'amd64') {
            throw new \RuntimeException('Morfx does not publish a Windows ' . $this->arch . ' binary yet');
        }

        return sprintf('morfx_%s_windows_amd64.zip', $version);
    }
}

