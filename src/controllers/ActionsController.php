<?php
/**
 * Single POST endpoint for AJAX & form actions.
 * All requests must include _csrf.
 */
class ActionsController {

    public static function handle(): void {
        if (!Auth::check()) json_out(['ok' => false, 'message' => 'unauthenticated'], 401);
        if (!csrf_check())  json_out(['ok' => false, 'message' => 'csrf'], 419);

        $a = $_POST['action'] ?? '';
        $uid = Auth::id();

        switch ($a) {

            case 'toggle_task': self::toggleTask($uid); break;
            case 'advance_task': self::advanceTask($uid); break;
            case 'reschedule_task': self::rescheduleTask($uid); break;
            case 'set_priority': self::setPriority($uid); break;
            case 'add_task': self::addTask($uid); break;
            case 'update_task': self::updateTask($uid); break;
            case 'delete_task': self::deleteTask($uid); break;
            case 'toggle_subtask': self::toggleSubtask($uid); break;
            case 'pin_daily_goal': self::pinDailyGoal($uid); break;

            case 'apply_linkedin_block': self::toggleLinkedinApplied($uid); break;
            case 'apply_resume_block':   self::toggleResumeApplied($uid); break;

            case 'add_post': self::addPost($uid); break;
            case 'update_post': self::updatePost($uid); break;
            case 'mark_post_published': self::markPostPublished($uid); break;

            case 'add_contact': self::addContact($uid); break;
            case 'update_contact': self::updateContact($uid); break;
            case 'delete_contact': self::deleteContact($uid); break;

            case 'add_job': self::addJob($uid); break;
            case 'update_job': self::updateJob($uid); break;
            case 'delete_job': self::deleteJob($uid); break;

            case 'save_objection': self::saveObjection($uid); break;

            case 'add_metric_snapshot': self::addMetric($uid); break;

            case 'save_settings': self::saveSettings($uid); break;
            case 'change_password': self::changePassword($uid); break;

            case 'send_test_whatsapp': self::sendTestWhatsapp($uid); break;

            default:
                json_out(['ok' => false, 'message' => 'unknown action: '.$a], 400);
        }
    }

    /* ============================ TASKS ============================ */

    private static function toggleTask(int $uid): void {
        $taskId = (int)($_POST['task_id'] ?? 0);
        $status = $_POST['status'] ?? 'done';
        if (!in_array($status, ['done', 'pending', 'in_progress'], true)) {
            json_out(['ok' => false, 'message' => 'invalid status'], 400);
        }
        $task = Db::one('SELECT * FROM tasks WHERE id=? AND user_id=?', [$taskId, $uid]);
        if (!$task) json_out(['ok' => false, 'message' => 'not found'], 404);

        if ($status === 'done') {
            Db::run("UPDATE tasks SET status='done', completed_at=CURRENT_TIMESTAMP WHERE id=?", [$taskId]);
            activity_log('task_done', 'Tarefa concluída: ' . $task['title'], $taskId, 'tasks');
        } else {
            Db::run("UPDATE tasks SET status=?, completed_at=NULL WHERE id=?", [$status, $taskId]);
            activity_log('task_undone', 'Tarefa reaberta: ' . $task['title'], $taskId, 'tasks');
        }

        $celebrate = null;
        if ($status === 'done') {
            $celebrate = self::maybeCelebrate($uid);
            self::checkAchievements($uid, $task);
        }

        $progress = self::computeDayProgress($uid);
        json_out(['ok' => true, 'celebrate' => $celebrate, 'progress' => $progress]);
    }

