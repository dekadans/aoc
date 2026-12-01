<?php

namespace AOC2026\Services;

use DI\Attribute\Inject;

class InputReader
{
    public function __construct(
        #[Inject('app.root')] private string $appRoot
    ) {}

    public function read(int $day, bool $test): string
    {
        $filename = $day . ($test ? '-test' : '') . '.txt';
        $path = $this->appRoot . "/inputs/$filename";

        if (!file_exists($path)) {
            throw new \Exception("Solution input $filename does not exist!");
        }

        return file_get_contents($path);
    }
}