-- PATCH v1.5.2c: Fix settlement_locks compatibility
-- الهدف: توحيد نوع building_id مع buildings.id (BIGINT UNSIGNED)

ALTER TABLE settlement_locks
  MODIFY building_id BIGINT UNSIGNED NOT NULL;

-- ملاحظة: إذا ظهرت رسالة أن الفهرس موجود، تجاهل.
-- (اختياري) إنشاء الفهارس إذا لم تكن موجودة:
-- CREATE INDEX idx_building ON settlement_locks (building_id);
-- CREATE INDEX idx_period ON settlement_locks (period_from, period_to);
-- CREATE INDEX idx_locked ON settlement_locks (is_locked, locked_at);
