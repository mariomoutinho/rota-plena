-- =====================================================================
-- ROTA PLENA — schema.sql
-- MySQL 5.7+ / 8+ compatible. utf8mb4.
-- Drop & recreate database. Run before seed.sql.
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

DROP DATABASE IF EXISTS rota_plena;
CREATE DATABASE rota_plena CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rota_plena;

-- ---------------------------------------------------------------------
-- users
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(160) NOT NULL,
    email           VARCHAR(190) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    phone           VARCHAR(40)  NULL,
    timezone        VARCHAR(60)  NOT NULL DEFAULT 'America/Recife',
    theme           ENUM('light','dark') NOT NULL DEFAULT 'light',
    daily_goal      TINYINT UNSIGNED NOT NULL DEFAULT 4,
    weekly_goal     TINYINT UNSIGNED NOT NULL DEFAULT 20,
    streak_days     SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    last_streak_date DATE NULL,
    last_login_at   DATETIME NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- objectives — estratégicos extraídos do plano
-- ---------------------------------------------------------------------
CREATE TABLE objectives (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    title           VARCHAR(200) NOT NULL,
    description     TEXT NULL,
    why_matters     TEXT NULL,
    priority        ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'high',
    status          ENUM('pending','in_progress','done') NOT NULL DEFAULT 'pending',
    success_indicators TEXT NULL,
    due_date        DATE NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    icon            VARCHAR(40) NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id),
    CONSTRAINT fk_obj_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- roadmap_phases — 30/60/90
