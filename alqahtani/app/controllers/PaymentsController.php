<?php
// app/controllers/PaymentsController.php
// Patch 21: إصلاح create() ليتوافق مع قاعدة البيانات والموديل الجديد

class PaymentsController extends Controller
{
    private function ensureModelsLoaded(): void
    {
        foreach (['Payment','PaymentAllocation'] as $m) {
            if (!class_exists($m)) {
                $p = __DIR__ . '/../models/' . $m . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    // POST /payments/create
    public function create(): void
    {
        $this->ensureModelsLoaded();

        $installmentId = (int)($_POST['installment_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $method = trim((string)($_POST['method'] ?? 'cash'));
        $receivedBy = trim((string)($_POST['received_by'] ?? ($_POST['receiver_party'] ?? 'office')));
        $notes = trim((string)($_POST['notes'] ?? ($_POST['note'] ?? '')));

        if ($installmentId <= 0 || $amount <= 0) {
            http_response_code(400);
            echo "بيانات غير صحيحة";
            return;
        }

        try {
            $paymentId = Payment::createForInstallment($installmentId, $amount, $method, $receivedBy, $notes ?: null);
            PaymentAllocation::allocateToInstallment($paymentId, $installmentId, $amount);
            if (function_exists('log_activity')) {
                log_activity('payment_create', 'installment', $installmentId, "سداد بقيمة {$amount} ({$method})");
            }
        } catch (Throwable $e) {
            http_response_code(500);
            echo "تعذر تسجيل الدفعة: " . htmlspecialchars($e->getMessage());
            return;
        }

        // رجوع لصفحة العقد (لو تم تمرير occupancy_id)
        $occId = (int)($_POST['occupancy_id'] ?? 0);
        if ($occId > 0) {
            header("Location: /alqahtani/public/occupancies/show?id={$occId}&paid=1");
            exit;
        }

        header("Location: /alqahtani/public/");
        exit;
    }
}
