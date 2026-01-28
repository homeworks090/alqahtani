<?php
// app/models/OwnerTransfer.php
class OwnerTransfer
{
    public static function create(int $buildingId, string $date, float $amount, ?string $note): int
    {
        $db = DB::conn();
        $st = $db->prepare("
            INSERT INTO owner_transfers (building_id, transfer_date, amount, note, created_at)
            VALUES (:bid, :d, :a, :n, NOW())
        ");
        $st->execute([
            ':bid' => $buildingId,
            ':d'   => $date,
            ':a'   => $amount,
            ':n'   => $note,
        ]);
        return (int)$db->lastInsertId();
    }

    public static function listByBuilding(int $buildingId, string $from, string $to): array
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT *
            FROM owner_transfers
            WHERE building_id = :bid
              AND DATE(transfer_date) BETWEEN :from AND :to
            ORDER BY transfer_date DESC, id DESC
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        return $st->fetchAll() ?: [];
    }

    public static function sumByBuilding(int $buildingId, string $from, string $to): float
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT COALESCE(SUM(amount),0) AS s
            FROM owner_transfers
            WHERE building_id = :bid
              AND DATE(transfer_date) BETWEEN :from AND :to
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        $r = $st->fetch();
        return (float)($r['s'] ?? 0);
    }

    // مجموع التحويلات حتى تاريخ معيّن (لحساب الرصيد المتبقي بالمكتب)
    public static function sumUntil(int $buildingId, string $toDate): float
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT COALESCE(SUM(amount),0) AS s
            FROM owner_transfers
            WHERE building_id = :bid
              AND DATE(transfer_date) <= :to
        ");
        $st->execute([':bid'=>$buildingId, ':to'=>$toDate]);
        $r = $st->fetch();
        return (float)($r['s'] ?? 0);
    }
    public static function delete(int $id): void
    {
        $db = DB::conn();
        $st = $db->prepare("DELETE FROM owner_transfers WHERE id = :id");
        $st->execute([':id' => $id]);
    }

    public static function deleteRange(int $buildingId, string $from, string $to): int
    {
        $db = DB::conn();
        $st = $db->prepare("
            DELETE FROM owner_transfers
            WHERE building_id = :bid
              AND DATE(transfer_date) BETWEEN :from AND :to
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        return (int)$st->rowCount();
    }
}
