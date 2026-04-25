<?php

declare(strict_types=1);

namespace Oxhq\Morfx;

final class Downloader
{
    public function get(string $url): string
    {
        $context = stream_context_create([
            'http' => [
                'header' => "User-Agent: morfx-php\r\n",
                'timeout' => 120,
            ],
        ]);

        $content = @file_get_contents($url, false, $context);
        if ($content === false) {
            throw new \RuntimeException('failed to download ' . $url);
        }

        return $content;
    }

    public function downloadTo(string $url, string $path): void
    {
        $this->ensureDirectory(dirname($path));

        $tmp = $path . '.tmp';
        $bytes = @file_put_contents($tmp, $this->get($url), LOCK_EX);
        if ($bytes === false) {
            throw new \RuntimeException('failed to write download to ' . $tmp);
        }

        if (!@rename($tmp, $path)) {
            @unlink($tmp);
            throw new \RuntimeException('failed to move download into place at ' . $path);
        }
    }

    public function ensureDirectory(string $directory): void
    {
        if (is_dir($directory)) {
            return;
        }

        if (!@mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('failed to create directory ' . $directory);
        }
    }
}

