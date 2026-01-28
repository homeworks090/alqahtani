<?php
// app/models/Building.php

class Building
{
    /**
     * ✅ صفحة العمائر (Cards)
     * ترجع بيانات العمائر مع ملخص الإشغال (مثل Patch 04)
     * - يدعم فلترة حسب المالك عبر owner_id (اختياري)
     */
    public static function listCards(?int $ownerId = null): array
    {
        $db = DB::conn();

        $sql = "
            SELECT
                b.id,
                b.name,
                b.address,
                b.commission_rate,
                o.id AS owner_id,
                o.full_name AS owner_name,
                COUNT(u.id) AS total_units,
                SUM(CASE WHEN u.status = 'occupied' THEN 1 ELSE 0 END) AS occupied_units,
                SUM(CASE WHEN u.status = 'available' THEN 1 ELSE 0 END) AS available_units,
                SUM(CASE WHEN u.status = 'maintenance' THEN 1 ELSE 0 END) AS maintenance_units
            FROM buildings b
            JOIN owners o ON o.id = b.owner_id
            LEFT JOIN units u ON u.building_id = b.id
        ";

        $params = [];
        if ($ownerId !== null && $ownerId > 0) {
            $sql .= " WHERE b.owner_id = :owner_id ";
            $params[':owner_id'] = $ownerId;
        }

        $sql .= " GROUP BY b.id ORDER BY b.id DESC ";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // حساب نسبة الإشغال + لون الحالة
        foreach ($rows as &$r) {
            $total = (int)($r['total_units'] ?? 0);
            $occ   = (int)($r['occupied_units'] ?? 0);

            $pct = $total > 0 ? (int)round(($occ / $total) * 100) : 0;
            $r['occupancy_percent'] = $pct;

            // أخضر: >=80% | برتقالي: 40-79% | أحمر: <40% | رمادي: بدون شقق
            if ($total === 0) {
                $r['status_text']  = 'بدون شقق';
                $r['status_class'] = 'secondary';
            } elseif ($pct >= 80) {
                $r['status_text']  = 'إشغال مرتفع';
                $r['status_class'] = 'success';
            } elseif ($pct >= 40) {
                $r['status_text']  = 'إشغال متوسط';
                $r['status_class'] = 'warning';
            } else {
                $r['status_text']  = 'إشغال منخفض';
                $r['status_class'] = 'danger';
            }
        }

        return $rows;
    }

    /**
     * ✅ للراحة: ترجع نفس listCards بدون فلترة
     */
    public static function all(): array
    {
        return self::listCards(null);
    }

    /**
     * ✅ تستخدم في صفحات أخرى (عقد/تسوية/تفاصيل)
     */
    public static function find(int $id): ?array
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT b.*, o.full_name AS owner_name, o.phone AS owner_phone
            FROM buildings b
            JOIN owners o ON o.id = b.owner_id
            WHERE b.id = :id
            LIMIT 1
        ");
        $st->execute([':id'=>$id]);
        $r = $st->fetch();
        return $r ?: null;
    }
}
