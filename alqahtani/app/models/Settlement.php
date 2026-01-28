<?php
// app/models/Settlement.php
// Patch 18: دعم received_by بشكل آمن حتى لو كانت بيانات قديمة

class Settlement
{
    public static function buildingSummary(int $buildingId, string $from, string $to): array
    {
        $db = DB::conn();

        // 1) معلومات العمارة + المالك
        $st = $db->prepare("
            SELECT b.*, o.full_name AS owner_name, o.phone AS owner_phone
            FROM buildings b
            JOIN owners o ON o.id = b.owner_id
            WHERE b.id = :bid
            LIMIT 1
        ");
        $st->execute([':bid'=>$buildingId]);
        $building = $st->fetch() ?: null;

        if (!$building) return ['building'=>null];

        // 2) إجمالي الإيجارات المسددة خلال الفترة (يشمل أي مستلم)
        $st = $db->prepare("
            SELECT COALESCE(SUM(a.allocated_amount),0) AS rent_total
            FROM payment_allocations a
            JOIN payments p ON p.id = a.payment_id
            JOIN installments i ON i.id = a.installment_id
            JOIN occupancies oc ON oc.id = i.occupancy_id
            JOIN units u ON u.id = oc.unit_id
            WHERE u.building_id = :bid
              AND DATE(p.payment_date) BETWEEN :from AND :to
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        $rent_total = (float)($st->fetch()['rent_total'] ?? 0);

        $commission_rate = (float)($building['commission_rate'] ?? 0);
        $commission_amount = $rent_total * ($commission_rate / 100.0);

        // 3) مصاريف دفعها المكتب (على حساب المالك) خلال الفترة
        $st = $db->prepare("
            SELECT COALESCE(SUM(e.amount),0) AS office_expenses
            FROM expenses e
            LEFT JOIN units u ON u.id = e.unit_id
            WHERE e.building_id = :bid
              AND e.paid_by = 'office'
              AND DATE(e.expense_date) BETWEEN :from AND :to
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        $office_expenses = (float)($st->fetch()['office_expenses'] ?? 0);

        // 4) صافي مستحقات المكتب = عمولة + مصاريف المكتب
        $office_due = $commission_amount + $office_expenses;

        // 5) استلمها المكتب خلال الفترة (من payments.received_by)
        $st = $db->prepare("
            SELECT COALESCE(SUM(a.allocated_amount),0) AS office_received
            FROM payment_allocations a
            JOIN payments p ON p.id = a.payment_id
            JOIN installments i ON i.id = a.installment_id
            JOIN occupancies oc ON oc.id = i.occupancy_id
            JOIN units u ON u.id = oc.unit_id
            WHERE u.building_id = :bid
              AND DATE(p.payment_date) BETWEEN :from AND :to
              AND COALESCE(p.received_by,'office') = 'office'
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        $office_received = (float)($st->fetch()['office_received'] ?? 0);

        // 6) استلمها المالك مباشرة خلال الفترة
        $st = $db->prepare("
            SELECT COALESCE(SUM(a.allocated_amount),0) AS owner_received_direct
            FROM payment_allocations a
            JOIN payments p ON p.id = a.payment_id
            JOIN installments i ON i.id = a.installment_id
            JOIN occupancies oc ON oc.id = i.occupancy_id
            JOIN units u ON u.id = oc.unit_id
            WHERE u.building_id = :bid
              AND DATE(p.payment_date) BETWEEN :from AND :to
              AND COALESCE(p.received_by,'office') = 'owner'
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        $owner_received_direct = (float)($st->fetch()['owner_received_direct'] ?? 0);

        // 7) تحويلات المكتب للمالك حتى تاريخ to
        $st = $db->prepare("
            SELECT COALESCE(SUM(t.amount),0) AS transfers_to_owner
            FROM owner_transfers t
            WHERE t.building_id = :bid
              AND DATE(t.transfer_date) <= :to
        ");
        $st->execute([':bid'=>$buildingId, ':to'=>$to]);
        $transfers_to_owner = (float)($st->fetch()['transfers_to_owner'] ?? 0);

        // 8) المحتجز للمالك = (استلمها المكتب) - (حولها المكتب للمالك)
        $office_held_for_owner = max(0.0, $office_received - $transfers_to_owner);

        // 9) صافي ربح المالك (محاسبي) = إجمالي الإيجارات + (محتجز للمالك) - (عمولة + مصاريف المكتب)
        // ملاحظة: إجمالي الإيجارات هنا يشمل المستلم من المالك مباشرة + المكتب. المحتجز يمثل جزء المكتب غير المحوّل.
        $owner_profit = ($rent_total + $office_held_for_owner) - $office_due;

        return [
            'building' => $building,
            'rent_total' => $rent_total,
            'commission_rate' => $commission_rate,
            'commission_amount' => $commission_amount,
            'office_expenses' => $office_expenses,
            'office_due' => $office_due,
            'office_received' => $office_received,
            'owner_received_direct' => $owner_received_direct,
            'transfers_to_owner' => $transfers_to_owner,
            'office_held_for_owner' => $office_held_for_owner,
            'owner_profit' => $owner_profit,
        ];
    }

    public static function buildingPaymentsDetails(int $buildingId, string $from, string $to): array
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT
                a.id AS allocation_id,
                a.installment_id,
                a.allocated_amount,
                DATE(p.payment_date) AS paid_date,
                COALESCE(p.received_by,'office') AS received_by,
                p.method,
                i.installment_no,
                i.due_date,
                u.unit_no
            FROM payment_allocations a
            JOIN payments p ON p.id = a.payment_id
            JOIN installments i ON i.id = a.installment_id
            JOIN occupancies oc ON oc.id = i.occupancy_id
            JOIN units u ON u.id = oc.unit_id
            WHERE u.building_id = :bid
              AND DATE(p.payment_date) BETWEEN :from AND :to
            ORDER BY p.payment_date DESC, a.id DESC
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        return $st->fetchAll();
    }

    public static function buildingExpensesDetails(int $buildingId, string $from, string $to): array
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT
              e.*,
              u.unit_no
            FROM expenses e
            LEFT JOIN units u ON u.id = e.unit_id
            WHERE e.building_id = :bid
              AND DATE(e.expense_date) BETWEEN :from AND :to
            ORDER BY e.expense_date DESC, e.id DESC
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        return $st->fetchAll();
    }

    public static function buildingTransfers(int $buildingId, string $to): array
    {
        $db = DB::conn();
        $st = $db->prepare("
            SELECT *
            FROM owner_transfers
            WHERE building_id = :bid
              AND DATE(transfer_date) <= :to
            ORDER BY transfer_date DESC, id DESC
        ");
        $st->execute([':bid'=>$buildingId, ':to'=>$to]);
        return $st->fetchAll();
    }
}
