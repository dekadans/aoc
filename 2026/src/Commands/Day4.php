<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:4')]
class Day4 extends Command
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
        $barcodes = $inputReader->read(4, $test)
            |> (fn($x) => explode("\n", $x));

        $part1 = $barcodes
            |> (fn($x) => array_map($this->solve(...), $x))
            |> array_sum(...);

        $part2 = implode("", $barcodes)
            |> $this->solve(...);

        $io->writeln("Part 1: $part1");
        $io->writeln("Part 2: $part2");

        return Command::SUCCESS;
    }

    private function solve(string $code): int
    {
        for ($length = 1; $length <= strlen($code); $length++) {
            $tryInstruction = substr($code, 0, $length);

            for ($c = $length; $c < strlen($code); $c++) {
                $i = $c % $length;

                if ($tryInstruction[$i] === '?') {
                    $tryInstruction[$i] = $code[$c];
                } elseif ($code[$c] === '?' || $code[$c] === $tryInstruction[$i]) {
                    continue;
                } else {
                    continue 2;
                }
            }

            return $length;
        }

        return 0;
    }
}