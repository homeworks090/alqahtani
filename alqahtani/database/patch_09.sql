-- Patch 09 - تسوية الملاك + المصاريف (alqahtani)
-- نفّذ هذا الملف داخل phpMyAdmin على قاعدة alqahtani
SET NAMES utf8mb4;

-- جدول المصاريف (على مستوى: مالك / عمارة / شقة)
CREATE TABLE IF NOT EXISTS expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  owner_id INT NULL,
  building_id INT NULL,
  unit_id INT NULL,
  expense_date DATE NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_exp_owner_date (owner_id, expense_date),
  INDEX idx_exp_building_date (building_id, expense_date),
  INDEX idx_exp_unit_date (unit_id, expense_date),
  CONSTRAINT fk_exp_owner FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE SET NULL,
  CONSTRAINT fk_exp_building FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE SET NULL,
  CONSTRAINT fk_exp_unit FOREIGN KEY (unit_id) REFERENCES units(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- (اختياري) View تجميعي للمدفوعات المخصّصة للأقساط مع سياق العمارة/المالك
DROP VIEW IF EXISTS v_paid_allocations;
CREATE VIEW v_paid_allocations AS
SELECT
  a.id AS allocation_id,
  a.installment_id,
  a.allocated_amount,
  p.paid_at,
  p.method,
  p.received_by,
  i.occupancy_id,
  i.installment_no,
  i.due_date,
  u.id AS unit_id,
  u.unit_no,
  b.id AS building_id,
  b.name AS building_name,
  b.commission_rate,
  ow.id AS owner_id,
  ow.full_name AS owner_name
FROM payment_allocations a
JOIN payments p ON p.id = a.payment_id
JOIN installments i ON i.id = a.installment_id
JOIN occupancies o ON o.id = i.occupancy_id
JOIN units u ON u.id = o.unit_id
JOIN buildings b ON b.id = u.building_id
JOIN owners ow ON ow.id = b.owner_id;
