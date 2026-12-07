<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:7')]
class Day7 extends Command
{
    public function __construct(private LoggerInterface $logger)
    {
        parent::__construct();
    }

    private array $instructions = [];

    public function __invoke(
        SymfonyStyle $io,
        InputReader $inputReader,
        #[Option] bool $test = false
    ): int {
        $data = $inputReader->read(7, $test);

        foreach (explode("\n", $data) as $instruction) {
            preg_match('/^[A-Z]+/', $instruction, $id);
            $this->instructions[$id[0]] = $instruction;
        }

        $coords = $this->find('SHOVEL');
        $io->writeln("Part 1: $coords[0],$coords[1]");

        return Command::SUCCESS;
    }

    private function find($id): array
    {
        $instruction = $this->instructions[$id] ?? '';

        $regex = [
            'atCoordinates' => '/at ([0-9]+),([0-9]+)/',
            'relativeFrom' => '/([+-])([0-9]+),([+-])([0-9]+) from ([A-Z]+)/',
            'between' => '/between ([A-Z]+) and ([A-Z]+)/'
        ];

        if (preg_match($regex['atCoordinates'], $instruction, $parsed)) {
            [,$x,$y] = $parsed;
            return [(int) $x, (int) $y];
        } elseif (preg_match($regex['relativeFrom'], $instruction, $parsed)) {
            [,$xDir,$xRel,$yDir,$yRel,$subject] = $parsed;
            [$x, $y] = $this->find($subject);

            $x = match ($xDir) {
                '+' => (int) $x + (int) $xRel,
                '-' => (int) $x - (int) $xRel,
            };
            $y = match ($yDir) {
                '+' => (int) $y + (int) $yRel,
                '-' => (int) $y - (int) $yRel,
            };

            return [$x, $y];
        } elseif (preg_match($regex['between'], $instruction, $parsed)) {
            $a = $this->find($parsed[1]);
            $b = $this->find($parsed[2]);

            $x = ($a[0] + $b[0]) / 2;
            $y = ($a[1] + $b[1]) / 2;

            return [$x, $y];
        }

        throw new \Exception('Unknown instruction');
    }
}