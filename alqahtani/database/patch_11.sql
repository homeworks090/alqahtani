SET NAMES utf8mb4;

-- 1) إضافة حقل: من استلم مبلغ الإيجار (المكتب/المالك)
ALTER TABLE payments
  ADD COLUMN IF NOT EXISTS received_by ENUM('office','owner') NOT NULL DEFAULT 'owner' AFTER method;

-- 2) المصاريف: من دفع المصروف (المكتب/المالك)
ALTER TABLE expenses
  ADD COLUMN IF NOT EXISTS paid_by ENUM('office','owner') NOT NULL DEFAULT 'office' AFTER amount;

-- 3) تحويلات المكتب للمالك (على مستوى عمارة)
CREATE TABLE IF NOT EXISTS owner_transfers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  building_id INT NOT NULL,
  owner_id INT NOT NULL,
  transfer_date DATE NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  method VARCHAR(30) NULL,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_tr_building_date (building_id, transfer_date),
  INDEX idx_tr_owner_date (owner_id, transfer_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) View مساعد للتسويات (يعتمد على الأعمدة الموجودة الآن)
DROP VIEW IF EXISTS v_paid_allocations;

CREATE VIEW v_paid_allocations AS
SELECT
  a.id AS allocation_id,
  a.installment_id,
  a.allocated_amount,
  p.created_at AS paid_date,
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
