-- Content Forge - struktura bazy (MySQL 8 / MariaDB 10.5+).
-- Strona logowania zakłada te tabele sama przy pierwszym uruchomieniu.
-- Możesz też wgrać plik ręcznie: mysql -u UZYTKOWNIK -p NAZWA_BAZY < schema.sql
-- Nazwa kolumny wp_user_id została po wcześniejszej wersji narzędzia; to po prostu ID konta z cf_users.

CREATE TABLE IF NOT EXISTS `cf_users` (
  `ID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_login` varchar(190) NOT NULL,
  `user_email` varchar(190) NOT NULL,
  `user_pass` varchar(255) NOT NULL,
  `display_name` varchar(190) NOT NULL DEFAULT '',
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ID`),
  UNIQUE KEY `uq_email` (`user_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cf_sessions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `token_hash` char(64) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `user_agent` varchar(255) NOT NULL DEFAULT '',
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_token` (`token_hash`),
  KEY `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cf_login_attempts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ip` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ip_created` (`ip`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cf_options` (
  `option_name` varchar(191) NOT NULL,
  `option_value` longtext NOT NULL,
  PRIMARY KEY (`option_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cf_usermeta` (
  `umeta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `meta_key` varchar(191) NOT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`umeta_id`),
  KEY `idx_user_key` (`user_id`,`meta_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cf_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` varchar(40) NOT NULL DEFAULT '',
  `title` varchar(200) NOT NULL,
  `body` varchar(500) NOT NULL DEFAULT '',
  `link` varchar(255) NOT NULL DEFAULT '',
  `icon` varchar(16) NOT NULL DEFAULT '',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_unread` (`user_id`,`is_read`),
  KEY `idx_user_created` (`user_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_tool_data` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `wp_user_id` int(10) unsigned NOT NULL COMMENT 'ID konta z cf_users',
  `profile_id` smallint(5) unsigned NOT NULL DEFAULT 0,
  `tool_key` varchar(50) NOT NULL COMMENT 'biblia, voice_dna, content_twin, jjc ...',
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data`)),
  `states` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`states`)),
  `version` int(10) unsigned DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_profile_tool` (`wp_user_id`,`profile_id`,`tool_key`),
  KEY `idx_tool` (`tool_key`),
  KEY `idx_updated` (`updated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_client_profiles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `wp_user_id` int(10) unsigned NOT NULL,
  `profile_id` smallint(5) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `color` varchar(7) DEFAULT '#977DFF',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_profile` (`wp_user_id`,`profile_id`),
  KEY `idx_wp_user` (`wp_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_streaks` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `wp_user_id` int(10) unsigned NOT NULL,
  `activity_date` date NOT NULL,
  `tools_used` varchar(255) DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_date` (`wp_user_id`,`activity_date`),
  KEY `idx_user_streak` (`wp_user_id`,`activity_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tool_feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `wp_user_id` bigint(20) NOT NULL,
  `category` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `tool_name` varchar(50) DEFAULT '',
  `url` text DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `theme` varchar(10) DEFAULT '',
  `profile_id` int(11) DEFAULT 0,
  `screenshot` mediumtext DEFAULT NULL,
  `status` varchar(20) DEFAULT 'new',
  `priority` varchar(20) DEFAULT 'medium',
  `admin_notes` text DEFAULT NULL,
  `ai_analysis` text DEFAULT NULL,
  `ai_auto_resolved` tinyint(1) DEFAULT 0,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user` (`wp_user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_tool` (`tool_name`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `tool_usage_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `wp_user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `tool_name` varchar(50) NOT NULL,
  `stage` varchar(30) NOT NULL DEFAULT 'generate',
  `input_tokens` int(10) unsigned NOT NULL DEFAULT 0,
  `output_tokens` int(10) unsigned NOT NULL DEFAULT 0,
  `thinking_tokens` int(10) unsigned NOT NULL DEFAULT 0,
  `finish_reason` varchar(20) NOT NULL DEFAULT 'STOP',
  `score` smallint(6) DEFAULT NULL,
  `duration_ms` int(10) unsigned DEFAULT NULL,
  `model` varchar(60) NOT NULL DEFAULT '',
  `model_version` varchar(60) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_tool` (`tool_name`),
  KEY `idx_user` (`wp_user_id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_tool_created` (`tool_name`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `cf_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `wp_user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `tool_name` varchar(50) NOT NULL DEFAULT '',
  `event` varchar(30) NOT NULL,
  `wartosc` varchar(80) NOT NULL DEFAULT '',
  `meta` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_ev_created` (`event`,`created_at`),
  KEY `idx_ev_user` (`wp_user_id`),
  KEY `idx_ev_tool` (`tool_name`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
