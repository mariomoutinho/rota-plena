<?php
/**
 * Lightweight JSON endpoints. Auth-protected by index.php.
 */
class ApiController {
    public static function handle(string $route): void {
        Auth::require();
        $uid = Auth::id();
        switch ($route) {
            case 'agenda':
                $start = $_GET['start'] ?? today();
                $end   = $_GET['end']   ?? (new DateTimeImmutable('+30 days'))->format('Y-m-d');
                $rows = Db::all(
                    'SELECT id, title, due_date, priority, status, category_id, is_daily_goal
                       FROM tasks
                       WHERE user_id=? AND due_date BETWEEN ? AND ?
                       ORDER BY due_date, priority DESC',
                    [$uid, $start, $end]
                );
                json_out(['ok' => true, 'tasks' => $rows]);

            case 'progress':
                $total = (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=?', [$uid, today()]);
                $done  = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=? AND status='done'", [$uid, today()]);
                json_out(['ok' => true, 'day_done' => $done, 'day_total' => $total,
                          'day_pct' => $total>0 ? floor($done*100/$total) : 0]);

            default:
                json_out(['ok' => false, 'message' => 'unknown api route'], 404);
        }
    }
}
