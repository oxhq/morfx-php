<?php

declare(strict_types=1);

namespace Oxhq\Morfx;

final readonly class NativeBinary
{
    public function __construct(
        private string $path,
        private string $source,
    ) {
    }

    public static function resolve(string $version, Platform $platform): self
    {
        $envPath = trim((string) getenv('MORFX_BINARY'));
        if ($envPath !== '') {
            return new self($envPath, 'MORFX_BINARY');
        }

        return new self(self::cachedPath($version, $platform), 'cache');
    }

    public static function packageRoot(): string
    {
        return dirname(__DIR__);
    }

    public static function cacheRoot(): string
    {
        return self::packageRoot() . DIRECTORY_SEPARATOR . '.morfx';
    }

    public static function cachedPath(string $version, Platform $platform): string
    {
        return self::cacheRoot()
            . DIRECTORY_SEPARATOR . 'bin'
            . DIRECTORY_SEPARATOR . 'v' . ltrim($version, 'v')
            . DIRECTORY_SEPARATOR . $platform->key()
            . DIRECTORY_SEPARATOR . $platform->executableName();
    }

    public static function skipDownload(): bool
    {
        $value = strtolower(trim((string) getenv('MORFX_SKIP_DOWNLOAD')));
        return in_array($value, ['1', 'true', 'yes'], true);
    }

    public function path(): string
    {
        return $this->path;
    }

    public function source(): string
    {
        return $this->source;
    }

    public function exists(): bool
    {
        return is_file($this->path) && ($this->source !== 'MORFX_BINARY' || is_executable($this->path));
    }
}

