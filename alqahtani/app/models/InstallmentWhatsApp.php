<?php
// app/models/InstallmentWhatsApp.php
// Patch: زر واتساب للتذكير/التأخير لكل قسط (بدون الاعتماد على أعمدة غير موجودة)
// ملاحظة: جدول installments عندنا لا يحتوي paid_amount/status لذلك نحسبها من payment_allocations.

class InstallmentWhatsApp
{
    public static function details(int $installmentId): ?array
    {
        $db = DB::conn();

        $st = $db->prepare("
            SELECT
                i.id AS installment_id,
                i.installment_no,
                i.due_date,
                i.amount,
                COALESCE(SUM(a.allocated_amount),0) AS paid_amount,
                o.id AS occupancy_id,
                t.full_name AS tenant_name,
                t.phone AS tenant_phone,
                ow.full_name AS owner_name,
                b.name AS building_name,
                u.unit_no
            FROM installments i
            JOIN occupancies o ON o.id = i.occupancy_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            JOIN owners ow ON ow.id = b.owner_id
            LEFT JOIN tenants t ON t.id = o.tenant_id
            LEFT JOIN payment_allocations a ON a.installment_id = i.id
            WHERE i.id = :id
            GROUP BY i.id
            LIMIT 1
        ");
        $st->execute([':id' => $installmentId]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function message(array $d, string $mode): string
    {
        $tenant   = $d['tenant_name'] ?: 'المستأجر';
        $owner    = $d['owner_name'] ?: 'المالك';
        $building = $d['building_name'] ?: 'العمارة';
        $unit     = $d['unit_no'] ? ("شقة " . $d['unit_no']) : 'الشقة';

        $due      = $d['due_date'] ?: '';
        $amount   = (float)($d['amount'] ?? 0);
        $paid     = (float)($d['paid_amount'] ?? 0);
        $remain   = max(0, $amount - $paid);

        $no       = (int)($d['installment_no'] ?? 0);
        $amountTxt = number_format($amount, 2);
        $remainTxt = number_format($remain, 2);

        if ($mode === 'overdue') {
            return "تنبيه تأخير سداد قسط إيجار رقم ($no)\n"
                 . "المستأجر: $tenant\n"
                 . "المالك: $owner\n"
                 . "العقار: $building - $unit\n"
                 . "تاريخ الاستحقاق: $due\n"
                 . "المبلغ: $amountTxt\n"
                 . "المتبقي: $remainTxt\n"
                 . "نرجو السداد في أسرع وقت. شكرًا لكم.";
        }

        // reminder
        return "تذكير بموعد سداد قسط إيجار رقم ($no)\n"
             . "المستأجر: $tenant\n"
             . "المالك: $owner\n"
             . "العقار: $building - $unit\n"
             . "تاريخ الاستحقاق: $due\n"
             . "المبلغ: $amountTxt\n"
             . "المتبقي: $remainTxt\n"
             . "شاكرين تعاونكم.";
    }
}
