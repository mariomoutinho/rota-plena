<?php
class InterviewsController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();
        $items = Db::all('SELECT * FROM interview_objections WHERE user_id=? ORDER BY sort_order', [$uid]);
        $pageTitle = 'Entrevistas';
        $contentView = __DIR__ . '/../views/interviews.php';
        require __DIR__ . '/../views/layout.php';
    }
}
