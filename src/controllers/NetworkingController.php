<?php
class NetworkingController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $contacts = Db::all('SELECT * FROM networking_contacts WHERE user_id=? ORDER BY created_at DESC', [$uid]);
        $searches = Db::all("SELECT * FROM content_snippets WHERE user_id=? AND kind='boolean_search' ORDER BY sort_order", [$uid]);
        $messages = Db::all("SELECT * FROM content_snippets WHERE user_id=? AND kind='message' ORDER BY sort_order", [$uid]);
        $comments = Db::all("SELECT * FROM content_snippets WHERE user_id=? AND kind='comment' ORDER BY sort_order", [$uid]);

        $stats = [
            'to_follow'    => 0,
            'invite_sent'  => 0,
            'connected'    => 0,
            'message_sent' => 0,
            'replied'      => 0,
            'opportunity'  => 0,
        ];
        foreach ($contacts as $c) { if (isset($stats[$c['status']])) $stats[$c['status']]++; }

        // weekly recurring goals filtered for networking
        $weekStart = (new DateTimeImmutable('monday this week'))->format('Y-m-d');
        $netGoals = Db::all("SELECT g.*, p.done_count
                              FROM recurring_goals g
                              LEFT JOIN recurring_progress p ON p.goal_id=g.id AND p.week_start=?
                              WHERE g.user_id=? AND g.category_slug='networking'", [$weekStart, $uid]);
        foreach ($netGoals as &$g) {
            $g['done'] = (int)($g['done_count'] ?? 0);
            $g['pct']  = (int) min(100, floor($g['done'] / max(1,$g['target_per_week']) * 100));
        }
        unset($g);

        $pageTitle = 'Networking';
        $contentView = __DIR__ . '/../views/networking.php';
        require __DIR__ . '/../views/layout.php';
    }
}
