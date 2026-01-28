<?php
// app/controllers/OccupanciesController.php

require_once BASE_PATH . '/app/models/Occupancy.php';

class OccupanciesController extends Controller
{
    /** عرض صفحة العقد (يمين بيانات + يسار أقساط) */
    public function show(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        // دعم فتح أحدث عقد عبر tenant_id (يستخدمه البحث السريع)
        if ($id <= 0 && isset($_GET['tenant_id'])) {
            $tenantId = (int)$_GET['tenant_id'];
            if ($tenantId > 0) {
                $occ = Occupancy::findLatestByTenant($tenantId);
                if ($occ && isset($occ['occupancy_id'])) {
                    header("Location: " . base_url() . "/occupancies/show?id=" . (int)$occ['occupancy_id']);
                    exit;
                }
            }
        }

        if ($id <= 0) {
            http_response_code(400);
            echo "id مطلوب";
            return;
        }

        $occ = Occupancy::findWithContext($id);
        if (!$occ) {
            http_response_code(404);
            echo "العقد/الإشغال غير موجود";
            return;
        }

        

        // توليد/تجديد رابط بوابة المستأجر من نفس صفحة العرض (بدون Route إضافي)
        if (isset($_GET['regen']) && (int)$_GET['regen'] === 1) {
            $token = bin2hex(random_bytes(32));
            // ملاحظة: المفتاح في findWithContext هو occupancy_id
            Occupancy::updateTenantToken((int)$occ['occupancy_id'], $token);
            header("Location: /alqahtani/public/occupancies/show?id=" . (int)$occ['occupancy_id']);
            exit;
        }

$tab = $_GET['tab'] ?? 'installments';
        $installments = Occupancy::listInstallments($id);
        // كشف الحساب (Ledger) — يُستخدم عند تبويب "كشف الحساب"
        $ledger = Occupancy::ledger($id);

        $this->view('occupancies/show', [
            'occ' => $occ,
            'installments' => $installments,
            'ledger' => $ledger,
            'tab' => $tab,
        ]);
    }
    /**
     * طباعة كشف حساب العقد (صفحة للطباعة فقط)
     */
    public function ledgerPrint(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            http_response_code(400);
            echo "id مطلوب";
            return;
        }

        $occ = Occupancy::findWithContext($id);
        if (!$occ) {
            http_response_code(404);
            echo "العقد/الإشغال غير موجود";
            return;
        }

        

        // توليد/تجديد رابط بوابة المستأجر من نفس صفحة العرض (بدون Route إضافي)
        if (isset($_GET['regen']) && (int)$_GET['regen'] === 1) {
            $token = bin2hex(random_bytes(32));
            // ملاحظة: المفتاح في findWithContext هو occupancy_id
            Occupancy::updateTenantToken((int)$occ['occupancy_id'], $token);
            header("Location: /alqahtani/public/occupancies/show?id=" . (int)$occ['occupancy_id']);
            exit;
        }

$ledger = Occupancy::ledger($id);

        $this->view('occupancies/ledger_print', [
            'occ' => $occ,
            'ledger' => $ledger,
        ]);
    }


    /** إنشاء عقد جديد (ومن ثم تحويله لصفحة show) */
    public function create(): void
    {
        $unitId = (int)($_POST['unit_id'] ?? 0);
        $buildingId = (int)($_POST['building_id'] ?? 0);

        $tenantName = trim($_POST['tenant_full_name'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $firstDue = $_POST['first_due_date'] ?? $startDate;

        $rent = (float)($_POST['rent_amount'] ?? 0);
        $instCount = (int)($_POST['installments_count'] ?? 12);
        $instAmount = (float)($_POST['installment_amount'] ?? $rent);

        if ($unitId <= 0 || $buildingId <= 0 || $tenantName === '' || $startDate === '' || $instCount <= 0 || $instAmount <= 0) {
            http_response_code(400);
            echo "بيانات ناقصة";
            return;
        }

        // إنشاء مستأجر سريع
        require_once BASE_PATH . '/app/models/Tenant.php';
        $tenantId = Tenant::create([
            'full_name' => $tenantName,
            'phone' => $_POST['tenant_phone'] ?? null,
            'email' => $_POST['tenant_email'] ?? null,
        ]);

        try {
            $occId = Occupancy::createWithInstallments([
                'unit_id' => $unitId,
                'tenant_id' => $tenantId,
                'official_contract_no' => $_POST['official_contract_no'] ?? null,
                'start_date' => $startDate,
                'end_date' => $_POST['end_date'] ?? null,
                'rent_amount' => $rent,
                'installments_count' => $instCount,
                'first_due_date' => $firstDue,
                'installment_amount' => $instAmount,
            ]);

            header("Location: /alqahtani/public/occupancies/show?id=" . $occId);
            exit;
        } catch (Throwable $e) {
            http_response_code(500);
            echo "فشل إنشاء العقد: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
