<?php
// app/models/DashboardStats.php
// Patch: لوحة تنبيهات (Dashboard) - أقساط متأخرة/مستحقة اليوم + أموال مكتب غير محولة + تحويلات تحتاج توزيع
// ملاحظة: الحسابات مبنية على payment_allocations (دفتر الحسابات الموحد)

class DashboardStats
{
    private static function tableExists(string $table): bool
    {
        $db = DB::conn();
        try {
            $st = $db->prepare("SHOW TABLES LIKE :t");
            $st->execute([':t' => $table]);
            $row = $st->fetch();
            return !empty($row);
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * @return array{count:int,rows:array<int,array<string,mixed>>}
     */
    public static function overdueInstallments(int $limit = 10): array
    {
        $db = DB::conn();

        $st = $db->query("
            SELECT COUNT(*) AS c FROM (
                SELECT i.id
                FROM installments i
                LEFT JOIN payment_allocations pa ON pa.installment_id = i.id
                WHERE DATE(i.due_date) < CURDATE()
                GROUP BY i.id, i.amount
                HAVING (i.amount - COALESCE(SUM(pa.allocated_amount),0)) > 0.009
            ) x
        ");
        $count = (int)(($st->fetch()['c'] ?? 0));

        $st2 = $db->prepare("
            SELECT
                i.id AS installment_id,
                i.installment_no,
                i.due_date,
                i.amount AS installment_amount,
                COALESCE(SUM(pa.allocated_amount),0) AS paid_amount,
                (i.amount - COALESCE(SUM(pa.allocated_amount),0)) AS remaining_amount,
                o.id AS occupancy_id,
                u.unit_no,
                b.id AS building_id,
                b.name AS building_name,
                ow.full_name AS owner_name,
                t.full_name AS tenant_name,
                t.phone AS tenant_phone
            FROM installments i
            JOIN occupancies o ON o.id = i.occupancy_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            LEFT JOIN owners ow ON ow.id = b.owner_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            LEFT JOIN payment_allocations pa ON pa.installment_id = i.id
            WHERE DATE(i.due_date) < CURDATE()
            GROUP BY i.id
            HAVING remaining_amount > 0.009
            ORDER BY i.due_date ASC, i.id ASC
            LIMIT :lim
        ");
        $st2->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st2->execute();
        $rows = $st2->fetchAll() ?: [];

        return ['count' => $count, 'rows' => $rows];
    }

    /**
     * @return array{count:int,rows:array<int,array<string,mixed>>}
     */
    public static function dueTodayInstallments(int $limit = 10): array
    {
        $db = DB::conn();

        $st = $db->query("
            SELECT COUNT(*) AS c FROM (
                SELECT i.id
                FROM installments i
                LEFT JOIN payment_allocations pa ON pa.installment_id = i.id
                WHERE DATE(i.due_date) = CURDATE()
                GROUP BY i.id, i.amount
                HAVING (i.amount - COALESCE(SUM(pa.allocated_amount),0)) > 0.009
            ) x
        ");
        $count = (int)(($st->fetch()['c'] ?? 0));

        $st2 = $db->prepare("
            SELECT
                i.id AS installment_id,
                i.installment_no,
                i.due_date,
                i.amount AS installment_amount,
                COALESCE(SUM(pa.allocated_amount),0) AS paid_amount,
                (i.amount - COALESCE(SUM(pa.allocated_amount),0)) AS remaining_amount,
                o.id AS occupancy_id,
                u.unit_no,
                b.id AS building_id,
                b.name AS building_name,
                ow.full_name AS owner_name,
                t.full_name AS tenant_name,
                t.phone AS tenant_phone
            FROM installments i
            JOIN occupancies o ON o.id = i.occupancy_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            LEFT JOIN owners ow ON ow.id = b.owner_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            LEFT JOIN payment_allocations pa ON pa.installment_id = i.id
            WHERE DATE(i.due_date) = CURDATE()
            GROUP BY i.id
            HAVING remaining_amount > 0.009
            ORDER BY i.id ASC
            LIMIT :lim
        ");
        $st2->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st2->execute();
        $rows = $st2->fetchAll() ?: [];

        return ['count' => $count, 'rows' => $rows];
    }

    /**
     * أموال عند المكتب لم تُحوّل للمالك (مجموع + قائمة).
     * يعتمد على owner_transfer_allocations إذا كانت موجودة، وإلا يعتبر كل شيء غير محوّل.
     *
     * @return array{outstanding_total:float,rows:array<int,array<string,mixed>>}
     */
    public static function officeOutstandingPayments(int $limit = 10): array
    {
        $db = DB::conn();
        $today = date('Y-m-d');

        $st = $db->prepare("
            SELECT
                p.id AS payment_id,
                DATE(p.payment_date) AS payment_date,
                p.method,
                p.amount AS payment_amount,
                p.notes AS note,
                o.id AS occupancy_id,
                u.unit_no,
                b.id AS building_id,
                b.name AS building_name,
                ow.full_name AS owner_name,
                t.full_name AS tenant_name,
                COALESCE(SUM(pa.allocated_amount),0) AS total_allocated
            FROM payments p
            JOIN occupancies o ON o.id = p.occupancy_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            LEFT JOIN owners ow ON ow.id = b.owner_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            LEFT JOIN payment_allocations pa ON pa.payment_id = p.id
            WHERE p.received_by = 'office'
              AND DATE(p.payment_date) <= :to
            GROUP BY p.id
            ORDER BY p.payment_date DESC, p.id DESC
        ");
        $st->execute([':to' => $today]);
        $rows = $st->fetchAll() ?: [];

        $transferredByPayment = [];
        if (class_exists('OwnerTransferAllocation') && self::tableExists('owner_transfer_allocations')) {
            $st2 = $db->prepare("
                SELECT ota.payment_id, COALESCE(SUM(ota.allocated_amount),0) AS transferred_amount
                FROM owner_transfer_allocations ota
                JOIN owner_transfers ot ON ot.id = ota.transfer_id
                WHERE DATE(ot.transfer_date) <= :to
                GROUP BY ota.payment_id
            ");
            $st2->execute([':to' => $today]);
            foreach (($st2->fetchAll() ?: []) as $r) {
                $transferredByPayment[(int)$r['payment_id']] = (float)$r['transferred_amount'];
            }
        }

        $out = [];
        $sumOutstanding = 0.0;

        foreach ($rows as $r) {
            $pid = (int)$r['payment_id'];
            $total = (float)($r['total_allocated'] ?? 0);
            if ($total <= 0.009) continue;

            $trans = (float)($transferredByPayment[$pid] ?? 0);
            $remaining = $total - $trans;
            if ($remaining <= 0.009) continue;

            $sumOutstanding += $remaining;
            $r['transferred_amount'] = $trans;
            $r['outstanding_amount'] = $remaining;
            $out[] = $r;
        }

        $out = array_slice($out, 0, $limit);

        return ['outstanding_total' => $sumOutstanding, 'rows' => $out];
    }

    /**
     * تحويلات تحتاج توزيع (مبلغ التحويل أكبر من مجموع التوزيع).
     * @return array{count:int,rows:array<int,array<string,mixed>>}
     */
    public static function transfersNeedingAllocation(int $limit = 10): array
    {
        $db = DB::conn();
        $hasAlloc = class_exists('OwnerTransferAllocation') && self::tableExists('owner_transfer_allocations');

        if ($hasAlloc) {
            $st = $db->query("
                SELECT COUNT(*) AS c FROM (
                    SELECT ot.id
                    FROM owner_transfers ot
                    LEFT JOIN owner_transfer_allocations ota ON ota.transfer_id = ot.id
                    GROUP BY ot.id, ot.amount
                    HAVING (ot.amount - COALESCE(SUM(ota.allocated_amount),0)) > 0.009
                ) x
            ");
            $count = (int)(($st->fetch()['c'] ?? 0));

            $st2 = $db->prepare("
                SELECT
                    ot.id AS transfer_id,
                    ot.transfer_date,
                    ot.amount AS transfer_amount,
                    ot.note,
                    b.id AS building_id,
                    b.name AS building_name,
                    ow.full_name AS owner_name,
                    COALESCE(SUM(ota.allocated_amount),0) AS allocated_amount,
                    (ot.amount - COALESCE(SUM(ota.allocated_amount),0)) AS remaining_amount
                FROM owner_transfers ot
                JOIN buildings b ON b.id = ot.building_id
                LEFT JOIN owners ow ON ow.id = b.owner_id
                LEFT JOIN owner_transfer_allocations ota ON ota.transfer_id = ot.id
                GROUP BY ot.id
                HAVING remaining_amount > 0.009
                ORDER BY ot.transfer_date DESC, ot.id DESC
                LIMIT :lim
            ");
            $st2->bindValue(':lim', $limit, PDO::PARAM_INT);
            $st2->execute();
            $rows = $st2->fetchAll() ?: [];

            return ['count' => $count, 'rows' => $rows];
        }

        // بدون جدول توزيع: نعرض آخر تحويلات فقط كتنبيه "يحتاج توزيع"
        $st = $db->query("SELECT COUNT(*) AS c FROM owner_transfers");
        $count = (int)(($st->fetch()['c'] ?? 0));

        $st2 = $db->prepare("
            SELECT
                ot.id AS transfer_id,
                ot.transfer_date,
                ot.amount AS transfer_amount,
                ot.note,
                b.id AS building_id,
                b.name AS building_name,
                ow.full_name AS owner_name,
                0 AS allocated_amount,
                ot.amount AS remaining_amount
            FROM owner_transfers ot
            JOIN buildings b ON b.id = ot.building_id
            LEFT JOIN owners ow ON ow.id = b.owner_id
            ORDER BY ot.transfer_date DESC, ot.id DESC
            LIMIT :lim
        ");
        $st2->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st2->execute();
        $rows = $st2->fetchAll() ?: [];

        return ['count' => $count, 'rows' => $rows];
    }

    /**
     * تجميع نهائي للعرض في الداشبورد.
     * @return array<string,mixed>
     */
    public static function summary(): array
    {
        $overdue = self::overdueInstallments(10);
        $today = self::dueTodayInstallments(10);
        $office = self::officeOutstandingPayments(10);
        $transfers = self::transfersNeedingAllocation(10);

        return [
            'overdue' => $overdue,
            'due_today' => $today,
            'office_outstanding' => $office,
            'transfers_need_alloc' => $transfers,
        ];
    }
}
