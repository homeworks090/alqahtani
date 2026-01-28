-- PATCH v1.5.1b: Fix Settlement Lock table creation
-- Fixes foreign key error #1005 by creating the table WITHOUT FK constraints.

CREATE TABLE IF NOT EXISTS settlement_locks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  building_id INT NOT NULL,
  period_from DATE NOT NULL,
  period_to DATE NOT NULL,
  is_locked TINYINT(1) NOT NULL DEFAULT 1,
  note VARCHAR(255) NULL,
  locked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  unlocked_at DATETIME NULL,
  UNIQUE KEY uq_building_period (building_id, period_from, period_to),
  KEY idx_building (building_id),
  KEY idx_period (period_from, period_to)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