    private static function maybeCelebrate(int $uid): ?array {
        // Today: count tasks that *count* (due today OR is_daily_goal due today)
        $total = (int) Db::val(
            'SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=?',
            [$uid, today()]
        );
        if ($total === 0) return null;
        $done = (int) Db::val(
            "SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=? AND status='done'",
            [$uid, today()]
        );
        if ($done < $total) return null;

        // already celebrated today?
        $dg = Db::one('SELECT * FROM daily_goals WHERE user_id=? AND goal_date=?', [$uid, today()]);
        if ($dg && !empty($dg['completed_at'])) return null;

        if ($dg) {
            Db::run('UPDATE daily_goals SET completed_at=CURRENT_TIMESTAMP WHERE id=?', [$dg['id']]);
        } else {
            Db::run('INSERT INTO daily_goals (user_id, goal_date, target_count, completed_at) VALUES (?,?,?,CURRENT_TIMESTAMP)',
                [$uid, today(), $total]);
        }

        // streak
        $user = Auth::user();
        $last = $user['last_streak_date'] ?? null;
        $streak = (int)($user['streak_days'] ?? 0);
        $yesterday = (new DateTimeImmutable('yesterday'))->format('Y-m-d');
        $streak = ($last === $yesterday) ? $streak + 1 : 1;
        Db::run('UPDATE users SET streak_days=?, last_streak_date=? WHERE id=?', [$streak, today(), $uid]);

        // unlock achievements
        $achs = ['first_day'];
        if ($streak >= 7) $achs[] = 'streak_7';
        foreach ($achs as $slug) {
            Db::run("UPDATE achievements SET unlocked_at=COALESCE(unlocked_at, CURRENT_TIMESTAMP) WHERE user_id=? AND slug=?", [$uid, $slug]);
        }
        activity_log('day_complete', "Meta do dia concluída ($done/$total)", null, null);

        return ['message' => motivational(), 'streak' => $streak];
    }

    private static function checkAchievements(int $uid, array $task): void {
        $totalDone = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='done'", [$uid]);
        if ($totalDone >= 10) {
            Db::run("UPDATE achievements SET unlocked_at=COALESCE(unlocked_at,CURRENT_TIMESTAMP) WHERE user_id=? AND slug='tasks_10'", [$uid]);
        }
    }

    private static function computeDayProgress(int $uid): array {
        $total = (int) Db::val('SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=?', [$uid, today()]);
        $done  = (int) Db::val("SELECT COUNT(*) FROM tasks WHERE user_id=? AND due_date=? AND status='done'", [$uid, today()]);
        return [
            'day_total' => $total,
            'day_done'  => $done,
            'day_pct'   => $total > 0 ? (int) floor($done * 100 / $total) : 0,
        ];
    }

    private static function advanceTask(int $uid): void {
        $id = (int)($_POST['task_id'] ?? 0);
        $task = Db::one('SELECT * FROM tasks WHERE id=? AND user_id=?', [$id, $uid]);
        if (!$task) json_out(['ok' => false, 'message' => 'not found'], 404);

        $orig = $task['due_date'] ?? $task['suggested_date'];
        Db::run("UPDATE tasks SET due_date=?, advanced_from=? WHERE id=?", [today(), $orig, $id]);
        activity_log('task_advanced', 'Tarefa adiantada: ' . $task['title'], $id, 'tasks');
        json_out(['ok' => true]);
    }

