<?php
// app/models/TenantRequest.php
require_once BASE_PATH . '/app/core/DB.php';

class TenantRequest
{
    public static function create(array $data): int
    {
        $db = DB::conn();
        $stmt = $db->prepare("
            INSERT INTO tenant_requests
              (tenant_id, occupancy_id, category, title, description, status, priority, created_at, updated_at)
            VALUES
              (:tenant_id, :occupancy_id, :category, :title, :description, :status, :priority, NOW(), NOW())
        ");
        $stmt->execute([
            ':tenant_id' => (int)($data['tenant_id'] ?? 0),
            ':occupancy_id' => (int)($data['occupancy_id'] ?? 0),
            ':category' => (string)($data['category'] ?? 'general'),
            ':title' => (string)($data['title'] ?? ''),
            ':description' => (string)($data['description'] ?? ''),
            ':status' => (string)($data['status'] ?? 'new'),
            ':priority' => (string)($data['priority'] ?? 'normal'),
        ]);
        return (int)$db->lastInsertId();
    }

    public static function listByTenant(int $tenantId, int $limit = 50): array
    {
        $db = DB::conn();
        $stmt = $db->prepare("
            SELECT tr.*, o.unit_id
            FROM tenant_requests tr
            LEFT JOIN occupancies o ON o.id = tr.occupancy_id
            WHERE tr.tenant_id = :tid
            ORDER BY tr.id DESC
            LIMIT {$limit}
        ");
        $stmt->execute([':tid' => $tenantId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function listAll(string $status = '', int $limit = 200): array
    {
        $db = DB::conn();
        $where = "";
        $params = [];
        if ($status !== '') {
            $where = "WHERE tr.status = :st";
            $params[':st'] = $status;
        }
        $stmt = $db->prepare("
            SELECT
              tr.*,
              t.full_name AS tenant_name,
              u.unit_no AS unit_no,
              b.name AS building_name
            FROM tenant_requests tr
            LEFT JOIN tenants t ON t.id = tr.tenant_id
            LEFT JOIN occupancies o ON o.id = tr.occupancy_id
            LEFT JOIN units u ON u.id = o.unit_id
            LEFT JOIN buildings b ON b.id = u.building_id
            {$where}
            ORDER BY tr.id DESC
            LIMIT {$limit}
        ");
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public static function find(int $id): ?array
    {
        $db = DB::conn();
        $stmt = $db->prepare("
            SELECT
              tr.*,
              t.full_name AS tenant_name,
              t.phone AS tenant_phone,
              u.unit_no AS unit_no,
              b.name AS building_name
            FROM tenant_requests tr
            LEFT JOIN tenants t ON t.id = tr.tenant_id
            LEFT JOIN occupancies o ON o.id = tr.occupancy_id
            LEFT JOIN units u ON u.id = o.unit_id
            LEFT JOIN buildings b ON b.id = u.building_id
            WHERE tr.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function updateStatus(int $id, string $status, ?string $adminNote = null): void
    {
        $db = DB::conn();
        $closeSql = "";
        if (in_array($status, ['closed','resolved'], true)) {
            $closeSql = ", closed_at = NOW()";
        } else {
            $closeSql = ", closed_at = NULL";
        }
        $stmt = $db->prepare("
            UPDATE tenant_requests
            SET status = :st,
                admin_note = :note,
                updated_at = NOW()
                {$closeSql}
            WHERE id = :id
        ");
        $stmt->execute([
            ':st' => $status,
            ':note' => $adminNote,
            ':id' => $id,
        ]);
    }

    public static function countOpen(): int
    {
        $db = DB::conn();
        $stmt = $db->query("SELECT COUNT(*) AS c FROM tenant_requests WHERE status IN ('new','in_progress')");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['c'] ?? 0);
    }
}
