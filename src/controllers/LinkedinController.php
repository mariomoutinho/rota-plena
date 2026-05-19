<?php
class LinkedinController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $blocksByType = [];
        foreach (Db::all('SELECT * FROM linkedin_blocks WHERE user_id=? ORDER BY block_type, sort_order, id', [$uid]) as $b) {
            $blocksByType[$b['block_type']][] = $b;
        }

        $linkedinTasks = Db::all(
            "SELECT t.*, c.name AS cat_name FROM tasks t
             LEFT JOIN task_categories c ON c.id=t.category_id
             WHERE t.user_id=? AND c.slug IN ('linkedin','experience','highlights','seo','services','education')
             ORDER BY t.status='done', (CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 ELSE 9 END), t.due_date",
            [$uid]
        );

        $searches = Db::all("SELECT * FROM content_snippets WHERE user_id=? AND kind='boolean_search' ORDER BY sort_order", [$uid]);

        $appliedCount = (int) Db::val('SELECT COUNT(*) FROM linkedin_blocks WHERE user_id=? AND applied=1', [$uid]);
        $totalBlocks  = (int) Db::val('SELECT COUNT(*) FROM linkedin_blocks WHERE user_id=?', [$uid]);

        $pageTitle = 'LinkedIn';
        $contentView = __DIR__ . '/../views/linkedin.php';
        require __DIR__ . '/../views/layout.php';
    }
}
