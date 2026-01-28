-- Patch 22: نظام المصاريف (عمارة + شقة) + تحديد من دفع (office/owner)
-- نفّذه داخل قاعدة بيانات: alqahtani

CREATE TABLE IF NOT EXISTS expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  building_id INT NOT NULL,
  unit_id INT NULL,
  expense_date DATE NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  paid_by ENUM('office','owner') NOT NULL DEFAULT 'office',
  description VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_exp_building_date (building_id, expense_date),
  INDEX idx_exp_unit_date (unit_id, expense_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
