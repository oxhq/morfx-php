<?php

declare(strict_types=1);

namespace Oxhq\Morfx;

use PharData;
use ZipArchive;

final readonly class Installer
{
    public function __construct(
        private string $repository,
        private string $version,
        private Platform $platform,
        private Downloader $downloader,
    ) {
    }

    public function install(): string
    {
        $target = NativeBinary::cachedPath($this->version, $this->platform);
        if (is_file($target)) {
            return $target;
        }

        $archiveName = $this->platform->archiveName($this->version);
        $cacheDir = NativeBinary::cacheRoot() . DIRECTORY_SEPARATOR . 'downloads' . DIRECTORY_SEPARATOR . 'v' . ltrim($this->version, 'v');
        $archivePath = $cacheDir . DIRECTORY_SEPARATOR . $archiveName;

        $this->downloader->ensureDirectory($cacheDir);
        $checksums = self::parseChecksums($this->downloader->get($this->releaseUrl('SHA256SUMS')));

        if (!isset($checksums[$archiveName])) {
            throw new \RuntimeException('release checksums do not include ' . $archiveName);
        }

        $this->downloader->downloadTo($this->releaseUrl($archiveName), $archivePath);
        $actual = hash_file('sha256', $archivePath);
        if (!hash_equals($checksums[$archiveName], $actual)) {
            throw new \RuntimeException(sprintf(
                'checksum mismatch for %s: expected %s, got %s',
                $archiveName,
                $checksums[$archiveName],
                $actual
            ));
        }

        $extractDir = NativeBinary::cacheRoot()
            . DIRECTORY_SEPARATOR . 'extract'
            . DIRECTORY_SEPARATOR . uniqid('morfx-', true);
        $this->downloader->ensureDirectory($extractDir);

        try {
            $this->extract($archivePath, $extractDir);
            $binary = $this->findBinary($extractDir);
            $this->downloader->ensureDirectory(dirname($target));

            if (!@copy($binary, $target)) {
                throw new \RuntimeException('failed to copy native binary to ' . $target);
            }

            if ($this->platform->os !== 'windows') {
                @chmod($target, 0755);
            }
        } finally {
            $this->removeDirectory($extractDir);
        }

        return $target;
    }

    public static function parseChecksums(string $content): array
    {
        $checksums = [];
        foreach (preg_split('/\R/', $content) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (!preg_match('/^([a-fA-F0-9]{64})\s+\*?(.+)$/', $line, $matches)) {
                continue;
            }

            $checksums[basename(trim($matches[2]))] = strtolower($matches[1]);
        }

        return $checksums;
    }

    private function releaseUrl(string $asset): string
    {
        return sprintf(
            'https://github.com/%s/releases/download/v%s/%s',
            $this->repository,
            ltrim($this->version, 'v'),
            rawurlencode($asset)
        );
    }

    private function extract(string $archivePath, string $extractDir): void
    {
        if (str_ends_with($archivePath, '.zip')) {
            $zip = new ZipArchive();
            if ($zip->open($archivePath) !== true) {
                throw new \RuntimeException('failed to open zip archive ' . $archivePath);
            }
            $zip->extractTo($extractDir);
            $zip->close();
            return;
        }

        if (str_ends_with($archivePath, '.tar.gz')) {
            $tarPath = substr($archivePath, 0, -3);
            if (!is_file($tarPath)) {
                (new PharData($archivePath))->decompress();
            }
            (new PharData($tarPath))->extractTo($extractDir, null, true);
            return;
        }

        throw new \RuntimeException('unsupported archive type: ' . $archivePath);
    }

    private function findBinary(string $directory): string
    {
        $expected = $this->platform->executableName();
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getFilename() === $expected) {
                return $file->getPathname();
            }
        }

        throw new \RuntimeException('archive did not contain ' . $expected);
    }

    private function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }

        @rmdir($directory);
    }
}

