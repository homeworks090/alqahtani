-- PATCH v1.5.1: Settlement Lock
-- Adds settlement_locks table (قفل تسوية يمنع التعديل إلا بفك القفل)

CREATE TABLE IF NOT EXISTS settlement_locks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  building_id INT NOT NULL,
  from_date DATE NOT NULL,
  to_date DATE NOT NULL,
  locked_at DATETIME NOT NULL,
  locked_by VARCHAR(50) NULL,
  note VARCHAR(255) NULL,
  unlocked_at DATETIME NULL,
  unlocked_by VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_settlement_locks_building_period (building_id, from_date, to_date),
  CONSTRAINT fk_settlement_locks_building FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE CASCADE
);
