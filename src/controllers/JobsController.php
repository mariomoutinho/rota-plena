<?php
class JobsController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();
        $jobs = Db::all('SELECT * FROM job_applications WHERE user_id=? ORDER BY created_at DESC', [$uid]);

        $stats = [
            'mapped'=>0,'tailoring_resume'=>0,'applied'=>0,'recruiter_contacted'=>0,
            'screening'=>0,'interview'=>0,'rejected'=>0,'advanced'=>0,
        ];
        foreach ($jobs as $j) { if(isset($stats[$j['status']])) $stats[$j['status']]++; }

        $pageTitle = 'Vagas';
        $contentView = __DIR__ . '/../views/jobs.php';
        require __DIR__ . '/../views/layout.php';
    }
}
