<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:9')]
class Day9 extends Command
{
    public function __construct(private LoggerInterface $logger)
    {
        parent::__construct();
    }

    private array $grid = [];

    public function __invoke(
        SymfonyStyle $io,
        InputReader $inputReader,
        #[Option] bool $test = false
    ): int {
        $this->grid = $inputReader->read(9, $test)
                |> (fn($x) => explode("\n", $x))
                |> (fn($x) => array_map(str_split(...), $x));

        // Iteratively identify damaged traces.

        do {
            $changes = 0;
            for ($y = 0; $y < count($this->grid); $y++) {
                for ($x = 0; $x < count($this->grid[$y]); $x++) {
                    if ($this->grid[$y][$x] !== '.') {
                        continue;
                    }

                    $replaced = $this->identifyTrace($y, $x);
                    if ($replaced) {
                        $this->grid[$y][$x] = $replaced;
                        $changes++;
                    }
                }
            }

            $this->logger->debug("Completed loop with $changes updates.");
        } while ($changes > 0);

        // Loop though all and calculate printing time

        $printTime = ['|' => 2, '-' => 3, 'F' => 5, '7' => 7, 'L' => 11, 'J' => 13];
        $time = 0;

        for ($y = 0; $y < count($this->grid); $y++) {
            for ($x = 0; $x < count($this->grid[$y]); $x++) {
                $trace = $this->grid[$y][$x];
                if (array_key_exists($trace, $printTime)) {
                    $time += (1 + $y + ($x * 1000)) * $printTime[$trace];
                }
            }
        }

        $io->writeln("Part 1: $time");

        return Command::SUCCESS;
    }

    private function identifyTrace(int $row, int $col): ?string
    {
        $surroundings = [
            $this->grid[$row-1][$col] ?? '#',
            $this->grid[$row][$col+1] ?? '#',
            $this->grid[$row+1][$col] ?? '#',
            $this->grid[$row][$col-1] ?? '#',
        ];

        $isConnecting = [    // Surrounding traces connecting from...
            ['|', 'F', '7'], // above
            ['-', '7', 'J'], // right
            ['|', 'J', 'L'], // below
            ['-', 'L', 'F']  // left
        ];

        for ($i = 0; $i < 4; $i++) {
            if (in_array($surroundings[$i], $isConnecting[$i])) {
                $surroundings[$i] = 3;
            } elseif ($surroundings[$i] === '.') {
                $surroundings[$i] = 5;
            } else {
                $surroundings[$i] = 0;
            }
        }

        $directions = match (array_sum($surroundings)) {
            6, 8, 10 => array_filter($surroundings, fn($x) => $x > 0),
            11, 16 => array_filter($surroundings, fn($x) => $x === 3),
            default => []
        } |> array_keys(...);

        if ($directions) {
            $potential = [       // Available traces for connecting to...
                ['|', 'J', 'L'], // above
                ['-', 'F', 'L'], // right
                ['|', 'F', '7'], // below
                ['-', 'J', '7']  // left
            ];

            $relevantTraces = array_map(fn($dir) => $potential[$dir], $directions);
            $replacement = array_intersect(...$relevantTraces) |> array_values(...);
            return $replacement[0];
        }

        return null;
    }
}