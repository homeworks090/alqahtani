-- Patch 18 (Safe)
-- العمود موجود مسبقًا، نضبط النوع والقيم فقط

ALTER TABLE payments
  MODIFY received_by ENUM('office','owner') NOT NULL DEFAULT 'office';

UPDATE payments SET received_by='office'
WHERE received_by IS NULL OR received_by IN ('Office','OFFICE','مكتب','office ');

UPDATE payments SET received_by='owner'
WHERE received_by IN ('Owner','OWNER','مالك','owner ');
