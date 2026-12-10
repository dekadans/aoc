<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:10')]
class Day10 extends Command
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
        $result = $inputReader->read(10, $test)
            |> (fn($x) => explode("\n\n", $x))
            |> (fn($x) => array_map($this->solveRegion(...), $x))
            |> array_product(...);

        $io->writeln("Part 1: $result");

        return Command::SUCCESS;
    }

    private function solveRegion(string $region): int
    {
        $grid = explode("\n", $region)
            |> (fn($x) => array_map(str_split(...), $x));

        $robotRow = 1;
        $robotCols = array_keys($grid[1], '@');
        $shelterRow = count($grid)-2;
        $shelterCols = array_keys($grid[$shelterRow], 'S');

        $steps = 0;

        for ($i = 0; $i < count($robotCols); $i++) {
            $r = [$robotCols[$i], $robotRow];
            $s = [$shelterCols[$i], $shelterRow];

            $steps += $this->bfs($grid, $r, $s);
        }

        return $steps;
    }

    private function bfs(array $maze, array $start, array $goal): int
    {
        $queue = new \SplQueue();
        $queue->enqueue($start);
        $path = [
            "$start[0],$start[1]" => null
        ];

        while (!$queue->isEmpty()) {
            [$x, $y] = $queue->dequeue();

            $directions = [[$x, $y-1], [$x+1, $y], [$x, $y+1], [$x-1, $y]];
            foreach ($directions as $p) {
                $ps = "$p[0],$p[1]";
                $value = $maze[$p[1]][$p[0]] ?? null;

                if (in_array($value, [null, '#']) || array_key_exists($ps, $path)) {
                    continue;
                }

                $path[$ps] = "$x,$y";
                $queue->enqueue($p);

                if ($p === $goal) {
                    $inPath = $ps;
                    $steps = 0;
                    while ($inPath !== null) {
                        $inPath = $path[$inPath];
                        $steps++;
                    }

                    return $steps-1;
                }
            }
        }

        return 0;
    }
}