<?php
// app/models/Installment.php
// Patch 21: جلب بيانات القسط + حساب المدفوع والمتبقي

class Installment
{
    public static function findWithTotals(int $installmentId): ?array
    {
        $db = DB::conn();
        $sql = "
            SELECT
              i.*,
              COALESCE(SUM(a.allocated_amount),0) AS paid_amount,
              (i.amount - COALESCE(SUM(a.allocated_amount),0)) AS remaining_amount
            FROM installments i
            LEFT JOIN payment_allocations a ON a.installment_id = i.id
            WHERE i.id = :id
            GROUP BY i.id
            LIMIT 1
        ";
        $st = $db->prepare($sql);
        $st->execute([':id' => $installmentId]);
        $row = $st->fetch();
        return $row ?: null;
    }
}
