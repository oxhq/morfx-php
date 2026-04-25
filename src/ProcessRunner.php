<?php

declare(strict_types=1);

namespace Oxhq\Morfx;

final class ProcessRunner
{
    public function run(string $binary, array $args): int
    {
        $command = array_merge([$binary], $args);
        $process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes);

        if (!is_resource($process)) {
            throw new \RuntimeException('failed to start native Morfx binary: ' . $binary);
        }

        $exitCode = proc_close($process);
        return is_int($exitCode) ? $exitCode : 1;
    }
}