    private static function rescheduleTask(int $uid): void {
        $id = (int)($_POST['task_id'] ?? 0);
        $due = $_POST['due_date'] ?? '';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $due)) json_out(['ok' => false, 'message' => 'invalid date'], 400);
        $task = Db::one('SELECT * FROM tasks WHERE id=? AND user_id=?', [$id, $uid]);
        if (!$task) json_out(['ok' => false, 'message' => 'not found'], 404);
        Db::run("UPDATE tasks SET due_date=? WHERE id=?", [$due, $id]);
        activity_log('task_rescheduled', 'Tarefa reagendada para ' . $due . ': ' . $task['title'], $id, 'tasks');
        json_out(['ok' => true]);
    }

    private static function setPriority(int $uid): void {
        $id = (int)($_POST['task_id'] ?? 0);
        $p = $_POST['priority'] ?? '';
        $allowed = ['low','medium','high','urgent','waiting'];
        if (!in_array($p, $allowed, true)) json_out(['ok' => false], 400);
        Db::run("UPDATE tasks SET priority=? WHERE id=? AND user_id=?", [$p, $id, $uid]);
        json_out(['ok' => true]);
    }

    private static function addTask(int $uid): void {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') json_out(['ok' => false, 'message' => 'title required'], 400);
        $id = Db::insert(
            "INSERT INTO tasks (user_id, objective_id, phase_id, category_id, title, description, priority, due_date, suggested_date, is_daily_goal)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $uid,
                ($_POST['objective_id'] ?: null),
                ($_POST['phase_id'] ?: null),
                ($_POST['category_id'] ?: null),
                $title,
                ($_POST['description'] ?: null),
                ($_POST['priority'] ?: 'medium'),
                ($_POST['due_date'] ?: null),
                ($_POST['suggested_date'] ?: null),
                !empty($_POST['is_daily_goal']) ? 1 : 0,
            ]
        );
        activity_log('task_created', 'Tarefa criada: ' . $title, $id, 'tasks');
        flash('success', 'Tarefa criada.');
        if (!empty($_POST['redirect'])) redirect($_POST['redirect']);
        json_out(['ok' => true, 'id' => $id]);
    }

    private static function updateTask(int $uid): void {
        $id = (int)($_POST['task_id'] ?? 0);
        $fields = [];
        $params = [];
        foreach (['title','description','notes','priority','due_date','suggested_date','category_id','objective_id','phase_id','status'] as $f) {
            if (array_key_exists($f, $_POST)) {
                $fields[] = "$f = ?";
                $params[] = $_POST[$f] !== '' ? $_POST[$f] : null;
            }
        }
        if (!$fields) json_out(['ok' => false], 400);
        $params[] = $id; $params[] = $uid;
        Db::run("UPDATE tasks SET " . implode(',', $fields) . " WHERE id=? AND user_id=?", $params);
        flash('success', 'Tarefa atualizada.');
        if (!empty($_POST['redirect'])) redirect($_POST['redirect']);
        json_out(['ok' => true]);
    }

    private static function deleteTask(int $uid): void {
        $id = (int)($_POST['task_id'] ?? 0);
        Db::run("DELETE FROM tasks WHERE id=? AND user_id=?", [$id, $uid]);
        flash('success', 'Tarefa removida.');
        if (!empty($_POST['redirect'])) redirect($_POST['redirect']);
        json_out(['ok' => true]);
    }

    private static function toggleSubtask(int $uid): void {
        $id = (int)($_POST['subtask_id'] ?? 0);
        $row = Db::one("SELECT s.*, t.user_id FROM subtasks s JOIN tasks t ON s.task_id = t.id WHERE s.id=?", [$id]);
        if (!$row || (int)$row['user_id'] !== $uid) json_out(['ok' => false], 404);
        Db::run("UPDATE subtasks SET is_done = 1 - is_done WHERE id=?", [$id]);
        json_out(['ok' => true]);
    }

    private static function pinDailyGoal(int $uid): void {
        $id = (int)($_POST['task_id'] ?? 0);
        Db::run("UPDATE tasks SET is_daily_goal = 1 - is_daily_goal WHERE id=? AND user_id=?", [$id, $uid]);
        json_out(['ok' => true]);
    }

    /* ============================ LINKEDIN / RESUME ============================ */

    private static function toggleLinkedinApplied(int $uid): void {
        $id = (int)($_POST['block_id'] ?? 0);
        Db::run("UPDATE linkedin_blocks SET applied = 1 - applied WHERE id=? AND user_id=?", [$id, $uid]);
        json_out(['ok' => true]);
    }
    private static function toggleResumeApplied(int $uid): void {
        $id = (int)($_POST['block_id'] ?? 0);
        Db::run("UPDATE resume_blocks SET applied = 1 - applied WHERE id=? AND user_id=?", [$id, $uid]);
        json_out(['ok' => true]);
    }

    /* ============================ CONTENT ============================ */

    private static function addPost(int $uid): void {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') { flash('error', 'Título obrigatório.'); redirect('/index.php?r=content'); }
        Db::run("INSERT INTO content_posts (user_id, title, pillar, format, hook, body, suggested_week, status, scheduled_for)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $uid, $title,
            $_POST['pillar'] ?: null,
            $_POST['format'] ?: null,
            $_POST['hook'] ?: null,
            $_POST['body'] ?: null,
            $_POST['suggested_week'] ?: null,
            $_POST['status'] ?: 'idea',
            $_POST['scheduled_for'] ?: null,
        ]);
        flash('success', 'Post adicionado.');
        redirect('/index.php?r=content');
    }
    private static function updatePost(int $uid): void {
        $id = (int)($_POST['post_id'] ?? 0);
        Db::run("UPDATE content_posts SET title=?, pillar=?, format=?, hook=?, body=?, suggested_week=?, scheduled_for=?, status=?, post_url=?, impressions=?, likes=?, comments_count=?, result_note=?, published_at=?
                 WHERE id=? AND user_id=?", [
            $_POST['title'] ?? '',
            $_POST['pillar'] ?: null,
            $_POST['format'] ?: null,
            $_POST['hook'] ?: null,
            $_POST['body'] ?: null,
            $_POST['suggested_week'] ?: null,
            $_POST['scheduled_for'] ?: null,
            $_POST['status'] ?: 'idea',
            $_POST['post_url'] ?: null,
            $_POST['impressions'] !== '' ? (int)$_POST['impressions'] : null,
            $_POST['likes']       !== '' ? (int)$_POST['likes']       : null,
            $_POST['comments_count'] !== '' ? (int)$_POST['comments_count'] : null,
            $_POST['result_note'] ?: null,
            $_POST['published_at'] ?: null,
            $id, $uid,
        ]);
        flash('success', 'Post atualizado.');
        redirect('/index.php?r=content');
    }
    private static function markPostPublished(int $uid): void {
        $id = (int)($_POST['post_id'] ?? 0);
        Db::run("UPDATE content_posts SET status='published', published_at=COALESCE(published_at, CURRENT_DATE) WHERE id=? AND user_id=?", [$id, $uid]);
        Db::run("UPDATE achievements SET unlocked_at=COALESCE(unlocked_at,CURRENT_TIMESTAMP) WHERE user_id=? AND slug='first_post'", [$uid]);
        json_out(['ok' => true]);
    }

    /* ============================ NETWORKING ============================ */

    private static function addContact(int $uid): void {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { flash('error', 'Nome obrigatório.'); redirect('/index.php?r=networking'); }
        Db::run("INSERT INTO networking_contacts (user_id, name, role_title, company, category, linkedin_url, status, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)", [
            $uid, $name, $_POST['role_title'] ?: null, $_POST['company'] ?: null,
            $_POST['category'] ?: 'recruiter', $_POST['linkedin_url'] ?: null,
            $_POST['status'] ?: 'to_follow', $_POST['notes'] ?: null,
        ]);
        flash('success', 'Contato adicionado.');
        redirect('/index.php?r=networking');
    }
    private static function updateContact(int $uid): void {
        $id = (int)($_POST['id'] ?? 0);
        Db::run("UPDATE networking_contacts SET name=?, role_title=?, company=?, category=?, linkedin_url=?, status=?, next_action=?, next_action_at=?, notes=?, last_contact=?
                 WHERE id=? AND user_id=?", [
            $_POST['name'] ?? '', $_POST['role_title'] ?: null, $_POST['company'] ?: null,
            $_POST['category'] ?: 'recruiter', $_POST['linkedin_url'] ?: null,
            $_POST['status'] ?: 'to_follow', $_POST['next_action'] ?: null,
            $_POST['next_action_at'] ?: null, $_POST['notes'] ?: null,
            $_POST['last_contact'] ?: null,
            $id, $uid,
        ]);
        flash('success', 'Contato atualizado.');
        redirect('/index.php?r=networking');
    }
    private static function deleteContact(int $uid): void {
        $id = (int)($_POST['id'] ?? 0);
        Db::run("DELETE FROM networking_contacts WHERE id=? AND user_id=?", [$id, $uid]);
        flash('success', 'Contato removido.');
        redirect('/index.php?r=networking');
    }

    /* ============================ JOBS ============================ */

    private static function addJob(int $uid): void {
        $title = trim($_POST['role_title'] ?? '');
        $company = trim($_POST['company'] ?? '');
        if ($title === '' || $company === '') { flash('error', 'Cargo e empresa são obrigatórios.'); redirect('/index.php?r=jobs'); }
        Db::run("INSERT INTO job_applications (user_id, role_title, company, url, source, track, applied_at, status, next_action, next_action_at, notes)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [
            $uid, $title, $company,
            $_POST['url'] ?: null,
            $_POST['source'] ?: null,
            $_POST['track'] ?: 'pmo_it',
            $_POST['applied_at'] ?: null,
            $_POST['status'] ?: 'mapped',
            $_POST['next_action'] ?: null,
            $_POST['next_action_at'] ?: null,
            $_POST['notes'] ?: null,
        ]);
        Db::run("UPDATE achievements SET unlocked_at=COALESCE(unlocked_at,CURRENT_TIMESTAMP) WHERE user_id=? AND slug='first_application'", [$uid]);
        flash('success', 'Vaga registrada.');
        redirect('/index.php?r=jobs');
    }
    private static function updateJob(int $uid): void {
        $id = (int)($_POST['id'] ?? 0);
        Db::run("UPDATE job_applications SET role_title=?, company=?, url=?, source=?, track=?, applied_at=?, status=?, next_action=?, next_action_at=?, notes=?
                 WHERE id=? AND user_id=?", [
            $_POST['role_title'] ?? '', $_POST['company'] ?? '',
            $_POST['url'] ?: null, $_POST['source'] ?: null,
            $_POST['track'] ?: 'pmo_it',
            $_POST['applied_at'] ?: null,
            $_POST['status'] ?: 'mapped',
            $_POST['next_action'] ?: null,
            $_POST['next_action_at'] ?: null,
            $_POST['notes'] ?: null,
            $id, $uid,
        ]);
        flash('success', 'Vaga atualizada.');
        redirect('/index.php?r=jobs');
    }
    private static function deleteJob(int $uid): void {
        $id = (int)($_POST['id'] ?? 0);
        Db::run("DELETE FROM job_applications WHERE id=? AND user_id=?", [$id, $uid]);
        flash('success', 'Vaga removida.');
        redirect('/index.php?r=jobs');
    }

    /* ============================ INTERVIEW OBJECTIONS ============================ */

    private static function saveObjection(int $uid): void {
        $id = (int)($_POST['id'] ?? 0);
        Db::run("UPDATE interview_objections SET interview_reply=?, evidence=?, final_pitch=?, status=?
                 WHERE id=? AND user_id=?", [
            $_POST['interview_reply'] ?: null,
            $_POST['evidence'] ?: null,
            $_POST['final_pitch'] ?: null,
            $_POST['status'] ?: 'open',
            $id, $uid,
        ]);
        flash('success', 'Objeção atualizada.');
        redirect('/index.php?r=interviews');
    }

    /* ============================ METRICS ============================ */

    private static function addMetric(int $uid): void {
        $date = $_POST['snapshot_date'] ?: today();
        Db::run("INSERT INTO metrics_snapshots
            (user_id, snapshot_date, impressions_7d, profile_views_90d, search_appearances, followers,
             posts_count, comments_count, connections_sent, connections_accepted, messages_sent, interviews, applications, note)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ON CONFLICT(user_id, snapshot_date) DO UPDATE SET
              impressions_7d=excluded.impressions_7d,
              profile_views_90d=excluded.profile_views_90d,
              search_appearances=excluded.search_appearances,
              followers=excluded.followers,
              posts_count=excluded.posts_count,
              comments_count=excluded.comments_count,
              connections_sent=excluded.connections_sent,
              connections_accepted=excluded.connections_accepted,
              messages_sent=excluded.messages_sent,
              interviews=excluded.interviews,
              applications=excluded.applications,
              note=excluded.note
        ", [
            $uid, $date,
            $_POST['impressions_7d'] !== '' ? (int)$_POST['impressions_7d'] : null,
            $_POST['profile_views_90d'] !== '' ? (int)$_POST['profile_views_90d'] : null,
            $_POST['search_appearances'] !== '' ? (int)$_POST['search_appearances'] : null,
            $_POST['followers'] !== '' ? (int)$_POST['followers'] : null,
            $_POST['posts_count'] !== '' ? (int)$_POST['posts_count'] : null,
            $_POST['comments_count'] !== '' ? (int)$_POST['comments_count'] : null,
            $_POST['connections_sent'] !== '' ? (int)$_POST['connections_sent'] : null,
            $_POST['connections_accepted'] !== '' ? (int)$_POST['connections_accepted'] : null,
            $_POST['messages_sent'] !== '' ? (int)$_POST['messages_sent'] : null,
            $_POST['interviews'] !== '' ? (int)$_POST['interviews'] : null,
            $_POST['applications'] !== '' ? (int)$_POST['applications'] : null,
            $_POST['note'] ?: null,
        ]);
        flash('success', 'Métricas registradas.');
        redirect('/index.php?r=metrics');
    }

    /* ============================ SETTINGS ============================ */

    private static function saveSettings(int $uid): void {
        Db::run("UPDATE users SET name=?, phone=?, timezone=?, theme=?, daily_goal=?, weekly_goal=? WHERE id=?", [
            $_POST['name'] ?? '',
            $_POST['phone'] ?: null,
            $_POST['timezone'] ?: 'America/Recife',
            in_array($_POST['theme'] ?? 'light', ['light','dark']) ? $_POST['theme'] : 'light',
            max(1, (int)($_POST['daily_goal'] ?? 4)),
            max(1, (int)($_POST['weekly_goal'] ?? 20)),
            $uid,
        ]);
        Db::run("INSERT INTO notification_settings (user_id, phone_recipient, daily_reminder_time, daily_enabled, late_alerts_enabled, eod_summary_enabled, weekly_celebration, simulated_mode)
                 VALUES (?,?,?,?,?,?,?,?)
                 ON CONFLICT(user_id) DO UPDATE SET
                   phone_recipient=excluded.phone_recipient,
                   daily_reminder_time=excluded.daily_reminder_time,
                   daily_enabled=excluded.daily_enabled,
                   late_alerts_enabled=excluded.late_alerts_enabled,
                   eod_summary_enabled=excluded.eod_summary_enabled,
                   weekly_celebration=excluded.weekly_celebration,
                   simulated_mode=excluded.simulated_mode
        ", [
            $uid,
            $_POST['phone_recipient'] ?: '+5581992579809',
            ($_POST['daily_reminder_time'] ?: '07:30') . ':00',
            !empty($_POST['daily_enabled']) ? 1 : 0,
            !empty($_POST['late_alerts_enabled']) ? 1 : 0,
            !empty($_POST['eod_summary_enabled']) ? 1 : 0,
            !empty($_POST['weekly_celebration']) ? 1 : 0,
            !empty($_POST['simulated_mode']) ? 1 : 0,
        ]);
        flash('success', 'Configurações salvas.');
        redirect('/index.php?r=settings');
    }

    private static function changePassword(int $uid): void {
        $cur = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        if (strlen($new) < 8) { flash('error', 'Nova senha deve ter ao menos 8 caracteres.'); redirect('/index.php?r=settings'); }
        $u = Db::one('SELECT password_hash FROM users WHERE id=?', [$uid]);
        if (!$u || !password_verify($cur, $u['password_hash'])) {
            flash('error', 'Senha atual incorreta.'); redirect('/index.php?r=settings');
        }
        Db::run("UPDATE users SET password_hash=? WHERE id=?", [password_hash($new, PASSWORD_DEFAULT), $uid]);
        flash('success', 'Senha alterada.');
        redirect('/index.php?r=settings');
    }

    /* ============================ WHATSAPP ============================ */

    private static function sendTestWhatsapp(int $uid): void {
        $svc = new WhatsappService();
        $result = $svc->sendDailySummary($uid, true);
        json_out(['ok' => $result['ok'], 'message' => $result['message'] ?? '']);
    }
}
