-- Patch 18: إضافة عمود المستلم في جدول payments
-- مهم للتفريق بين (استلمها المكتب) و (استلمها المالك مباشرة)

ALTER TABLE payments
  ADD COLUMN received_by ENUM('office','owner') NOT NULL DEFAULT 'office' AFTER method;

-- (اختياري) لو عندك بيانات قديمة وتبي تعتبرها مكتب
UPDATE payments SET received_by='office' WHERE received_by IS NULL;
