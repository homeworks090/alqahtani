<?php
// app/models/PaymentAllocation.php
// Patch 18: توزيع دفعة على قسط واحد (يدعم الجزئي)

class PaymentAllocation
{
    public static function allocateToInstallment(int $paymentId, int $installmentId, float $amount): int
    {
        $db = DB::conn();
        $st = $db->prepare("
            INSERT INTO payment_allocations (payment_id, installment_id, allocated_amount)
            VALUES (:pid, :iid, :amt)
        ");
        $st->execute([':pid'=>$paymentId, ':iid'=>$installmentId, ':amt'=>$amount]);
        return (int)$db->lastInsertId();
    }
}
