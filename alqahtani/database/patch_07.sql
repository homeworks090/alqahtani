-- Patch 07 - قاعدة البيانات (alqahtani)
-- نفّذ هذا الملف داخل phpMyAdmin على قاعدة alqahtani

SET NAMES utf8mb4;

-- 1) إضافة عمود نوع الشقة إذا غير موجود
ALTER TABLE units ADD COLUMN unit_type VARCHAR(100) NULL AFTER floor;

-- 2) توسيع enum لطريقة الدفع (لأن الواجهة فيها "أخرى")
ALTER TABLE payments MODIFY COLUMN method ENUM('cash','bank','online','other') DEFAULT 'cash';

-- 3) إعادة إنشاء View الأقساط (يدعم السداد الجزئي + الحالة)
DROP VIEW IF EXISTS v_installment_status;
CREATE VIEW v_installment_status AS
SELECT
  i.id AS installment_id,
  i.occupancy_id,
  i.installment_no,
  i.due_date,
  i.amount,
  IFNULL(SUM(a.allocated_amount), 0) AS paid_amount,
  (i.amount - IFNULL(SUM(a.allocated_amount), 0)) AS remaining_amount,
  CASE
    WHEN (i.amount - IFNULL(SUM(a.allocated_amount), 0)) <= 0 THEN 'paid'
    WHEN IFNULL(SUM(a.allocated_amount), 0) > 0 THEN 'partial'
    WHEN i.due_date < CURDATE() THEN 'overdue'
    ELSE 'unpaid'
  END AS status_code
FROM installments i
LEFT JOIN payment_allocations a ON a.installment_id = i.id
GROUP BY i.id;
