<?php
// app/models/Payment.php
// Patch: توحيد أعمدة الدفع (payment_date / notes) + دعم توزيع تحويلات المالك على دفعات المكتب

class Payment
{
    /**
     * آخر تخصيص دفعة لقسط محدد (مفيد لسند القبض).
     */
    public static function lastAllocationForInstallment(int $installmentId): ?array
    {
        $db = DB::conn();
        $st = $db->prepare(
            "SELECT
                pa.id AS allocation_id,
                pa.allocated_amount,
                pa.created_at AS allocation_date,
                p.id AS payment_id,
                DATE(p.payment_date) AS payment_date,
                p.method,
                p.received_by,
                p.receiver_party,
                p.notes
            FROM payment_allocations pa
            JOIN payments p ON p.id = pa.payment_id
            WHERE pa.installment_id = :iid
            ORDER BY pa.created_at DESC, pa.id DESC
            LIMIT 1"
        );
        $st->execute([':iid' => $installmentId]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /**
     * دفعات المكتب التفصيلية (سطر لكل تخصيص Allocation على قسط).
     *
     * @return array<int, array<string,mixed>>
     */
    public static function officeAllocationsForBuilding(int $buildingId, string $from, string $to): array
    {
        $db = DB::conn();

        $st = $db->prepare(
            "SELECT
                p.id AS payment_id,
                DATE(p.payment_date) AS paid_date,
                p.payment_date,
                p.method,
                p.amount AS payment_amount,
                p.received_by,
                p.notes AS note,
                pa.id AS allocation_id,
                pa.installment_id,
                pa.allocated_amount,
                i.installment_no,
                i.due_date,
                i.amount AS installment_amount,
                o.id AS occupancy_id,
                u.id AS unit_id,
                u.unit_no,
                b.name AS building_name,
                ow.full_name AS owner_name,
                t.full_name AS tenant_name,
                t.phone AS tenant_phone
            FROM payments p
            JOIN payment_allocations pa ON pa.payment_id = p.id
            JOIN installments i ON i.id = pa.installment_id
            JOIN occupancies o ON o.id = i.occupancy_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            LEFT JOIN owners ow ON ow.id = b.owner_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            WHERE b.id = :bid
              AND p.received_by = 'office'
              AND DATE(p.payment_date) BETWEEN :from AND :to
            ORDER BY p.payment_date DESC, p.id DESC, pa.id DESC"
        );
        $st->execute([':bid' => $buildingId, ':from' => $from, ':to' => $to]);
        $rows = $st->fetchAll() ?: [];

        // إضافة حالة التحويل على مستوى الدفعة (محول/جزئي/غير محول)
        $paymentTotals = self::officePaymentTotalsUpTo($buildingId, $to);
        $transferredByPayment = [];
        if (class_exists('OwnerTransferAllocation') && OwnerTransferAllocation::tableExists()) {
            $transferredByPayment = OwnerTransferAllocation::sumsByPaymentForBuilding($buildingId, $to);
        }

        foreach ($rows as &$r) {
            $pid = (int)($r['payment_id'] ?? 0);
            $total = (float)($paymentTotals[$pid]['total_amount'] ?? 0);
            $trans = (float)($transferredByPayment[$pid] ?? 0);
            $r['payment_total'] = $total;
            $r['transferred_amount'] = $trans;
            if ($total <= 0) {
                $r['transfer_status'] = 'unknown';
            } elseif ($trans >= $total - 0.0001) {
                $r['transfer_status'] = 'transferred';
            } elseif ($trans > 0.0001) {
                $r['transfer_status'] = 'partial';
            } else {
                $r['transfer_status'] = 'not_transferred';
            }
        }
        unset($r);

        return $rows;
    }

    /**
     * إرجاع إجمالي كل دفعة مكتب حتى تاريخ معيّن (مهم للتوزيع).
     *
     * @return array<int, array{payment_id:int,payment_date:string,total_amount:float}>
     */
    public static function officePaymentTotalsUpTo(int $buildingId, string $toDate): array
    {
        $db = DB::conn();

        $st = $db->prepare(
            "SELECT
                p.id AS payment_id,
                DATE(p.payment_date) AS payment_date,
                COALESCE(SUM(pa.allocated_amount), 0) AS total_amount
            FROM payments p
            LEFT JOIN payment_allocations pa ON pa.payment_id = p.id
            JOIN occupancies o ON o.id = p.occupancy_id
            JOIN units u ON u.id = o.unit_id
            WHERE u.building_id = :bid
              AND p.received_by = 'office'
              AND DATE(p.payment_date) <= :to
            GROUP BY p.id
            ORDER BY p.payment_date ASC, p.id ASC"
        );
        $st->execute([':bid' => $buildingId, ':to' => $toDate]);
        $rows = $st->fetchAll() ?: [];

        $out = [];
        foreach ($rows as $r) {
            $pid = (int)$r['payment_id'];
            $out[$pid] = [
                'payment_id' => $pid,
                'payment_date' => (string)($r['payment_date'] ?? ''),
                'total_amount' => (float)($r['total_amount'] ?? 0),
            ];
        }
        return $out;
    }
}
