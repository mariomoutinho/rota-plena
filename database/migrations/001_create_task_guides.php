<?php
/**
 * Migration 001 — create task_guides table.
 *
 * Strictly additive. Does NOT touch tasks, status, completed_at, dates, streak,
 * achievements, activity_log, or any other operational data.
 */
return function (PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS task_guides (
            id                   INTEGER PRIMARY KEY AUTOINCREMENT,
            task_id              INTEGER NOT NULL UNIQUE
                                   REFERENCES tasks(id) ON DELETE CASCADE,
            purpose              TEXT,                 -- 'o que esta tarefa significa'
            why_it_matters       TEXT,                 -- 'por que importa para a transição'
            step_by_step         TEXT,                 -- JSON array de passos numerados
            completion_criteria  TEXT,                 -- JSON array de critérios em checklist
            common_mistakes      TEXT,                 -- JSON array de armadilhas
            support_content      TEXT,                 -- bloco markdown-like de apoio
            copyable_text        TEXT,                 -- bloco final pronto para copiar (opcional)
            created_at           TEXT NOT NULL DEFAULT (datetime('now')),
            updated_at           TEXT NOT NULL DEFAULT (datetime('now'))
        )
    ");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_task_guides_task_id ON task_guides(task_id)");
};
