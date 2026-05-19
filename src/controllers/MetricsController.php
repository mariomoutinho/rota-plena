<?php
class MetricsController {
    public function index(): void {
        $uid = Auth::id();
        $user = Auth::user();

        $snapshots = Db::all('SELECT * FROM metrics_snapshots WHERE user_id=? ORDER BY snapshot_date DESC LIMIT 30', [$uid]);
        $latest = $snapshots[0] ?? null;
        $prev   = $snapshots[1] ?? null;

        function delta(?int $a, ?int $b): array {
            if ($a === null || $b === null) return ['diff'=>0,'pct'=>0,'sign'=>'='];
            $diff = $a - $b;
            $pct  = $b > 0 ? round(($diff/$b)*100) : ($a > 0 ? 100 : 0);
            return ['diff'=>$diff, 'pct'=>$pct, 'sign'=>$diff>0?'+':($diff<0?'-':'=')];
        }

        $deltas = [];
        if ($latest && $prev) {
            foreach (['impressions_7d','profile_views_90d','search_appearances','followers','posts_count','comments_count','connections_sent','connections_accepted','messages_sent','interviews','applications'] as $f) {
                $deltas[$f] = delta($latest[$f] !== null ? (int)$latest[$f] : null, $prev[$f] !== null ? (int)$prev[$f] : null);
            }
        }

        // Build simple history for a sparkline-like list
        $history = array_reverse($snapshots);

        $pageTitle = 'Métricas';
        $contentView = __DIR__ . '/../views/metrics.php';
        require __DIR__ . '/../views/layout.php';
    }
}
