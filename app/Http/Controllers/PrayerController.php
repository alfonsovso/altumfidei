<?php

namespace App\Http\Controllers;

use App\Enums\LiturgicalSeason;
use App\Models\PrayerIntention;
use App\Models\User;
use App\Support\LiturgicalCalendar;
use App\Support\LiturgicalDay;
use App\Support\References;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Spaces to pray and listen: lectio divina, discernment of spirits and the intentions wall.
 */
class PrayerController extends Controller
{
    public function index(): View
    {
        return view('site.prayer.index', [
            'day' => LiturgicalCalendar::day(Carbon::today()),
        ]);
    }

    public function lectio(): View
    {
        return view('site.prayer.lectio', [
            'day' => LiturgicalCalendar::day(Carbon::today()),
        ]);
    }

    public function discernment(): View
    {
        return view('site.prayer.discernment');
    }

    /**
     * The 3D rosary: the mysteries of today are chosen by the day of the week (RVM 38).
     */
    public function rosary(): View
    {
        $today = match (Carbon::today()->dayOfWeek) {
            Carbon::MONDAY, Carbon::SATURDAY => 'joyful',
            Carbon::TUESDAY, Carbon::FRIDAY => 'sorrowful',
            Carbon::THURSDAY => 'luminous',
            default => 'glorious',
        };

        return view('site.prayer.rosary', [
            'content' => References::enrich(trans('devotions.rosary')),
            'prayers' => trans('devotions.prayers'),
            'todaySet' => $today,
        ]);
    }

    public function cross(): View
    {
        return view('site.prayer.cross', [
            'content' => References::enrich(trans('devotions.cross')),
        ]);
    }

    /**
     * Interactive map of the Mass, preset to the kind of day and season of today.
     */
    public function mass(): View
    {
        $day = LiturgicalCalendar::day(Carbon::today());

        $season = match ($day->season) {
            LiturgicalSeason::Triduum => 'lent',
            default => $day->season->value,
        };

        return view('site.prayer.mass', [
            'content' => References::enrich(trans('devotions.mass')),
            'day' => $day,
            'today' => [
                'type' => $day->rank ?? 'weekday',
                'season' => $season,
                'color' => $day->colorKey,
                'easterOctave' => $day->season === LiturgicalSeason::Easter && $day->week === 1,
            ],
            'colors' => LiturgicalDay::HEX + ['black' => '#1d1d1f'],
        ]);
    }

    public function intentions(Request $request): View
    {
        abort_unless(SiteSettings::prayerWallEnabled(), 404);

        return view('site.prayer.intentions', [
            'intentions' => PrayerIntention::query()->approved()->with('user')->latest()->paginate(20),
            'prayed' => (array) $request->session()->get('prayed_for', []),
        ]);
    }

    public function storeIntention(Request $request): RedirectResponse
    {
        abort_unless(SiteSettings::prayerWallEnabled(), 404);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:5', 'max:600'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $approved = $user->isPanelUser() || ! SiteSettings::intentionsRequireApproval();

        PrayerIntention::query()->create([
            'user_id' => $user->id,
            'body' => $data['body'],
            'is_anonymous' => $request->boolean('is_anonymous'),
            'is_approved' => $approved,
        ]);

        return redirect()->route('prayer.intentions')
            ->with('status', $approved ? ui('prayer.intentions.published') : ui('prayer.intentions.pending'));
    }

    /**
     * "I prayed for this". Counted once per visitor session.
     */
    public function prayFor(Request $request, PrayerIntention $intention): RedirectResponse
    {
        abort_unless(SiteSettings::prayerWallEnabled() && $intention->is_approved, 404);

        $prayed = (array) $request->session()->get('prayed_for', []);

        if (! in_array($intention->id, $prayed, true)) {
            $intention->increment('prayers_count');
            $request->session()->put('prayed_for', [...$prayed, $intention->id]);
        }

        return redirect()->to(route('prayer.intentions', ['page' => $request->integer('page') ?: null]).'#intention-'.$intention->id);
    }
}
