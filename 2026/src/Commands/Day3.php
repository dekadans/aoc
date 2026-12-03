<?php

namespace AOC2026\Commands;

use AOC2026\Services\InputReader;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand('day:3')]
class Day3 extends Command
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
        $grid = $inputReader->read(3, $test)
            |> (fn($x) => explode("\n", $x))
            |> (fn($x) => array_map(str_split(...), $x));

        $part1 = $this->regularSquares($grid);
        $io->writeln("Part 1: $part1");

        $part2 = $part1 + $this->tiltedSquares($grid);
        $io->writeln("Part 2: $part2");

        return Command::SUCCESS;
    }

    private function regularSquares(array $grid): int
    {
        $squares = 0;

        for ($row = 0; $row < count($grid)-1; $row++) {
            $trees = array_keys($grid[$row], '#');

            for ($l = 0; $l < count($trees)-1; $l++) {
                $left = $trees[$l];

                for ($r = count($trees)-1; $r > $l; $r--) {
                    $right = $trees[$r];

                    $distance = $right-$left;
                    $lowerRow = $grid[$row+$distance] ?? null;

                    if ($lowerRow && $lowerRow[$left] === '#' && $lowerRow[$right] === '#') {
                        $squares++;
                    }
                }
            }
        }

        return $squares;
    }

    private function tiltedSquares(array $grid): int
    {
        $squares = 0;

        $columnGrid = array_fill(0, count($grid[0]), []);
        for ($i = 0; $i < count($grid); $i++) {
            for ($j = 0; $j < count($grid[$i]); $j++) {
                $columnGrid[$j][$i] = $grid[$i][$j];
            }
        }

        for ($row = 0; $row < count($grid)-1; $row++) {
            $rowTrees = array_keys($grid[$row], '#');

            for ($t = 0; $t < count($rowTrees); $t++) {
                $top = [$row, $rowTrees[$t]];

                for ($rightCol = $top[1]+1; $rightCol < count($columnGrid); $rightCol++) {
                    $colTrees = array_keys($columnGrid[$rightCol], '#');

                    foreach ($colTrees as $rightRow) {
                        if ($rightRow <= $row) continue;

                        $right = [$rightRow, $rightCol];

                        $rowDistance = $right[1] - $top[1];
                        $colDistance = $right[0] - $top[0];

                        $left = [$top[0] + $rowDistance, $top[1] - $colDistance];
                        $bottom = [$right[0] + $rowDistance, $right[1] - $colDistance];

                        $leftTree = $grid[$left[0]][$left[1]] ?? null;
                        $bottomTree = $grid[$bottom[0]][$bottom[1]] ?? null;

                        if ($leftTree === '#' && $bottomTree === '#') {
                            $squares++;
                        }
                    }
                }
            }
        }

        return $squares;
    }
}