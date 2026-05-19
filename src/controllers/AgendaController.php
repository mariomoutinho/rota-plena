<?php
class AgendaController {

    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $monthParam = $_GET['m'] ?? (new DateTimeImmutable('first day of this month'))->format('Y-m');
        $cursor = DateTimeImmutable::createFromFormat('Y-m-d', $monthParam . '-01') ?: new DateTimeImmutable('first day of this month');

        $startOfMonth = $cursor->modify('first day of this month');
        $endOfMonth   = $cursor->modify('last day of this month');
        $startGrid = $startOfMonth->modify('-' . ((int)$startOfMonth->format('w')) . ' days');
        $endGrid   = $endOfMonth->modify('+' . (6 - (int)$endOfMonth->format('w')) . ' days');

        $tasks = Db::all(
            "SELECT t.id, t.title, t.due_date, t.priority, t.status, c.name AS cat_name, c.color AS cat_color
             FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
             WHERE t.user_id=? AND t.due_date BETWEEN ? AND ?
             ORDER BY t.due_date, (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 WHEN 'waiting' THEN 5 ELSE 9 END)",
            [$uid, $startGrid->format('Y-m-d'), $endGrid->format('Y-m-d')]
        );
        $byDay = [];
        foreach ($tasks as $t) {
            $byDay[$t['due_date']][] = $t;
        }

        $prev = $startOfMonth->modify('-1 month')->format('Y-m');
        $next = $startOfMonth->modify('+1 month')->format('Y-m');

        $weekTasks = Db::all(
            "SELECT t.*, c.name AS cat_name, c.color AS cat_color
             FROM tasks t LEFT JOIN task_categories c ON c.id=t.category_id
             WHERE t.user_id=? AND t.due_date BETWEEN ? AND ?
             ORDER BY t.due_date, (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 ELSE 9 END)",
            [$uid,
             (new DateTimeImmutable('monday this week'))->format('Y-m-d'),
             (new DateTimeImmutable('sunday this week'))->format('Y-m-d')]
        );

        $pageTitle = 'Agenda';
        $contentView = __DIR__ . '/../views/agenda.php';
        require __DIR__ . '/../views/layout.php';
    }
}
