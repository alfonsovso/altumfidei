<?php

namespace App\Support;

use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Tracks which topics a reader has read. Signed-in readers are stored in the database,
 * guests in the session. Used to unlock the saints gallery.
 */
class ReadingProgress
{
    public const SESSION_KEY = 'read_topics';

    public function __construct(private Request $request) {}

    public function markRead(Topic $topic): void
    {
        $user = $this->request->user();

        if ($user instanceof User) {
            DB::table('topic_reads')->insertOrIgnore([
                'user_id' => $user->id,
                'topic_id' => $topic->id,
                'read_at' => now(),
            ]);

            return;
        }

        if ($this->request->hasSession()) {
            $ids = $this->request->session()->get(self::SESSION_KEY, []);
            $this->request->session()->put(self::SESSION_KEY, array_values(array_unique([...$ids, $topic->id])));
        }
    }

    /**
     * @return array<int, int>
     */
    public function readTopicIds(): array
    {
        $user = $this->request->user();

        if ($user instanceof User) {
            return DB::table('topic_reads')->where('user_id', $user->id)->pluck('topic_id')->map(fn ($id): int => (int) $id)->all();
        }

        if (! $this->request->hasSession()) {
            return [];
        }

        return array_map('intval', $this->request->session()->get(self::SESSION_KEY, []));
    }

    /**
     * The site owner and the team see the whole gallery.
     */
    public function unlocksEverything(): bool
    {
        $user = $this->request->user();

        return $user instanceof User && $user->isPanelUser();
    }
}
