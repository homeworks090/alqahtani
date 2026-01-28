<?php
// app/controllers/ReceiptsController.php
// Patch: السند يعتمد على allocation + يجلب بيانات المكتب من الإعدادات

class ReceiptsController extends Controller
{
    private function ensureModelsLoaded(): void
    {
        foreach (['Payment','Installment','Occupancy','Unit','Building','Owner','Tenant','OfficeSettings'] as $m) {
            if (!class_exists($m)) {
                $p = __DIR__ . '/../models/' . $m . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    public function installment(): void
    {
        $this->ensureModelsLoaded();

        $installmentId = (int)($_GET['installment_id'] ?? 0);
        if ($installmentId <= 0) {
            echo "رقم القسط غير صحيح";
            return;
        }

        $inst = Installment::findWithTotals($installmentId);
        if (!$inst) {
            echo "القسط غير موجود";
            return;
        }

        $occ = Occupancy::findWithContext((int)$inst['occupancy_id']);

        // آخر تخصيص (Allocation) لهذا القسط — الصحيح محاسبيًا
        if (method_exists('Payment', 'lastAllocationForInstallment')) {
            $allocation = Payment::lastAllocationForInstallment($installmentId);
        } elseif (method_exists('Payment', 'lastPaymentForInstallment')) {
            // توافق خلفي في حال لم تُطبق تحديثات Payment بعد
            $allocation = Payment::lastPaymentForInstallment($installmentId);
        } else {
            $allocation = null;
        }

        $office = class_exists('OfficeSettings') ? OfficeSettings::get() : [];

        $this->view('receipts/installment', compact('occ','inst','allocation','office'));
    }
}
