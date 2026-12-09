<?php

namespace App\Http\Controllers;

use App\Models\Saint;
use App\Support\LiturgicalCalendar;
use App\Support\ReadingProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Throwable;

/**
 * Dynamic liturgical calendar: any month (?mes=2027-03), any day (?dia=2027-03-19), with the
 * season, week, cycles, color and celebration of every day and the saints of the gallery.
 */
class CalendarController extends Controller
{
    public function __invoke(Request $request, ReadingProgress $progress): View
    {
        $today = Carbon::today();
        $selected = $this->parseDay((string) $request->query('dia')) ?? $today;
        $month = $this->parseMonth((string) $request->query('mes')) ?? $selected->copy()->startOfMonth();

        // A day outside the month shown is moved to it (to today if it is in the month).
        if (! $selected->isSameMonth($month)) {
            $selected = $today->isSameMonth($month) ? $today : $month->copy();
        }

        $read = $progress->readTopicIds();
        $all = $progress->unlocksEverything();

        $gallery = Saint::query()->published()->whereNotNull('feast_month')->with('topics:id')->get();

        $saintsOn = fn (Carbon $day): Collection => $gallery
            ->filter(fn (Saint $saint): bool => (int) $saint->feast_month === $day->month && (int) $saint->feast_day_number === $day->day)
            ->map(fn (Saint $saint): array => ['saint' => $saint, 'unlocked' => $all || $saint->isUnlockedFor($read)])
            ->values();

        $monthSaints = $gallery
            ->filter(fn (Saint $saint): bool => (int) $saint->feast_month === $month->month)
            ->groupBy(fn (Saint $saint): int => (int) $saint->feast_day_number)
            ->map->count();

        $day = LiturgicalCalendar::day($selected);
        $season = LiturgicalCalendar::seasonWithRange($selected);

        $upcomingSaints = $gallery
            ->map(fn (Saint $saint): array => ['saint' => $saint, 'date' => $saint->nextFeast($today), 'unlocked' => $all || $saint->isUnlockedFor($read)])
            ->filter(fn (array $item): bool => $item['date'] !== null)
            ->sortBy(fn (array $item) => $item['date'])
            ->take(8)
            ->values();

        return view('site.calendar', [
            'today' => $today,
            'selected' => $selected,
            'month' => $month,
            'day' => $day,
            'season' => $season,
            'seasonProgress' => $this->progress($season['start'], $season['end'], $selected),
            'weeks' => LiturgicalCalendar::month($month->year, $month->month),
            'monthSaints' => $monthSaints,
            'daySaints' => $saintsOn($selected),
            'segments' => LiturgicalCalendar::yearSegments($day->liturgicalYear),
            'celebrations' => LiturgicalCalendar::upcoming($today, 10),
            'saints' => $upcomingSaints,
        ]);
    }

    private function parseMonth(string $value): ?Carbon
    {
        if (! preg_match('/^(\d{4})-(\d{2})$/', $value, $match) || (int) $match[2] < 1 || (int) $match[2] > 12) {
            return null;
        }

        $year = (int) $match[1];

        return $year >= 1900 && $year <= 2199 ? Carbon::create($year, (int) $match[2], 1)->startOfDay() : null;
    }

    private function parseDay(string $value): ?Carbon
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $value)?->startOfDay();
        } catch (Throwable) {
            return null;
        }

        return $date !== null && $date->format('Y-m-d') === $value && $date->year >= 1900 && $date->year <= 2199 ? $date : null;
    }

    private function progress(Carbon $start, Carbon $end, Carbon $date): int
    {
        $total = max((int) $start->diffInDays($end) + 1, 1);
        $elapsed = (int) $start->diffInDays($date) + 1;

        return (int) round(min(max($elapsed / $total, 0), 1) * 100);
    }
}
