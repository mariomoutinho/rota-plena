<?php
class RoadmapController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $phases = Db::all('SELECT * FROM roadmap_phases WHERE user_id=? ORDER BY sort_order', [$uid]);

        foreach ($phases as &$p) {
            $p['total'] = (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=? AND phase_id=?', [$uid, $p['id']]);
            $p['done']  = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND phase_id=? AND status='done'", [$uid, $p['id']]);
            $p['late']  = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND phase_id=? AND status<>'done' AND due_date < ?", [$uid, $p['id'], today()]);
            $p['pct']   = $p['total'] > 0 ? (int) floor($p['done']*100/$p['total']) : 0;
            $p['tasks'] = Db::all(
                "SELECT t.*, c.name AS cat_name FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
                 WHERE t.user_id=? AND t.phase_id=?
                 ORDER BY t.status='done', (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 ELSE 9 END), t.due_date",
                [$uid, $p['id']]
            );
        }
        unset($p);

        $pageTitle = 'Plano 30/60/90';
        $contentView = __DIR__ . '/../views/roadmap.php';
        require __DIR__ . '/../views/layout.php';
    }
}
