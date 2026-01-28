<?php
class Unit
{

    public static function forBuilding(int $buildingId): array
    {
        $db = DB::conn();
        $st = $db->prepare("SELECT id, unit_no, floor FROM units WHERE building_id = :bid ORDER BY CAST(unit_no AS UNSIGNED), unit_no");
        $st->execute([':bid'=>$buildingId]);
        return $st->fetchAll() ?: [];
    }

    public static function listCardsByBuilding(int $buildingId): array
    {
        $db = DB::conn();

        $stmt = $db->prepare("
            SELECT b.id, b.name, b.address, b.commission_rate,
                   o.full_name AS owner_name
            FROM buildings b
            JOIN owners o ON o.id = b.owner_id
            WHERE b.id = :bid
            LIMIT 1
        ");
        $stmt->execute([':bid' => $buildingId]);
        $building = $stmt->fetch();
        if (!$building) {
            return ['building' => null, 'units' => []];
        }

        $sql = "
            SELECT
                u.id,
                u.unit_no,
                u.floor,
                u.unit_type,
                u.status,
                u.rent_amount,

                o2.id AS occupancy_id,
                t.full_name AS tenant_name
            FROM units u
            LEFT JOIN occupancies o2
              ON o2.unit_id = u.id
             AND o2.status = 'active'
            LEFT JOIN tenants t
              ON t.id = o2.tenant_id
            WHERE u.building_id = :bid
            ORDER BY CAST(u.unit_no AS UNSIGNED), u.unit_no
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([':bid' => $buildingId]);
        $units = $stmt->fetchAll();

        foreach ($units as &$r) {
            if ($r['status'] === 'available') {
                $r['status_text'] = 'شاغرة';
                $r['status_class'] = 'success';
            } elseif ($r['status'] === 'occupied') {
                $r['status_text'] = 'مؤجرة';
                $r['status_class'] = 'primary';
            } elseif ($r['status'] === 'maintenance') {
                $r['status_text'] = 'صيانة';
                $r['status_class'] = 'danger';
            } else {
                $r['status_text'] = 'غير متاحة';
                $r['status_class'] = 'secondary';
            }

            $r['subtitle'] = $r['tenant_name'] ? ('المستأجر: ' . $r['tenant_name']) : 'بدون مستأجر';
        }

        return [
            'building' => $building,
            'units' => $units,
        ];
    }

    public static function create(array $d): int
    {
        $db = DB::conn();
        $st = $db->prepare("
            INSERT INTO units (building_id, unit_no, floor, unit_type, status, rent_amount)
            VALUES (:bid, :no, :floor, :type, :status, :rent)
        ");
        $st->execute([
            ':bid' => (int)$d['building_id'],
            ':no' => trim($d['unit_no']),
            ':floor' => $d['floor'] ?? null,
            ':type' => $d['unit_type'] ?? null,
            ':status' => $d['status'] ?? 'available',
            ':rent' => (float)($d['rent_amount'] ?? 0),
        ]);
        return (int)$db->lastInsertId();
    }

    public static function setStatus(int $unitId, string $status): void
    {
        $db = DB::conn();
        $st = $db->prepare("UPDATE units SET status = :s WHERE id = :id");
        $st->execute([':s' => $status, ':id' => $unitId]);
    }
}
