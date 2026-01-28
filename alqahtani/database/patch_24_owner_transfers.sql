-- Patch 24: تحويلات المكتب للمالك + صافي ربح المالك (يشمل مبالغ المكتب غير المحوّلة)
-- نفّذه داخل قاعدة بيانات: alqahtani

CREATE TABLE IF NOT EXISTS owner_transfers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  building_id INT NOT NULL,
  transfer_date DATE NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  note VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ot_building_date (building_id, transfer_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
