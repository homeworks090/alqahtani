<?php
// app/models/OwnerTransferAllocation.php
// Patch: توزيع تحويلات المالك على دفعات المكتب

class OwnerTransferAllocation
{
    public static function tableExists(): bool
    {
        $db = DB::conn();
        try {
            $st = $db->query("SHOW TABLES LIKE 'owner_transfer_allocations'");
            $row = $st ? $st->fetch() : false;
            return !empty($row);
        } catch (Throwable $e) {
            return false;
        }
    }

    public static function sumByTransfer(int $transferId): float
    {
        $db = DB::conn();
        $st = $db->prepare(
            "SELECT COALESCE(SUM(allocated_amount),0) AS s
             FROM owner_transfer_allocations
             WHERE transfer_id = :tid"
        );
        $st->execute([':tid' => $transferId]);
        $r = $st->fetch();
        return (float)($r['s'] ?? 0);
    }

    /**
     * مجموع التوزيعات لكل دفعة (payment_id) حتى تاريخ toDate لعمارة.
     * @return array<int,float> [payment_id => transferred_amount]
     */
    public static function sumsByPaymentForBuilding(int $buildingId, string $toDate): array
    {
        $db = DB::conn();
        $st = $db->prepare(
            "SELECT ota.payment_id, COALESCE(SUM(ota.allocated_amount),0) AS transferred_amount
             FROM owner_transfer_allocations ota
             JOIN owner_transfers ot ON ot.id = ota.transfer_id
             WHERE ot.building_id = :bid
               AND DATE(ot.transfer_date) <= :to
             GROUP BY ota.payment_id"
        );
        $st->execute([':bid' => $buildingId, ':to' => $toDate]);
        $rows = $st->fetchAll() ?: [];
        $out = [];
        foreach ($rows as $r) {
            $out[(int)$r['payment_id']] = (float)($r['transferred_amount'] ?? 0);
        }
        return $out;
    }

    /**
     * إدخال/تحديث توزيع. (نضيف مبلغ على الموجود)
     */
    public static function addAmount(int $transferId, int $paymentId, float $amount): void
    {
        $db = DB::conn();
        $st = $db->prepare(
            "INSERT INTO owner_transfer_allocations (transfer_id, payment_id, allocated_amount, created_at)
             VALUES (:tid, :pid, :amt, NOW())
             ON DUPLICATE KEY UPDATE allocated_amount = allocated_amount + VALUES(allocated_amount)"
        );
        $st->execute([':tid' => $transferId, ':pid' => $paymentId, ':amt' => $amount]);
    }
}
