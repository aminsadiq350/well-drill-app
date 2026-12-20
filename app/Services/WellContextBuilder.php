<?php

namespace App\Services;

use App\Models\Well;
use App\Models\WellDataPoint;
use Illuminate\Support\Collection;

/**
 * Turns a well and a user question into the data the chat model needs.
 *
 * Every question gets a summary of the well. If the question mentions depths,
 * the matching rows are added, so the model answers from real readings.
 * Values use the same units as the charts: rock shares in percent, and DT and
 * GR divided by 10.
 */
class WellContextBuilder
{
    /** Limits how much data one question can send to the model. */
    private const MAX_RANGE_ROWS = 40;
    private const MAX_DEPTHS = 5;

    private const METRES_PER_FOOT = 0.3048;

    private const ROCKS = [
        'percent_sh' => 'shale (SH)',
        'percent_ss' => 'sandstone (SS)',
        'percent_ls' => 'limestone (LS)',
        'percent_dol' => 'dolomite (DOL)',
        'percent_anh' => 'anhydrite (ANH)',
        'percent_coal' => 'coal',
        'percent_salt' => 'salt',
    ];

    private const NUMBER = '(\d{1,3}(?:,\d{3})+(?:\.\d+)?|\d+(?:\.\d+)?)';
    private const UNIT = '(?:\s*(metres?|meters?|m|feet|foot|ft)\b)?';

    public function build(Well $well, string $question): string
    {
        $points = $well->wellDataPoints()->orderBy('depth')->get();

        if ($points->isEmpty()) {
            return "The selected well '{$well->name}' has no data points.";
        }

        return implode("\n", [
            ...$this->summary($well, $points),
            ...$this->requestedDepths($points, $question),
        ]);
    }

    /** @return string[] */
    private function summary(Well $well, Collection $points): array
    {
        $lines = [
            "Data for the selected well '{$well->name}':",
            "Depth records: {$points->count()}, from {$points->first()->depth} m to {$points->last()->depth} m.",
            'DT: ' . $this->logStats($points, 'dt') . '.',
            'GR: ' . $this->logStats($points, 'gr') . '.',
            'Rock composition over the whole well:',
        ];

        foreach (self::ROCKS as $column => $name) {
            $highest = $points->sortByDesc($column)->first();

            if ($highest->$column > 0) {
                $lines[] = "- {$name}: average {$this->percent($points->avg($column))}, "
                    . "highest {$this->percent($highest->$column)} at {$highest->depth} m";
            }
        }

        return $lines;
    }

    /** @return string[] */
    private function requestedDepths(Collection $points, string $question): array
    {
        $min = $points->first()->depth;
        $max = $points->last()->depth;

        if ($range = $this->findRange($question)) {
            [$from, $to] = $range;

            // Two numbers outside the well are either a missing depth or not
            // depths at all. The summary already states the recorded range.
            if ($to < $min || $from > $max) {
                return ["No readings exist between {$from} m and {$to} m."];
            }

            return $this->rangeRows($points, $from, $to);
        }

        $lines = [];

        foreach ($this->findDepths($question, $min, $max) as $depth) {
            if ($depth < $min || $depth > $max) {
                $lines[] = "No reading exists at {$depth} m: it is outside the recorded depths.";
                continue;
            }

            $nearest = $points->sortBy(fn (WellDataPoint $point) => abs($point->depth - $depth))->first();
            $lines[] = "Closest reading to {$depth} m: " . $this->describe($nearest);
        }

        return $lines;
    }

