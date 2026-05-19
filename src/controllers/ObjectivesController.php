<?php
class ObjectivesController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $objectives = Db::all('SELECT * FROM objectives WHERE user_id=? ORDER BY sort_order, id', [$uid]);

        // For each objective, compute progress + related tasks (latest 5)
        foreach ($objectives as &$o) {
            $total = (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=? AND objective_id=?', [$uid, $o['id']]);
            $done  = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND objective_id=? AND status='done'", [$uid, $o['id']]);
            $o['total'] = $total; $o['done'] = $done;
            $o['pct'] = $total > 0 ? (int) floor($done*100/$total) : 0;
            $o['tasks'] = Db::all(
                "SELECT t.*, c.name AS cat_name FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
                 WHERE t.user_id=? AND t.objective_id=? ORDER BY t.status='done', t.due_date ASC LIMIT 5",
                [$uid, $o['id']]
            );
        }
        unset($o);

        $pageTitle = 'Objetivos';
        $contentView = __DIR__ . '/../views/objectives.php';
        require __DIR__ . '/../views/layout.php';
    }
}
