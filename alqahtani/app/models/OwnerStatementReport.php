<?php
// app/models/OwnerStatementReport.php
// تقرير كشف حساب المالك للعمارة (مع حالة التحويل لكل دفعة مكتب)

class OwnerStatementReport
{
    public function hasTransferAllocations(): bool
    {
        $db = DB::conn();
        try {
            $st = $db->query("SHOW TABLES LIKE 'owner_transfer_allocations'");
            return (bool)($st && $st->fetch());
        } catch (Throwable $e) {
            return false;
        }
    }

    private function transferredByPaymentUntil(int $buildingId, string $toDate): array
    {
        if (!$this->hasTransferAllocations()) {
            return [];
        }

        $db = DB::conn();
        $st = $db->prepare("
            SELECT ota.payment_id, COALESCE(SUM(ota.allocated_amount),0) AS transferred_amount
            FROM owner_transfer_allocations ota
            JOIN owner_transfers ot ON ot.id = ota.transfer_id
            WHERE ot.building_id = :bid
              AND DATE(ot.transfer_date) <= :to
            GROUP BY ota.payment_id
        ");
        $st->execute([':bid' => $buildingId, ':to' => $toDate]);

        $rows = $st->fetchAll() ?: [];
        $out = [];
        foreach ($rows as $r) {
            $out[(int)$r['payment_id']] = (float)$r['transferred_amount'];
        }
        return $out;
    }

    public function officePayments(int $buildingId, string $from, string $to, ?int $unitId = null): array
    {
        $db = DB::conn();

        $unitFilter = "";
        $params = [':bid' => $buildingId, ':from' => $from, ':to' => $to];
        if ($unitId) {
            $unitFilter = " AND u.id = :uid ";
            $params[':uid'] = $unitId;
        }

        $st = $db->prepare("
            SELECT
                p.id AS payment_id,
                p.payment_date,
                p.amount AS payment_amount,
                p.method,
                p.received_by,
                p.notes,
                o.id AS occupancy_id,
                t.full_name AS tenant_name,
                u.id AS unit_id,
                u.unit_no,
                COALESCE(SUM(pa.allocated_amount),0) AS allocated_total
            FROM payments p
            JOIN occupancies o ON o.id = p.occupancy_id
            JOIN units u ON u.id = o.unit_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            LEFT JOIN payment_allocations pa ON pa.payment_id = p.id
            WHERE u.building_id = :bid
              AND p.received_by = 'office'
              AND DATE(p.payment_date) BETWEEN :from AND :to
              {$unitFilter}
            GROUP BY p.id
            ORDER BY p.payment_date DESC, p.id DESC
        ");
        $st->execute($params);

        $rows = $st->fetchAll() ?: [];
        $transferredMap = $this->transferredByPaymentUntil($buildingId, $to);

        foreach ($rows as &$r) {
            $pid = (int)$r['payment_id'];
            $allocated = (float)$r['allocated_total'];
            $basis = $allocated > 0 ? $allocated : (float)$r['payment_amount'];

            $transferred = (float)($transferredMap[$pid] ?? 0.0);
            $transferred = min($transferred, $basis);

            $r['basis_amount'] = $basis;
            $r['transferred_amount'] = $transferred;
            $r['outstanding_amount'] = max($basis - $transferred, 0);

            if (!$this->hasTransferAllocations()) {
                $r['transfer_status'] = 'غير محول';
                $r['transfer_badge'] = 'secondary';
            } else {
                if ($basis > 0 && $transferred >= $basis) {
                    $r['transfer_status'] = 'محول';
                    $r['transfer_badge'] = 'success';
                } elseif ($transferred > 0) {
                    $r['transfer_status'] = 'محول جزئي';
                    $r['transfer_badge'] = 'warning';
                } else {
                    $r['transfer_status'] = 'غير محول';
                    $r['transfer_badge'] = 'danger';
                }
            }
        }
        unset($r);

        return $rows;
    }

    public function ownerPayments(int $buildingId, string $from, string $to, ?int $unitId = null): array
    {
        $db = DB::conn();

        $unitFilter = "";
        $params = [':bid' => $buildingId, ':from' => $from, ':to' => $to];
        if ($unitId) {
            $unitFilter = " AND u.id = :uid ";
            $params[':uid'] = $unitId;
        }

        $st = $db->prepare("
            SELECT
                p.id AS payment_id,
                p.payment_date,
                p.amount AS payment_amount,
                p.method,
                p.received_by,
                p.notes,
                o.id AS occupancy_id,
                t.full_name AS tenant_name,
                u.id AS unit_id,
                u.unit_no
            FROM payments p
            JOIN occupancies o ON o.id = p.occupancy_id
            JOIN units u ON u.id = o.unit_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            WHERE u.building_id = :bid
              AND p.received_by = 'owner'
              AND DATE(p.payment_date) BETWEEN :from AND :to
              {$unitFilter}
            ORDER BY p.payment_date DESC, p.id DESC
        ");
        $st->execute($params);
        return $st->fetchAll() ?: [];
    }

    public function ownerTransfers(int $buildingId, string $from, string $to): array
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT id, transfer_date, amount, method, note
            FROM owner_transfers
            WHERE building_id = :bid
              AND DATE(transfer_date) BETWEEN :from AND :to
            ORDER BY transfer_date DESC, id DESC
        ");
        $st->execute([':bid' => $buildingId, ':from' => $from, ':to' => $to]);
        return $st->fetchAll() ?: [];
    }

    public function expenses(int $buildingId, string $from, string $to, ?int $unitId = null): array
    {
        $db = DB::conn();

        $unitFilter = "";
        $params = [':bid' => $buildingId, ':from' => $from, ':to' => $to];
        if ($unitId) {
            $unitFilter = " AND e.unit_id = :uid ";
            $params[':uid'] = $unitId;
        }

        $st = $db->prepare("
            SELECT e.expense_date, e.amount, e.paid_by, e.description, e.unit_id
            FROM expenses e
            WHERE e.building_id = :bid
              AND DATE(e.expense_date) BETWEEN :from AND :to
              {$unitFilter}
            ORDER BY e.expense_date DESC
        ");
        $st->execute($params);
        return $st->fetchAll() ?: [];
    }

    public function totals(int $buildingId, string $from, string $to, ?int $unitId = null): array
    {
        $building = Building::find($buildingId);
        $cr = (float)($building['commission_rate'] ?? 0);

        $officeRows = $this->officePayments($buildingId, $from, $to, $unitId);
        $ownerRows  = $this->ownerPayments($buildingId, $from, $to, $unitId);
        $expenses   = $this->expenses($buildingId, $from, $to, $unitId);

        $officeIncome = 0.0;
        $officeTransferred = 0.0;
        foreach ($officeRows as $r) {
            $officeIncome += (float)($r['basis_amount'] ?? 0);
            $officeTransferred += (float)($r['transferred_amount'] ?? 0);
        }

        $ownerDirect = 0.0;
        foreach ($ownerRows as $r) {
            $ownerDirect += (float)($r['payment_amount'] ?? 0);
        }

        $expensesTotal = 0.0;
        foreach ($expenses as $e) {
            $expensesTotal += (float)($e['amount'] ?? 0);
        }

        $grossIncome = $officeIncome + $ownerDirect;
        $commission = ($grossIncome * $cr) / 100.0;

        $outstandingAtOffice = max($officeIncome - $officeTransferred, 0);

        // صافي المالك = (دخل مباشر للمالك) + (المبالغ عند المكتب غير محولة) - العمولة - المصاريف
        $ownerNet = ($ownerDirect + $outstandingAtOffice) - $commission - $expensesTotal;

        return [
            'gross_income' => $grossIncome,
            'commission' => $commission,
            'expenses' => $expensesTotal,
            'owner_direct' => $ownerDirect,
            'office_income' => $officeIncome,
            'office_transferred' => $officeTransferred,
            'office_outstanding' => $outstandingAtOffice,
            'owner_net' => $ownerNet,
            'commission_rate' => $cr,
        ];
    }
}