    /** @return string[] */
    private function rangeRows(Collection $points, float $from, float $to): array
    {
        $rows = $points->whereBetween('depth', [$from, $to])->values();

        if ($rows->isEmpty()) {
            return ["No readings exist between {$from} m and {$to} m."];
        }

        $averages = collect(self::ROCKS)
            ->filter(fn ($name, $column) => $rows->avg($column) > 0)
            ->map(fn ($name, $column) => "{$name} {$this->percent($rows->avg($column))}")
            ->implode(', ');

        $lines = [
            "Between {$from} m and {$to} m there are {$rows->count()} readings.",
            "Average composition in this range: {$averages}.",
            'DT in this range: ' . $this->logStats($rows, 'dt') . '.',
            'GR in this range: ' . $this->logStats($rows, 'gr') . '.',
        ];

        $shown = $rows;

        if ($rows->count() > self::MAX_RANGE_ROWS) {
            // Spread the sample evenly and keep both ends of the range.
            $step = ($rows->count() - 1) / (self::MAX_RANGE_ROWS - 1);
            $shown = collect(range(0, self::MAX_RANGE_ROWS - 1))
                ->map(fn (int $i) => $rows[(int) round($i * $step)]);
            $lines[] = "{$shown->count()} evenly spaced readings from this range:";
        } else {
            $lines[] = 'Readings:';
        }

        return [...$lines, ...$shown->map(fn (WellDataPoint $point) => '- ' . $this->describe($point))];
    }

    /**
     * Finds "between 1,200 and 1,300 m", "from 1200 to 1300" or "1200-1300 ft".
     *
     * @return array{float, float}|null Shallow and deep end, in metres.
     */
    private function findRange(string $question): ?array
    {
        $number = self::NUMBER . self::UNIT;
        $patterns = [
            "/\bbetween\s+{$number}\s+(?:and|to)\s+{$number}/iu",
            "/(?<![\d.,]){$number}\s*(?:to|-|–)\s*{$number}/iu",
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $question, $match, PREG_UNMATCHED_AS_NULL)) {
                // In "4000 to 5000 ft" the unit belongs to both numbers.
                $secondUnit = $match[4] ?? $match[2];
                $firstUnit = $match[2] ?? $secondUnit;
                $ends = [$this->metres($match[1], $firstUnit), $this->metres($match[3], $secondUnit)];
                sort($ends);

                return $ends;
            }
        }

        return null;
    }

    /**
     * Finds single depths. A number counts as a depth if it has a unit or
     * follows a word such as "at". Any other number counts only if it falls
     * inside the well, so "top 3 rocks" is not read as a depth.
     *
     * @return float[] Depths in metres.
     */
    private function findDepths(string $question, float $min, float $max): array
    {
        $pattern = '/(?:\b(at|depth|depth of|near|around)\s+)?(?<![\d.,])' . self::NUMBER . self::UNIT . '/iu';
        preg_match_all($pattern, $question, $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);

        return collect($matches)
            ->map(fn (array $match) => [
                'depth' => $this->metres($match[2], $match[3] ?? null),
                'explicit' => ($match[1] ?? null) !== null || ($match[3] ?? null) !== null,
            ])
            ->filter(fn (array $found) => $found['explicit'] || ($found['depth'] >= $min && $found['depth'] <= $max))
            ->pluck('depth')
            ->unique()
            ->take(self::MAX_DEPTHS)
            ->values()
            ->all();
    }

    private function metres(string $number, ?string $unit): float
    {
        $value = (float) str_replace(',', '', $number);

        return $unit !== null && str_starts_with(strtolower($unit), 'f')
            ? round($value * self::METRES_PER_FOOT, 2)
            : $value;
    }

    private function describe(WellDataPoint $point): string
    {
        $rocks = collect(self::ROCKS)
            ->filter(fn ($name, $column) => $point->$column > 0)
            ->sortByDesc(fn ($name, $column) => $point->$column)
            ->map(fn ($name, $column) => "{$name} {$this->percent($point->$column)}")
            ->implode(', ');

        return "{$point->depth} m: " . ($rocks ?: 'no composition recorded')
            . ", DT {$this->logValue($point->dt)}, GR {$this->logValue($point->gr)}";
    }

    private function logStats(Collection $points, string $column): string
    {
        return "average {$this->logValue($points->avg($column))}, "
            . "lowest {$this->logValue($points->min($column))}, "
            . "highest {$this->logValue($points->max($column))}";
    }

    private function percent(float $share): string
    {
        return round($share * 100, 1) . '%';
    }

    private function logValue(float $raw): string
    {
        return (string) round($raw / 10, 2);
    }
}
