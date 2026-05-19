<?php
/**
 * Migration 002 — seed task_guides for every existing task title.
 *
 * Idempotent and SAFE:
 *   - Only writes to task_guides.
 *   - NEVER modifies tasks, status, completed_at, due_date, advanced_from,
 *     daily_goals, achievements, activity_log, or any operational data.
 *   - Uses INSERT … ON CONFLICT(task_id) DO UPDATE so re-running just refreshes
 *     guide content (purpose/steps/etc) without touching the parent task.
 *
 * Mapping strategy:
 *   - Guides are indexed by the EXACT task title.
 *   - We resolve each title to a task_id via SELECT (no mutation).
 *   - Tasks not found are skipped (warning printed).
 *
 * To add a new guide: append an entry to $guides below with the task title
 * as key and the same structured payload.
 */

return function (PDO $pdo): void {
    $guides = require __DIR__ . '/_guides_data.php';

    $insert = $pdo->prepare(
        "INSERT INTO task_guides
           (task_id, purpose, why_it_matters, step_by_step, completion_criteria,
            common_mistakes, support_content, copyable_text, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))
         ON CONFLICT(task_id) DO UPDATE SET
           purpose             = excluded.purpose,
           why_it_matters      = excluded.why_it_matters,
           step_by_step        = excluded.step_by_step,
           completion_criteria = excluded.completion_criteria,
           common_mistakes     = excluded.common_mistakes,
           support_content     = excluded.support_content,
           copyable_text       = excluded.copyable_text,
           updated_at          = datetime('now')"
    );
    $findTask = $pdo->prepare('SELECT id FROM tasks WHERE title = ? LIMIT 1');

    $inserted = 0; $skipped = 0;
    foreach ($guides as $title => $g) {
        $findTask->execute([$title]);
        $taskId = $findTask->fetchColumn();
        if (!$taskId) {
            echo "\n    [WARN] tarefa não encontrada para guia: \"$title\"";
            $skipped++;
            continue;
        }
        $insert->execute([
            (int) $taskId,
            $g['purpose'] ?? null,
            $g['why_it_matters'] ?? null,
            isset($g['step_by_step'])        ? json_encode($g['step_by_step'],        JSON_UNESCAPED_UNICODE) : null,
            isset($g['completion_criteria']) ? json_encode($g['completion_criteria'], JSON_UNESCAPED_UNICODE) : null,
            isset($g['common_mistakes'])     ? json_encode($g['common_mistakes'],     JSON_UNESCAPED_UNICODE) : null,
            $g['support_content'] ?? null,
            $g['copyable_text']   ?? null,
        ]);
        $inserted++;
    }
    echo "\n    -> guias gravados/atualizados: $inserted | tarefas não encontradas: $skipped";
};
