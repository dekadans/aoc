<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:2')]
class Day2 extends Command
{
    public function __invoke(
        SymfonyStyle $io,
        LoggerInterface $logger,
        InputReader $inputReader,
        #[Option] bool $test = false
    ): int {
        $program = str_split($inputReader->read(2, $test));

        $part1 = $this->runProgram($program);
        $io->writeln("Part 1: $part1");

        $part2order = ['r', 'v', 'b', 'g', 'y', 'o'];
        usort($program, fn($a, $b) => array_search($a, $part2order) <=> array_search($b, $part2order));

        $part2 = $this->runProgram($program);
        $io->writeln("Part 2: $part2");

        return Command::SUCCESS;
    }

    private function runProgram(array $program): int
    {
        $waypoints = ['r', 'o', 'y', 'g', 'b', 'v'];
        $laps = $pos = 0;

        foreach ($program as $next) {
            $moveTo = array_search($next, $waypoints);
            if ($moveTo <= $pos) {
                $laps++;
            }
            $pos = $moveTo;
        }

        return count($waypoints) * $laps + $pos;
    }
}