<?php
// app/models/Occupancy.php

require_once BASE_PATH . '/app/models/Unit.php';

class Occupancy
{
    /** جلب العقد مع تفاصيل (مالك/عمارة/شقة/مستأجر) */
    public static function findWithContext(int $occupancyId): ?array
    {
        $db = DB::conn();

        $sql = "
            SELECT
              o.id AS occupancy_id,
              o.official_contract_no,
              o.start_date,
              o.end_date,
              o.rent_amount,
              o.status AS occupancy_status,

              t.id AS tenant_id,
              t.full_name AS tenant_name,
              t.phone AS tenant_phone,

              u.id AS unit_id,
              u.unit_no,
              u.floor,
              u.unit_type,

              b.id AS building_id,
              b.name AS building_name,
              b.address AS building_address,
              b.commission_rate,

              ow.id AS owner_id,
              ow.full_name AS owner_name,
              ow.phone AS owner_phone
            FROM occupancies o
            JOIN tenants t ON t.id = o.tenant_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            JOIN owners ow ON ow.id = b.owner_id
            WHERE o.id = :id
            LIMIT 1
        ";

        $st = $db->prepare($sql);
        $st->execute([':id' => $occupancyId]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /** قائمة الأقساط مع الحالة/المدفوع/المتبقي (من الـ View) */
    public static function listInstallments(int $occupancyId): array
    {
        $db = DB::conn();
        $sql = "
            SELECT
              vis.installment_id,
              vis.installment_no,
              vis.due_date,
              vis.amount,
              vis.paid_amount,
              vis.remaining_amount,
              vis.status_code
            FROM v_installment_status vis
            WHERE vis.occupancy_id = :oid
            ORDER BY vis.installment_no ASC
        ";
        $st = $db->prepare($sql);
        $st->execute([':oid' => $occupancyId]);
        return $st->fetchAll();
    }


    /** عقود قريبة من الانتهاء خلال N يوم (نشطة فقط) */
    public static function expiring(int $days = 30): array
    {
        $days = max(1, min(365, (int)$days));
        $db = DB::conn();
        $sql = "
            SELECT
              o.id AS occupancy_id,
              o.official_contract_no,
              o.start_date,
              o.end_date,
              o.status AS occupancy_status,
              t.full_name AS tenant_name,
              t.phone AS tenant_phone,
              u.unit_no,
              b.name AS building_name,
              ow.full_name AS owner_name
            FROM occupancies o
            JOIN tenants t ON t.id = o.tenant_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            JOIN owners ow ON ow.id = b.owner_id
            WHERE o.status = 'active'
              AND o.end_date IS NOT NULL
              AND o.end_date >= CURDATE()
              AND o.end_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
            ORDER BY o.end_date ASC
        ";
        $st = $db->prepare($sql);
        $st->bindValue(':days', $days, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll() ?: [];
    }

    /**
     * كشف حساب العقد (Ledger):
     * - القسط = مدين (على المستأجر)
     * - التخصيص (allocation) = دائن (سداد)
     *
     * الرصيد = مجموع المدين - مجموع الدائن
     */
    public static function ledger(int $occupancyId): array
    {
        $db = DB::conn();

        // 1) الأقساط (مدين)
        $stIns = $db->prepare("
            SELECT id AS installment_id, installment_no, due_date, amount
            FROM installments
            WHERE occupancy_id = :oid
            ORDER BY due_date ASC, installment_no ASC
        ");
        $stIns->execute([':oid' => $occupancyId]);
        $installments = $stIns->fetchAll() ?: [];

        // 2) التخصيصات (سداد/دائن) مع معلومات الدفعة
        $stAlloc = $db->prepare("
            SELECT
              pa.id AS allocation_id,
              pa.installment_id,
              pa.allocated_amount,
              pa.created_at AS allocation_created_at,
              p.id AS payment_id,
              p.payment_date,
              p.amount AS payment_amount,
              p.method,
              p.received_by,
              p.receiver_party,
              p.notes,
              i.installment_no
            FROM payment_allocations pa
            JOIN payments p ON p.id = pa.payment_id
            JOIN installments i ON i.id = pa.installment_id
            WHERE i.occupancy_id = :oid
            ORDER BY p.payment_date ASC, pa.id ASC
        ");
        $stAlloc->execute([':oid' => $occupancyId]);
        $allocations = $stAlloc->fetchAll() ?: [];

        $rows = [];

        foreach ($installments as $ins) {
            $rows[] = [
                'date' => $ins['due_date'],
                'type' => 'قسط',
                'description' => 'إثبات قسط رقم ' . (int)$ins['installment_no'],
                'debit' => (float)$ins['amount'],
                'credit' => 0.0,
                'installment_no' => (int)$ins['installment_no'],
                'installment_id' => (int)$ins['installment_id'],
                'payment_id' => null,
                'method' => null,
                'received_by' => null,
                'receiver_party' => null,
                'notes' => null,
            ];
        }

        foreach ($allocations as $a) {
            $paidBy = '';
            if (!empty($a['received_by'])) {
                $paidBy = ($a['received_by'] === 'office') ? 'المكتب' : (($a['received_by'] === 'owner') ? 'المالك' : $a['received_by']);
            }
            $party = trim((string)($a['receiver_party'] ?? ''));
            $who = trim($paidBy . ($party !== '' ? ' - ' . $party : ''));

            $desc = 'سداد على القسط رقم ' . (int)$a['installment_no'] . ' (دفعة #' . (int)$a['payment_id'] . ')';
            if ($who !== '') {
                $desc .= ' — مستلم: ' . $who;
            }

            $rows[] = [
                'date' => $a['payment_date'] ?: substr((string)$a['allocation_created_at'], 0, 10),
                'type' => 'سداد',
                'description' => $desc,
                'debit' => 0.0,
                'credit' => (float)$a['allocated_amount'],
                'installment_no' => (int)$a['installment_no'],
                'installment_id' => (int)$a['installment_id'],
                'payment_id' => (int)$a['payment_id'],
                'method' => $a['method'] ?? null,
                'received_by' => $a['received_by'] ?? null,
                'receiver_party' => $a['receiver_party'] ?? null,
                'notes' => $a['notes'] ?? null,
            ];
        }

        // ترتيب زمني موحد
        usort($rows, function ($x, $y) {
            $dx = $x['date'] ?? '';
            $dy = $y['date'] ?? '';
            if ($dx === $dy) {
                // ضع الأقساط قبل السداد في نفس اليوم
                if (($x['type'] ?? '') !== ($y['type'] ?? '')) {
                    return ($x['type'] === 'قسط') ? -1 : 1;
                }
                return 0;
            }
            return strcmp($dx, $dy);
        });

        // رصيد تراكمي
        $balance = 0.0;
        foreach ($rows as &$r) {
            $balance += (float)$r['debit'];
            $balance -= (float)$r['credit'];
            $r['balance'] = $balance;
        }
        unset($r);

        return $rows;
    }

    /** إنشاء عقد + توليد أقساط (شهري) + تحويل الشقة إلى مؤجرة */
    public static function createWithInstallments(array $d): int
    {
        $db = DB::conn();
        $db->beginTransaction();

        try {
            $st = $db->prepare("
                INSERT INTO occupancies (unit_id, tenant_id, official_contract_no, start_date, end_date, rent_amount, status)
                VALUES (:uid,:tid,:no,:sd,:ed,:rent,'active')
            ");
            $st->execute([
                ':uid' => (int)$d['unit_id'],
                ':tid' => (int)$d['tenant_id'],
                ':no'  => $d['official_contract_no'] ?? null,
                ':sd'  => $d['start_date'],
                ':ed'  => $d['end_date'] ?? null,
                ':rent'=> (float)$d['rent_amount'],
            ]);
            $occId = (int)$db->lastInsertId();

            $count = (int)$d['installments_count'];
            $firstDue = new DateTime($d['first_due_date']);
            $amount = (float)$d['installment_amount'];

            $stIns = $db->prepare("
                INSERT INTO installments (occupancy_id, installment_no, due_date, amount)
                VALUES (:oid,:no,:dd,:amt)
            ");

            for ($n = 1; $n <= $count; $n++) {
                $due = (clone $firstDue)->modify('+' . ($n - 1) . ' month')->format('Y-m-d');
                $stIns->execute([
                    ':oid' => $occId,
                    ':no' => $n,
                    ':dd' => $due,
                    ':amt' => $amount,
                ]);
            }

            Unit::setStatus((int)$d['unit_id'], 'occupied');

            $db->commit();
            return $occId;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }
    /** جلب العقد عبر توكن المستأجر (tenant_token) مع نفس سياق findWithContext */
    public static function findByTenantToken(string $token): ?array
    {
        $db = DB::conn();
        $sql = "
            SELECT
              o.id AS occupancy_id,
              o.official_contract_no,
              o.start_date,
              o.end_date,
              o.rent_amount,
              o.status AS occupancy_status,
              o.tenant_token,

              t.id AS tenant_id,
              t.full_name AS tenant_name,
              t.phone AS tenant_phone,

              u.id AS unit_id,
              u.unit_no,
              u.floor,
              u.unit_type,

              b.id AS building_id,
              b.name AS building_name,
              b.address AS building_address,
              b.commission_rate,

              ow.id AS owner_id,
              ow.full_name AS owner_name,
              ow.phone AS owner_phone
            FROM occupancies o
            JOIN tenants t ON t.id = o.tenant_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            JOIN owners ow ON ow.id = b.owner_id
            WHERE o.tenant_token = :t
            LIMIT 1
        ";
        $st = $db->prepare($sql);
        $st->execute([':t' => $token]);
        $row = $st->fetch();
        return $row ?: null;
    }

    /** تحديث/تجديد توكن المستأجر (tenant_token) */
    public static function updateTenantToken(int $occupancyId, string $token): void
    {
        $db = DB::conn();
        $st = $db->prepare("UPDATE occupancies SET tenant_token = :t WHERE id = :id");
        $st->execute([':t' => $token, ':id' => $occupancyId]);
    }

}
