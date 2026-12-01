<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:1')]
class Day1 extends Command
{
    public function __invoke(
        SymfonyStyle $io,
        LoggerInterface $logger,
        InputReader $inputReader,
        #[Option] bool $test = false
    ): int {
        $countedIds = $inputReader->read(1, $test)
            |> (fn($x) => explode("\n", $x))
            |> array_count_values(...);

        arsort($countedIds);
        $sortedIds = array_keys($countedIds);

        $part1 = $sortedIds
                |> (fn($x) => array_slice($x, 0, 3))
                |> array_product(...);

        $part2 = $sortedIds
                |> (fn($x) => array_slice($x, -3))
                |> array_product(...);

        $io->text("Part 1: $part1");
        $io->text("Part 2: $part2");

        return Command::SUCCESS;
    }
}