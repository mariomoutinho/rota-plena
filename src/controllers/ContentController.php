<?php
class ContentController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $posts = Db::all('SELECT * FROM content_posts WHERE user_id=? ORDER BY status="published" DESC, suggested_week ASC, id', [$uid]);
        $byStatus = ['idea'=>[], 'draft'=>[], 'scheduled'=>[], 'published'=>[]];
        foreach ($posts as $p) { $byStatus[$p['status']][] = $p; }

        $hooks    = Db::all("SELECT * FROM content_snippets WHERE user_id=? AND kind='hook' ORDER BY sort_order", [$uid]);
        $comments = Db::all("SELECT * FROM content_snippets WHERE user_id=? AND kind='comment' ORDER BY sort_order", [$uid]);

        $stats = [
            'total'     => count($posts),
            'published' => count($byStatus['published']),
            'pillars'   => Db::all("SELECT pillar, COUNT(*) c FROM content_posts WHERE user_id=? GROUP BY pillar", [$uid]),
        ];

        $pageTitle = 'Conteúdo';
        $contentView = __DIR__ . '/../views/content.php';
        require __DIR__ . '/../views/layout.php';
    }
}
