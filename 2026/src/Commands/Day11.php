<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:11')]
class Day11 extends Command
{
    public function __construct(private LoggerInterface $logger)
    {
        parent::__construct();
    }

    public function __invoke(
        SymfonyStyle $io,
        InputReader $inputReader,
        #[Option] bool $test = false
    ): int {
        $part1 = $inputReader->read(11, $test)
            |> (fn($x) => explode("\n", $x))
            |> (fn($x) => array_reduce($x, $this->runInstruction(...), 2026));

        $io->writeln("Part 1: $part1");

        return Command::SUCCESS;
    }

    private function runInstruction(int $acc, string $instruction): int
    {
        $instruction = explode(" ", $instruction);
        [,,$term1, $op, $term2] = $instruction;

        [$term1, $term2] = match ($term1) {
            'acc' => [$acc, (int) $term2],
            default => [(int) $term1, $acc]
        };

        $isConditional = isset($instruction[5]);
        $run = true;

        if ($isConditional) {
            [$comp, $value] = array_slice($instruction, 7);

            $run = match ($comp) {
                '>' => $acc > (int) $value,
                '<' => $acc < (int) $value,
            };
        }

        if ($run) {
            $acc = match ($op) {
                '+' => $term1 + $term2,
                '-' => $term1 - $term2
            };
        }

        return $acc;
    }
}