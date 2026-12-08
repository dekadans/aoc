<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:8')]
class Day8 extends Command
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
        $regex = "/Seed: (\w+)\nPassword start: (\d+)\nPassword length: (\d+)/";
        preg_match($regex, $inputReader->read(8, $test), $m);
        [,$seed,$start,$length] = $m;

        $n = 0;
        while (strlen($seed) < (int) $start + (int) $length) {
            $n++;
            $seed .= substr($seed, $n-1, $n)
                |> str_split(...)
                |> array_reverse(...)
                |> (fn($x) => implode('', $x));
        }

        $password = substr($seed, $start-1, $length);
        $io->writeln("Part 1: $password");

        return Command::SUCCESS;
    }
}