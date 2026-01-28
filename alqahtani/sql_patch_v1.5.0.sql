-- PATCH v1.5.0
-- New: message_templates table + seed templates

CREATE TABLE IF NOT EXISTS message_templates (
  template_key VARCHAR(50) NOT NULL,
  title VARCHAR(100) NOT NULL,
  body TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (template_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO message_templates (template_key, title, body) VALUES
('installment_reminder', 'تذكير قسط قريب', 'نذكركم بأن قسط الإيجار رقم {{installment_no}} مستحق بتاريخ {{due_date}} بمبلغ {{amount}} ريال.\nالشقة: {{unit_no}} - عمارة: {{building_name}}.'),
('installment_overdue', 'قسط متأخر', 'تنبيه: لديكم قسط متأخر رقم {{installment_no}} منذ {{due_date}} بمبلغ {{remaining}} ريال.\nنأمل السداد في أقرب وقت.\nالشقة: {{unit_no}} - عمارة: {{building_name}}.'),
('contract_expiring', 'تنبيه قرب انتهاء العقد', 'تنبيه: عقد الإيجار رقم {{contract_no}} سينتهي بتاريخ {{end_date}}.\nإذا رغبتم بالتجديد يرجى التواصل معنا.\nالشقة: {{unit_no}} - عمارة: {{building_name}}.')
ON DUPLICATE KEY UPDATE title=VALUES(title), body=VALUES(body);
