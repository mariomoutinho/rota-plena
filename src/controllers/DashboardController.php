<?php
class DashboardController {

    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        // ---- Today
        $todayTasks = Db::all(
            "SELECT t.*, c.slug AS cat_slug, c.name AS cat_name, c.color AS cat_color, o.title AS objective_title
             FROM tasks t
             LEFT JOIN task_categories c ON c.id = t.category_id
             LEFT JOIN objectives o      ON o.id = t.objective_id
             WHERE t.user_id = ? AND t.due_date = ?
             ORDER BY t.status='done', (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END), t.sort_order, t.id",
            [$uid, today()]
        );
        $todayTotal = count($todayTasks);
        $todayDone  = 0;
        foreach ($todayTasks as $t) if ($t['status'] === 'done') $todayDone++;
        $dayPct = $todayTotal > 0 ? (int) floor($todayDone*100/$todayTotal) : 0;

        // ---- Week progress
        $weekStart = (new DateTimeImmutable('monday this week'))->format('Y-m-d');
        $weekEnd   = (new DateTimeImmutable('sunday this week'))->format('Y-m-d');
        $weekTotal = (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date BETWEEN ? AND ?', [$uid, $weekStart, $weekEnd]);
        $weekDone  = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date BETWEEN ? AND ? AND status='done'", [$uid, $weekStart, $weekEnd]);
        $weekPct = $weekTotal > 0 ? (int) floor($weekDone*100/$weekTotal) : 0;

        // ---- Current phase
        $phase = Db::one('SELECT * FROM roadmap_phases WHERE user_id=? AND ? BETWEEN start_date AND end_date LIMIT 1', [$uid, today()]);
        if (!$phase) $phase = Db::one('SELECT * FROM roadmap_phases WHERE user_id=? ORDER BY sort_order ASC LIMIT 1', [$uid]);

        $phaseTotal = $phase ? (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=? AND phase_id=?', [$uid, $phase['id']]) : 0;
        $phaseDone  = $phase ? (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND phase_id=? AND status='done'", [$uid, $phase['id']]) : 0;
        $phasePct = $phaseTotal > 0 ? (int) floor($phaseDone*100/$phaseTotal) : 0;

        // ---- Late + priority queue
        $lateTasks = Db::all(
            "SELECT t.*, c.name AS cat_name, c.color AS cat_color
               FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
               WHERE t.user_id=? AND t.status <> 'done' AND t.due_date < ?
               ORDER BY t.due_date ASC LIMIT 6",
            [$uid, today()]
        );
        $priorityTasks = Db::all(
            "SELECT t.*, c.name AS cat_name, c.color AS cat_color
               FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
               WHERE t.user_id=? AND t.status <> 'done' AND t.priority IN ('urgent','high')
                 AND (t.due_date IS NULL OR t.due_date >= ?)
               ORDER BY (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 ELSE 9 END), t.due_date ASC LIMIT 5",
            [$uid, today()]
        );

        // ---- Weekly recurring goals & progress
        $recurring = Db::all('SELECT * FROM recurring_goals WHERE user_id=? AND is_active=1 ORDER BY id', [$uid]);
        foreach ($recurring as &$r) {
            $row = Db::one('SELECT done_count FROM recurring_progress WHERE goal_id=? AND week_start=?', [$r['id'], $weekStart]);
            $r['done'] = (int)($row['done_count'] ?? 0);
            $r['pct']  = (int) min(100, floor(($r['done'] / max(1, $r['target_per_week'])) * 100));
        }
        unset($r);

        // ---- Counters for KPIs
        $totalTasks  = (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=?', [$uid]);
        $doneTasks   = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='done'", [$uid]);
        $lateCount   = count($lateTasks);
        $publishedPosts = (int) Db::val("SELECT COUNT(*) FROM content_posts WHERE user_id=? AND status='published'", [$uid]);
        $contactsCount  = (int) Db::val('SELECT COUNT(*) FROM networking_contacts WHERE user_id=?', [$uid]);
        $applicationsCount = (int) Db::val('SELECT COUNT(*) FROM job_applications WHERE user_id=?', [$uid]);

        // ---- Recent wins (activity log filtered)
        $recentWins = Db::all(
            "SELECT * FROM activity_log
               WHERE user_id=? AND kind IN ('task_done','day_complete','task_advanced')
               ORDER BY created_at DESC LIMIT 6",
            [$uid]
        );

        // ---- Next milestones (objective deadlines closest to today)
        $milestones = Db::all(
            "SELECT * FROM objectives WHERE user_id=? AND status <> 'done' AND due_date IS NOT NULL
               ORDER BY due_date ASC LIMIT 4",
            [$uid]
        );

        // ---- Unlocked achievements
        $achievements = Db::all('SELECT * FROM achievements WHERE user_id=? ORDER BY unlocked_at IS NULL, id', [$uid]);

        $pageTitle = 'Painel';
        $contentView = __DIR__ . '/../views/dashboard.php';
        $vars = compact(
            'user','todayTasks','todayTotal','todayDone','dayPct',
            'weekTotal','weekDone','weekPct',
            'phase','phaseTotal','phaseDone','phasePct',
            'lateTasks','priorityTasks',
            'recurring',
            'totalTasks','doneTasks','lateCount','publishedPosts','contactsCount','applicationsCount',
            'recentWins','milestones','achievements'
        );
        extract($vars);
        require __DIR__ . '/../views/layout.php';
    }

    public function today(): void {
        $uid = Auth::id();
        $user = Auth::user();
        $todayTasks = Db::all(
            "SELECT t.*, c.name AS cat_name, c.color AS cat_color, o.title AS objective_title
             FROM tasks t
             LEFT JOIN task_categories c ON c.id=t.category_id
             LEFT JOIN objectives o ON o.id=t.objective_id
             WHERE t.user_id=? AND t.due_date=?
             ORDER BY t.status='done', (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END), t.sort_order",
            [$uid, today()]
        );
        $tomorrowTasks = Db::all(
            "SELECT t.*, c.name AS cat_name, c.color AS cat_color
             FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
             WHERE t.user_id=? AND t.due_date=?
             ORDER BY (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END)",
            [$uid, date_add_days(today(), 1)]
        );
        $lateTasks = Db::all(
            "SELECT t.*, c.name AS cat_name FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
             WHERE t.user_id=? AND t.status<>'done' AND t.due_date < ?
             ORDER BY t.due_date ASC",
            [$uid, today()]
        );
        $pageTitle = 'Hoje';
        $contentView = __DIR__ . '/../views/today.php';
        require __DIR__ . '/../views/layout.php';
    }
}
