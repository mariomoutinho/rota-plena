-- =====================================================================
-- ROTA PLENA — schema-sqlite.sql
-- SQLite 3 compatible.
-- =====================================================================

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS notification_logs;
DROP TABLE IF EXISTS notification_settings;
DROP TABLE IF EXISTS resume_blocks;
DROP TABLE IF EXISTS linkedin_blocks;
DROP TABLE IF EXISTS interview_objections;
DROP TABLE IF EXISTS metrics_snapshots;
DROP TABLE IF EXISTS content_snippets;
DROP TABLE IF EXISTS content_posts;
DROP TABLE IF EXISTS job_applications;
DROP TABLE IF EXISTS networking_contacts;
DROP TABLE IF EXISTS activity_log;
DROP TABLE IF EXISTS achievements;
DROP TABLE IF EXISTS daily_goals;
DROP TABLE IF EXISTS recurring_progress;
DROP TABLE IF EXISTS recurring_goals;
DROP TABLE IF EXISTS subtasks;
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS task_categories;
DROP TABLE IF EXISTS roadmap_phases;
DROP TABLE IF EXISTS objectives;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT NOT NULL,
    email           TEXT NOT NULL UNIQUE,
    password_hash   TEXT NOT NULL,
    phone           TEXT,
    timezone        TEXT NOT NULL DEFAULT 'America/Recife',
    theme           TEXT NOT NULL DEFAULT 'light' CHECK (theme IN ('light','dark')),
    daily_goal      INTEGER NOT NULL DEFAULT 4,
    weekly_goal     INTEGER NOT NULL DEFAULT 20,
    streak_days     INTEGER NOT NULL DEFAULT 0,
    last_streak_date TEXT,
    last_login_at   TEXT,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE objectives (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title           TEXT NOT NULL,
    description     TEXT,
    why_matters     TEXT,
    priority        TEXT NOT NULL DEFAULT 'high' CHECK (priority IN ('low','medium','high','urgent')),
    status          TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending','in_progress','done')),
    success_indicators TEXT,
    due_date        TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0,
    icon            TEXT,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_obj_user ON objectives(user_id);

CREATE TABLE roadmap_phases (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    slug            TEXT NOT NULL,
    title           TEXT NOT NULL,
    subtitle        TEXT,
    description     TEXT,
    start_day       INTEGER NOT NULL,
    end_day         INTEGER NOT NULL,
    start_date      TEXT,
    end_date        TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0,
    UNIQUE (user_id, slug)
);

CREATE TABLE task_categories (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    slug            TEXT NOT NULL UNIQUE,
    name            TEXT NOT NULL,
    color           TEXT NOT NULL DEFAULT '#1e40af',
    icon            TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE tasks (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    objective_id    INTEGER REFERENCES objectives(id) ON DELETE SET NULL,
    phase_id        INTEGER REFERENCES roadmap_phases(id) ON DELETE SET NULL,
    category_id     INTEGER REFERENCES task_categories(id) ON DELETE SET NULL,
    title           TEXT NOT NULL,
    description     TEXT,
    why_matters     TEXT,
    priority        TEXT NOT NULL DEFAULT 'medium' CHECK (priority IN ('low','medium','high','urgent','waiting')),
    status          TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending','in_progress','done','skipped')),
    effort_minutes  INTEGER,
    suggested_date  TEXT,
    due_date        TEXT,
    completed_at    TEXT,
    advanced_from   TEXT,
    notes           TEXT,
    is_daily_goal   INTEGER NOT NULL DEFAULT 0,
    sort_order      INTEGER NOT NULL DEFAULT 0,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_task_user_due ON tasks(user_id, due_date);
CREATE INDEX idx_task_status   ON tasks(status);
CREATE INDEX idx_task_phase    ON tasks(phase_id);
CREATE INDEX idx_task_cat      ON tasks(category_id);

CREATE TABLE subtasks (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    task_id         INTEGER NOT NULL REFERENCES tasks(id) ON DELETE CASCADE,
    title           TEXT NOT NULL,
    is_done         INTEGER NOT NULL DEFAULT 0,
    sort_order      INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE recurring_goals (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    slug            TEXT NOT NULL,
    label           TEXT NOT NULL,
    category_slug   TEXT,
    target_per_week INTEGER NOT NULL DEFAULT 1,
    icon            TEXT,
    color           TEXT NOT NULL DEFAULT '#0f766e',
    is_active       INTEGER NOT NULL DEFAULT 1,
    UNIQUE (user_id, slug)
);

CREATE TABLE recurring_progress (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    goal_id         INTEGER NOT NULL REFERENCES recurring_goals(id) ON DELETE CASCADE,
    week_start      TEXT NOT NULL,
    done_count      INTEGER NOT NULL DEFAULT 0,
    UNIQUE (goal_id, week_start)
);

CREATE TABLE daily_goals (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    goal_date       TEXT NOT NULL,
    target_count    INTEGER NOT NULL DEFAULT 4,
    completed_at    TEXT,
    note            TEXT,
    UNIQUE (user_id, goal_date)
);

CREATE TABLE achievements (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    slug            TEXT NOT NULL,
    title           TEXT NOT NULL,
    description     TEXT,
    icon            TEXT NOT NULL DEFAULT 'trophy',
    unlocked_at     TEXT,
    UNIQUE (user_id, slug)
);

CREATE TABLE activity_log (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    kind            TEXT NOT NULL,
    message         TEXT NOT NULL,
    ref_table       TEXT,
    ref_id          INTEGER,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_log_user_created ON activity_log(user_id, created_at);

CREATE TABLE networking_contacts (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    name            TEXT NOT NULL,
    role_title      TEXT,
    company         TEXT,
    category        TEXT NOT NULL DEFAULT 'recruiter' CHECK (category IN
                      ('recruiter','headhunter','it_manager','pmo_manager',
                       'agile_coach','digital_transformation','govtech','healthtech','other')),
    linkedin_url    TEXT,
    status          TEXT NOT NULL DEFAULT 'to_follow' CHECK (status IN
                      ('to_follow','invite_sent','connected','message_sent','replied','opportunity')),
    next_action     TEXT,
    next_action_at  TEXT,
    notes           TEXT,
    last_contact    TEXT,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_net_user_status ON networking_contacts(user_id, status);

CREATE TABLE job_applications (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    role_title      TEXT NOT NULL,
    company         TEXT NOT NULL,
    url             TEXT,
    source          TEXT,
    track           TEXT NOT NULL DEFAULT 'pmo_it' CHECK (track IN ('pmo_it','governance_digital')),
    applied_at      TEXT,
    status          TEXT NOT NULL DEFAULT 'mapped' CHECK (status IN
                      ('mapped','tailoring_resume','applied','recruiter_contacted','screening','interview','rejected','advanced')),
    next_action     TEXT,
    next_action_at  TEXT,
    notes           TEXT,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_job_user_status ON job_applications(user_id, status);

CREATE TABLE content_posts (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title           TEXT NOT NULL,
    pillar          TEXT,
    format          TEXT,
    body            TEXT,
    hook            TEXT,
    suggested_week  INTEGER,
    scheduled_for   TEXT,
    published_at    TEXT,
    post_url        TEXT,
    impressions     INTEGER,
    likes           INTEGER,
    comments_count  INTEGER,
    result_note     TEXT,
    status          TEXT NOT NULL DEFAULT 'idea' CHECK (status IN ('idea','draft','scheduled','published')),
    sort_order      INTEGER NOT NULL DEFAULT 0,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_post_user_status ON content_posts(user_id, status);

CREATE TABLE content_snippets (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    kind            TEXT NOT NULL CHECK (kind IN ('hook','comment','message','boolean_search','headline','about')),
    title           TEXT NOT NULL,
    body            TEXT NOT NULL,
    tags            TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0
);
CREATE INDEX idx_snip_user_kind ON content_snippets(user_id, kind);

CREATE TABLE metrics_snapshots (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    snapshot_date   TEXT NOT NULL,
    impressions_7d  INTEGER,
    profile_views_90d INTEGER,
    search_appearances INTEGER,
    followers       INTEGER,
    posts_count     INTEGER,
    comments_count  INTEGER,
    connections_sent INTEGER,
    connections_accepted INTEGER,
    messages_sent   INTEGER,
    interviews      INTEGER,
    applications    INTEGER,
    note            TEXT,
    UNIQUE (user_id, snapshot_date)
);

CREATE TABLE interview_objections (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    objection       TEXT NOT NULL,
    why_arises      TEXT,
    linkedin_fix    TEXT,
    resume_fix      TEXT,
    interview_reply TEXT,
    evidence        TEXT,
    final_pitch     TEXT,
    status          TEXT NOT NULL DEFAULT 'open' CHECK (status IN ('open','drafted','ready')),
    sort_order      INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE linkedin_blocks (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    block_type      TEXT NOT NULL CHECK (block_type IN ('headline','about','experience','skills','featured','services','search')),
    title           TEXT NOT NULL,
    suggested_text  TEXT,
    applied         INTEGER NOT NULL DEFAULT 0,
    note            TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE resume_blocks (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    track           TEXT NOT NULL DEFAULT 'both' CHECK (track IN ('pmo_it','governance_digital','both')),
    block_type      TEXT NOT NULL CHECK (block_type IN ('headline','summary','bullet','checklist','diagnosis')),
    title           TEXT NOT NULL,
    body            TEXT,
    applied         INTEGER NOT NULL DEFAULT 0,
    sort_order      INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE notification_settings (
    user_id             INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    phone_recipient     TEXT NOT NULL DEFAULT '+5581992579809',
    daily_reminder_time TEXT NOT NULL DEFAULT '07:30:00',
    daily_enabled       INTEGER NOT NULL DEFAULT 1,
    late_alerts_enabled INTEGER NOT NULL DEFAULT 1,
    eod_summary_enabled INTEGER NOT NULL DEFAULT 1,
    weekly_celebration  INTEGER NOT NULL DEFAULT 1,
    simulated_mode      INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE notification_logs (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id         INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    channel         TEXT NOT NULL DEFAULT 'whatsapp',
    kind            TEXT NOT NULL,
    recipient       TEXT NOT NULL,
    payload         TEXT NOT NULL,
    response        TEXT,
    status          TEXT NOT NULL DEFAULT 'simulated' CHECK (status IN ('queued','sent','failed','simulated')),
    error_message   TEXT,
    created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_nl_user_created ON notification_logs(user_id, created_at);
