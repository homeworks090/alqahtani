<?php
// snippets/Patch27_Payment_method_only.php
// إذا عندك app/models/Payment.php موجود ومختلف، انسخ الدالة التالية داخل class Payment:

public static function officeAllocationsForBuilding(int $buildingId, string $from, string $to): array
{
    $db = DB::conn();
    $st = $db->prepare("
        SELECT
            p.id AS payment_id,
            DATE(p.paid_at) AS paid_date,
            p.paid_at,
            p.method,
            p.amount AS payment_amount,
            p.received_by,
            p.note,
            a.id AS allocation_id,
            a.installment_id,
            a.allocated_amount,
            i.occupancy_id,
            i.due_date,
            i.amount AS installment_amount,
            i.paid_amount AS installment_paid,
            i.status AS installment_status,
            u.unit_no,
            b.name AS building_name,
            t.full_name AS tenant_name,
            t.phone AS tenant_phone
        FROM payments p
        JOIN payment_allocations a ON a.payment_id = p.id
        JOIN installments i ON i.id = a.installment_id
        JOIN occupancies o ON o.id = i.occupancy_id
        JOIN units u ON u.id = o.unit_id
        JOIN buildings b ON b.id = u.building_id
        LEFT JOIN tenants t ON t.id = o.tenant_id
        WHERE b.id = :bid
          AND p.received_by = 'office'
          AND DATE(p.paid_at) BETWEEN :from AND :to
        ORDER BY p.paid_at DESC, p.id DESC, a.id DESC
    ");
    $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
    return $st->fetchAll() ?: [];
}