-- ---------------------------------------------------------------------
CREATE TABLE roadmap_phases (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    slug            VARCHAR(40) NOT NULL,
    title           VARCHAR(160) NOT NULL,
    subtitle        VARCHAR(255) NULL,
    description     TEXT NULL,
    start_day       SMALLINT UNSIGNED NOT NULL,
    end_day         SMALLINT UNSIGNED NOT NULL,
    start_date      DATE NULL,
    end_date        DATE NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    UNIQUE KEY uniq_phase (user_id, slug),
    CONSTRAINT fk_phase_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- task_categories
-- ---------------------------------------------------------------------
CREATE TABLE task_categories (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug            VARCHAR(60) NOT NULL UNIQUE,
    name            VARCHAR(120) NOT NULL,
    color           VARCHAR(20) NOT NULL DEFAULT '#1e40af',
    icon            VARCHAR(40) NULL,
    sort_order      INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- tasks
-- ---------------------------------------------------------------------
CREATE TABLE tasks (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    objective_id    INT UNSIGNED NULL,
    phase_id        INT UNSIGNED NULL,
    category_id     INT UNSIGNED NULL,
    title           VARCHAR(255) NOT NULL,
    description     TEXT NULL,
    why_matters     TEXT NULL,
    priority        ENUM('low','medium','high','urgent','waiting') NOT NULL DEFAULT 'medium',
    status          ENUM('pending','in_progress','done','skipped') NOT NULL DEFAULT 'pending',
    effort_minutes  SMALLINT UNSIGNED NULL,
    suggested_date  DATE NULL,
    due_date        DATE NULL,
    completed_at    DATETIME NULL,
    advanced_from   DATE NULL,             -- if user pulled it from a later date
    notes           TEXT NULL,
    is_daily_goal   TINYINT(1) NOT NULL DEFAULT 0,
    sort_order      INT NOT NULL DEFAULT 0,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, due_date),
    INDEX (status),
    INDEX (phase_id),
    INDEX (category_id),
    CONSTRAINT fk_task_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_task_obj  FOREIGN KEY (objective_id) REFERENCES objectives(id) ON DELETE SET NULL,
    CONSTRAINT fk_task_phase FOREIGN KEY (phase_id) REFERENCES roadmap_phases(id) ON DELETE SET NULL,
    CONSTRAINT fk_task_cat  FOREIGN KEY (category_id) REFERENCES task_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- subtasks
-- ---------------------------------------------------------------------
CREATE TABLE subtasks (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_id         INT UNSIGNED NOT NULL,
    title           VARCHAR(255) NOT NULL,
    is_done         TINYINT(1) NOT NULL DEFAULT 0,
    sort_order      INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_sub_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- recurring_goals — metas semanais (publicar 2x, etc.)
-- ---------------------------------------------------------------------
CREATE TABLE recurring_goals (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    slug            VARCHAR(60) NOT NULL,
    label           VARCHAR(200) NOT NULL,
    category_slug   VARCHAR(60) NULL,
    target_per_week SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    icon            VARCHAR(40) NULL,
    color           VARCHAR(20) NOT NULL DEFAULT '#0f766e',
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uniq_rec (user_id, slug),
    CONSTRAINT fk_rec_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- weekly progress per recurring goal
CREATE TABLE recurring_progress (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    goal_id         INT UNSIGNED NOT NULL,
    week_start      DATE NOT NULL,
    done_count      SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uniq_prog (goal_id, week_start),
    CONSTRAINT fk_progress_goal FOREIGN KEY (goal_id) REFERENCES recurring_goals(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- daily_goals — snapshot of "meta do dia"
-- ---------------------------------------------------------------------
CREATE TABLE daily_goals (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    goal_date       DATE NOT NULL,
    target_count    TINYINT UNSIGNED NOT NULL DEFAULT 4,
    completed_at    DATETIME NULL,
    note            VARCHAR(255) NULL,
    UNIQUE KEY uniq_dgoal (user_id, goal_date),
    CONSTRAINT fk_dgoal_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- achievements (badges)
-- ---------------------------------------------------------------------
CREATE TABLE achievements (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    slug            VARCHAR(60) NOT NULL,
    title           VARCHAR(160) NOT NULL,
    description     VARCHAR(255) NULL,
    icon            VARCHAR(40) NOT NULL DEFAULT 'trophy',
    unlocked_at     DATETIME NULL,
    UNIQUE KEY uniq_ach (user_id, slug),
    CONSTRAINT fk_ach_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- activity_log (audit + "vitórias recentes")
-- ---------------------------------------------------------------------
CREATE TABLE activity_log (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    kind        VARCHAR(40) NOT NULL,
    message     VARCHAR(500) NOT NULL,
    ref_table   VARCHAR(40) NULL,
    ref_id      INT UNSIGNED NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, created_at),
    CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- networking_contacts (mini CRM)
-- ---------------------------------------------------------------------
CREATE TABLE networking_contacts (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    name            VARCHAR(160) NOT NULL,
    role_title      VARCHAR(160) NULL,
    company         VARCHAR(160) NULL,
    category        ENUM('recruiter','headhunter','it_manager','pmo_manager','agile_coach','digital_transformation','govtech','healthtech','other') NOT NULL DEFAULT 'recruiter',
    linkedin_url    VARCHAR(500) NULL,
    status          ENUM('to_follow','invite_sent','connected','message_sent','replied','opportunity') NOT NULL DEFAULT 'to_follow',
    next_action     VARCHAR(255) NULL,
    next_action_at  DATE NULL,
    notes           TEXT NULL,
    last_contact    DATE NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, status),
    CONSTRAINT fk_net_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- job_applications
-- ---------------------------------------------------------------------
CREATE TABLE job_applications (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    role_title      VARCHAR(200) NOT NULL,
    company         VARCHAR(160) NOT NULL,
    url             VARCHAR(500) NULL,
    source          VARCHAR(80)  NULL,
    track           ENUM('pmo_it','governance_digital') NOT NULL DEFAULT 'pmo_it',
    applied_at      DATE NULL,
    status          ENUM('mapped','tailoring_resume','applied','recruiter_contacted','screening','interview','rejected','advanced') NOT NULL DEFAULT 'mapped',
    next_action     VARCHAR(255) NULL,
    next_action_at  DATE NULL,
    notes           TEXT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, status),
    CONSTRAINT fk_job_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- content_posts (calendário editorial)
-- ---------------------------------------------------------------------
CREATE TABLE content_posts (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    title           VARCHAR(255) NOT NULL,
    pillar          VARCHAR(80)  NULL,         -- storytelling | técnico | gestão pública→TI | autoridade...
    format          VARCHAR(60)  NULL,         -- post | carrossel | artigo
    body            MEDIUMTEXT   NULL,         -- texto pronto / rascunho
    hook            VARCHAR(500) NULL,
    suggested_week  TINYINT UNSIGNED NULL,     -- 1..12
    scheduled_for   DATE NULL,
    published_at    DATE NULL,
    post_url        VARCHAR(500) NULL,
    impressions     INT UNSIGNED NULL,
    likes           INT UNSIGNED NULL,
    comments_count  INT UNSIGNED NULL,
    result_note     VARCHAR(500) NULL,
    status          ENUM('idea','draft','scheduled','published') NOT NULL DEFAULT 'idea',
    sort_order      INT NOT NULL DEFAULT 0,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, status),
    CONSTRAINT fk_post_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- content_snippets — bibliotecas: ganchos, comentários, mensagens, buscas booleanas
-- ---------------------------------------------------------------------
CREATE TABLE content_snippets (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    kind            ENUM('hook','comment','message','boolean_search','headline','about') NOT NULL,
    title           VARCHAR(200) NOT NULL,
    body            TEXT NOT NULL,
    tags            VARCHAR(255) NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    INDEX (user_id, kind),
    CONSTRAINT fk_snip_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- metrics_snapshots — lançamentos manuais do LinkedIn
-- ---------------------------------------------------------------------
CREATE TABLE metrics_snapshots (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    snapshot_date   DATE NOT NULL,
    impressions_7d  INT UNSIGNED NULL,
    profile_views_90d INT UNSIGNED NULL,
    search_appearances INT UNSIGNED NULL,
    followers       INT UNSIGNED NULL,
    posts_count     SMALLINT UNSIGNED NULL,
    comments_count  SMALLINT UNSIGNED NULL,
    connections_sent SMALLINT UNSIGNED NULL,
    connections_accepted SMALLINT UNSIGNED NULL,
    messages_sent   SMALLINT UNSIGNED NULL,
    interviews      SMALLINT UNSIGNED NULL,
    applications    SMALLINT UNSIGNED NULL,
    note            VARCHAR(500) NULL,
    UNIQUE KEY uniq_snap (user_id, snapshot_date),
    CONSTRAINT fk_snap_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- interview_objections
-- ---------------------------------------------------------------------
CREATE TABLE interview_objections (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    objection       VARCHAR(255) NOT NULL,
    why_arises      TEXT NULL,
    linkedin_fix    TEXT NULL,
    resume_fix      TEXT NULL,
    interview_reply TEXT NULL,
    evidence        TEXT NULL,
    final_pitch     TEXT NULL,
    status          ENUM('open','drafted','ready') NOT NULL DEFAULT 'open',
    sort_order      INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_obj_user2 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- linkedin_blocks — recomendações para o perfil (headline, sobre, experiências…)
-- ---------------------------------------------------------------------
CREATE TABLE linkedin_blocks (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    block_type      ENUM('headline','about','experience','skills','featured','services','search') NOT NULL,
    title           VARCHAR(200) NOT NULL,
    suggested_text  MEDIUMTEXT NULL,
    applied         TINYINT(1) NOT NULL DEFAULT 0,
    note            TEXT NULL,
    sort_order      INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_lib_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- resume_blocks — recomendações de currículo
-- ---------------------------------------------------------------------
CREATE TABLE resume_blocks (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    track           ENUM('pmo_it','governance_digital','both') NOT NULL DEFAULT 'both',
    block_type      ENUM('headline','summary','bullet','checklist','diagnosis') NOT NULL,
    title           VARCHAR(200) NOT NULL,
    body            MEDIUMTEXT NULL,
    applied         TINYINT(1) NOT NULL DEFAULT 0,
    sort_order      INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_res_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- notification_settings
-- ---------------------------------------------------------------------
CREATE TABLE notification_settings (
    user_id             INT UNSIGNED PRIMARY KEY,
    phone_recipient     VARCHAR(40) NOT NULL DEFAULT '+5581992579809',
    daily_reminder_time TIME NOT NULL DEFAULT '07:30:00',
    daily_enabled       TINYINT(1) NOT NULL DEFAULT 1,
    late_alerts_enabled TINYINT(1) NOT NULL DEFAULT 1,
    eod_summary_enabled TINYINT(1) NOT NULL DEFAULT 1,
    weekly_celebration  TINYINT(1) NOT NULL DEFAULT 1,
    simulated_mode      TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_ns_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- notification_logs
-- ---------------------------------------------------------------------
CREATE TABLE notification_logs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    channel         VARCHAR(20) NOT NULL DEFAULT 'whatsapp',
    kind            VARCHAR(40) NOT NULL,
    recipient       VARCHAR(40) NOT NULL,
    payload         MEDIUMTEXT NOT NULL,
    response        TEXT NULL,
    status          ENUM('queued','sent','failed','simulated') NOT NULL DEFAULT 'simulated',
    error_message   VARCHAR(500) NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (user_id, created_at),
    CONSTRAINT fk_nl_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
