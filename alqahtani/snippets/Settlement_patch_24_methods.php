<?php
// snippets/Settlement_patch_24_methods.php
// Patch 24 methods to COPY into your existing app/models/Settlement.php داخل class Settlement

// مجموع مبالغ سداد المستأجر التي استلمها المكتب خلال فترة (received_by='office')
public static function officeReceivedInPeriod(int $buildingId, string $from, string $to): float
{
    $db = DB::conn();
    $st = $db->prepare("
        SELECT COALESCE(SUM(p.amount),0) AS s
        FROM payments p
        JOIN payment_allocations a ON a.payment_id = p.id
        JOIN installments i ON i.id = a.installment_id
        JOIN occupancies o ON o.id = i.occupancy_id
        JOIN units u ON u.id = o.unit_id
        WHERE u.building_id = :bid
          AND p.received_by = 'office'
          AND DATE(p.paid_at) BETWEEN :from AND :to
    ");
    $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
    $r = $st->fetch();
    return (float)($r['s'] ?? 0);
}

// مجموع مبالغ المكتب المستلمة حتى تاريخ (<= to) لتحديد الرصيد غير المحوّل
public static function officeReceivedUntil(int $buildingId, string $to): float
{
    $db = DB::conn();
    $st = $db->prepare("
        SELECT COALESCE(SUM(p.amount),0) AS s
        FROM payments p
        JOIN payment_allocations a ON a.payment_id = p.id
        JOIN installments i ON i.id = a.installment_id
        JOIN occupancies o ON o.id = i.occupancy_id
        JOIN units u ON u.id = o.unit_id
        WHERE u.building_id = :bid
          AND p.received_by = 'office'
          AND DATE(p.paid_at) <= :to
    ");
    $st->execute([':bid'=>$buildingId, ':to'=>$to]);
    $r = $st->fetch();
    return (float)($r['s'] ?? 0);
}

// صافي ربح المالك للفترة = إيجارات وصلت للمالك مباشرة خلال الفترة + رصيد المكتب غير المحوّل حتى نهاية الفترة
// التحويلات قبل التسوية تُؤخذ بالحسبان تلقائياً لأنها تقلل الرصيد المتبقي حتى تاريخ to.
public static function ownerNetProfit(int $buildingId, string $from, string $to): array
{
    // 1) الإيجارات التي وصلت للمالك مباشرة خلال الفترة (received_by='owner')
    $db = DB::conn();
    $st = $db->prepare("
        SELECT COALESCE(SUM(p.amount),0) AS s
        FROM payments p
        JOIN payment_allocations a ON a.payment_id = p.id
        JOIN installments i ON i.id = a.installment_id
        JOIN occupancies o ON o.id = i.occupancy_id
        JOIN units u ON u.id = o.unit_id
        WHERE u.building_id = :bid
          AND p.received_by = 'owner'
          AND DATE(p.paid_at) BETWEEN :from AND :to
    ");
    $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
    $r = $st->fetch();
    $paidToOwner = (float)($r['s'] ?? 0);

    // 2) رصيد المكتب غير المحوّل حتى نهاية الفترة
    if (!class_exists('OwnerTransfer')) {
        $p = __DIR__ . '/OwnerTransfer.php';
        if (file_exists($p)) require_once $p;
    }
    $officeReceivedUntil = self::officeReceivedUntil($buildingId, $to);
    $officeTransferredUntil = OwnerTransfer::sumUntil($buildingId, $to);
    $officeOutstanding = max(0, $officeReceivedUntil - $officeTransferredUntil);

    return [
        'paid_to_owner' => $paidToOwner,
        'office_received_until' => $officeReceivedUntil,
        'office_transferred_until' => $officeTransferredUntil,
        'office_outstanding' => $officeOutstanding,
        'owner_net_profit' => $paidToOwner + $officeOutstanding,
    ];
}
