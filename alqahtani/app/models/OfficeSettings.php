<?php
// app/models/OfficeSettings.php
// قراءة بيانات المكتب (اختياري) - يستخدم جدول office_settings إن وجد

class OfficeSettings
{
    public static function tableExists(): bool
    {
        try {
            $db = DB::conn();
            $st = $db->query("SHOW TABLES LIKE 'office_settings'");
            $r = $st ? $st->fetch() : false;
            return !empty($r);
        } catch (Throwable $e) {
            return false;
        }
    }

    public static function get(): array
    {
        $defaults = [
            'office_name' => 'بيانات المكتب',
            'phone' => '',
            'whatsapp' => '',
            'address' => '',
            'logo_path' => ''
        ];

        if (!self::tableExists()) return $defaults;

        try {
            $db = DB::conn();
            $st = $db->query("SELECT office_name, phone, whatsapp, address, logo_path FROM office_settings WHERE id = 1 LIMIT 1");
            $row = $st ? $st->fetch() : null;
            if (!$row) return $defaults;

            return array_merge($defaults, [
                'office_name' => $row['office_name'] ?? $defaults['office_name'],
                'phone'       => $row['phone'] ?? '',
                'whatsapp'    => $row['whatsapp'] ?? '',
                'address'     => $row['address'] ?? '',
                'logo_path'   => $row['logo_path'] ?? '',
            ]);
        } catch (Throwable $e) {
            return $defaults;
        }
    }
}
