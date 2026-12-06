<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:5')]
class Day5 extends Command
{
    public function __construct(private LoggerInterface $logger)
    {
        parent::__construct();
    }

    private array $buttons = [];

    public function __invoke(
        SymfonyStyle $io,
        InputReader $inputReader,
        #[Option] bool $test = false
    ): int {
        preg_match_all(
            '#\[([0-9a-z*/\->]*)]#',
            $inputReader->read(5, $test),
            $buttonRegex
        );
        $this->buttons = $buttonRegex[1];

        $part1 = $this->part1();
        $io->writeln("Part 1: $part1");

        $part2 = array_sum($this->part2('0', []));
        $io->writeln("Part 2: $part2");

        return Command::SUCCESS;
    }

    private function part1(): int
    {
        $numbers = [];

        foreach ($this->buttons as $first) {
            $firstVal = $this->pressButton('0', $first);
            $numbers[] = (int) $firstVal;

            foreach ($this->buttons as $second) {
                $secondVal = $this->pressButton($firstVal, $second);
                $numbers[] = (int) $secondVal;

                foreach ($this->buttons as $third) {
                    $thirdVal = $this->pressButton($secondVal, $third);
                    $numbers[] = (int) $thirdVal;
                }
            }
        }

        return array_sum(array_unique($numbers));
    }

    private function part2(string $value, array $numbers): array
    {
        foreach ($this->buttons as $button) {
            $new = $this->pressButton($value, $button);
            if (strlen($new) > 4) {
                continue;
            }
            if (!in_array((int) $new, $numbers)) {
                $numbers[] = (int) $new;
                $numbers = $this->part2($new, $numbers);
            }
        }

        return $numbers;
    }

    private function pressButton(string $value, string $button): string
    {
        if (is_numeric($button)) {
            $value = $value === '0' ? $button : $value.$button;
        } elseif ($button[0] === '*') {
            $value = (int) $value * (int) $button[1];
        } elseif ($button[0] === '/') {
            $value = floor((int) $value / (int) $button[1]);
        } elseif ($button === 'oct') {
            $value = decoct((int) $value);
        } elseif ($button === 'bksp') {
            $value = strlen($value) > 1 ? substr($value, 0, -1) : '0';
        } elseif (preg_match_all('/([0-9])->([0-9])/', $button, $btnVals)) {
            $value = str_replace($btnVals[1][0], $btnVals[2][0], $value);
        }

        return $value;
    }
}