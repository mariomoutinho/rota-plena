<?php
class TasksController {

    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $filters = [
            'cat'      => $_GET['cat'] ?? '',
            'phase'    => $_GET['phase'] ?? '',
            'status'   => $_GET['status'] ?? '',
            'priority' => $_GET['priority'] ?? '',
            'q'        => trim($_GET['q'] ?? ''),
        ];

        $sql = "SELECT t.*, c.name AS cat_name, c.color AS cat_color, o.title AS objective_title, p.title AS phase_title
                FROM tasks t
                LEFT JOIN task_categories c ON c.id = t.category_id
                LEFT JOIN objectives o      ON o.id = t.objective_id
                LEFT JOIN roadmap_phases p  ON p.id = t.phase_id
                WHERE t.user_id = ?";
        $params = [$uid];
        if ($filters['cat'])      { $sql .= ' AND c.slug = ?';           $params[] = $filters['cat']; }
        if ($filters['phase'])    { $sql .= ' AND p.slug = ?';           $params[] = $filters['phase']; }
        if ($filters['status'])   { $sql .= ' AND t.status = ?';         $params[] = $filters['status']; }
        if ($filters['priority']) { $sql .= ' AND t.priority = ?';       $params[] = $filters['priority']; }
        if ($filters['q'])        { $sql .= ' AND (t.title LIKE ? OR t.description LIKE ?)'; $params[] = '%'.$filters['q'].'%'; $params[] = '%'.$filters['q'].'%'; }
        $sql .= " ORDER BY t.status='done', (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END), t.due_date IS NULL, t.due_date, t.id";

        $tasks = Db::all($sql, $params);

        $categories = Db::all('SELECT * FROM task_categories ORDER BY sort_order');
        $phases     = Db::all('SELECT * FROM roadmap_phases WHERE user_id=? ORDER BY sort_order', [$uid]);
        $objectives = Db::all('SELECT id, title FROM objectives WHERE user_id=? ORDER BY sort_order', [$uid]);

        $pageTitle = 'Tarefas';
        $contentView = __DIR__ . '/../views/tasks.php';
        require __DIR__ . '/../views/layout.php';
    }

    public function show(): void {
        $uid = Auth::id();
        $user = Auth::user();
        $id = (int) ($_GET['id'] ?? 0);
        $task = Db::one(
            "SELECT t.*, c.name AS cat_name, o.title AS objective_title, p.title AS phase_title
             FROM tasks t
             LEFT JOIN task_categories c ON c.id=t.category_id
             LEFT JOIN objectives o      ON o.id=t.objective_id
             LEFT JOIN roadmap_phases p  ON p.id=t.phase_id
             WHERE t.id=? AND t.user_id=?",
            [$id, $uid]
        );
        if (!$task) { http_response_code(404); echo "Tarefa não encontrada."; return; }
        $subtasks   = Db::all('SELECT * FROM subtasks WHERE task_id=? ORDER BY sort_order, id', [$id]);
        $categories = Db::all('SELECT * FROM task_categories ORDER BY sort_order');
        $phases     = Db::all('SELECT * FROM roadmap_phases WHERE user_id=? ORDER BY sort_order', [$uid]);
        $objectives = Db::all('SELECT id, title FROM objectives WHERE user_id=? ORDER BY sort_order', [$uid]);
        $pageTitle = 'Detalhe da tarefa';
        $contentView = __DIR__ . '/../views/task_detail.php';
        require __DIR__ . '/../views/layout.php';
    }
}
