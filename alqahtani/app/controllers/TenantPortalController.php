<?php
// app/controllers/TenantPortalController.php

require_once BASE_PATH . '/app/models/Occupancy.php';
require_once BASE_PATH . '/app/models/TenantRequest.php';

class TenantPortalController extends Controller
{
    private function requireTenant(): array
    {
        $sess = $_SESSION['tenant_portal'] ?? null;
        $tenantId = (int)($sess['tenant_id'] ?? 0);
        $occId = (int)($sess['occupancy_id'] ?? 0);

        if ($tenantId <= 0 || $occId <= 0) {
            header("Location: /alqahtani/public/tenant/invalid");
            exit;
        }
        return [$tenantId, $occId];
    }

    /** دخول عبر توكن العقد: /tenant/enter?t=TOKEN */
    public function enter(): void
    {
        $token = trim((string)($_GET['t'] ?? ''));
        if ($token === '') {
            $this->view('tenant/invalid_link', []);
            return;
        }

        // token stored in occupancies.tenant_token
        $occ = Occupancy::findByTenantToken($token);
        if (!$occ) {
            $this->view('tenant/invalid_link', []);
            return;
        }

        $_SESSION['tenant_portal'] = [
            'tenant_id' => (int)$occ['tenant_id'],
            'occupancy_id' => (int)$occ['occupancy_id'],
            'entered_at' => date('Y-m-d H:i:s'),
        ];

        header("Location: /alqahtani/public/tenant/dashboard");
        exit;
    }

    public function invalid(): void
    {
        $this->view('tenant/invalid_link', []);
    }

    public function logout(): void
    {
        unset($_SESSION['tenant_portal']);
        header("Location: /alqahtani/public/tenant/enter");
        exit;
    }

    /** لوحة المستأجر */
    public function dashboard(): void
    {
        [$tenantId, $occId] = $this->requireTenant();

        $occ = Occupancy::findWithContext($occId);
        $installments = Occupancy::listInstallments($occId);
        $ledger = Occupancy::ledger($occId);
        $requests = TenantRequest::listByTenant($tenantId, 10);

        // KPIs
        $totalRemaining = 0.0;
        $overdue = 0;
        $today = date('Y-m-d');
        foreach ($installments as $ins) {
            $rem = (float)($ins['remaining_amount'] ?? 0);
            $totalRemaining += $rem;
            $due = (string)($ins['due_date'] ?? '');
            if ($rem > 0 && $due !== '' && $due < $today) $overdue++;
        }

        $this->view('tenant/dashboard', [
            'occ' => $occ,
            'installments' => array_slice($installments, 0, 8),
            'ledger' => array_slice($ledger, 0, 10),
            'requests' => $requests,
            'kpi' => [
                'remaining_total' => $totalRemaining,
                'overdue_count' => $overdue,
                'installments_count' => count($installments),
            ]
        ]);
    }

    /** صفحة الأقساط كاملة */
    public function installments(): void
    {
        [, $occId] = $this->requireTenant();
        $occ = Occupancy::findWithContext($occId);
        $installments = Occupancy::listInstallments($occId);
        $this->view('tenant/installments', ['occ' => $occ, 'installments' => $installments]);
    }

    /** كشف الحساب */
    public function ledger(): void
    {
        [, $occId] = $this->requireTenant();
        $occ = Occupancy::findWithContext($occId);
        $ledger = Occupancy::ledger($occId);
        $this->view('tenant/ledger', ['occ' => $occ, 'ledger' => $ledger]);
    }

    /** الطلبات */
    public function requests(): void
    {
        [$tenantId, $occId] = $this->requireTenant();
        $occ = Occupancy::findWithContext($occId);
        $requests = TenantRequest::listByTenant($tenantId, 50);
        $this->view('tenant/requests', ['occ' => $occ, 'requests' => $requests]);
    }

    /** إنشاء طلب */
    public function createRequest(): void
    {
        [$tenantId, $occId] = $this->requireTenant();

        $type = trim((string)($_POST['type'] ?? ''));
        $title = trim((string)($_POST['title'] ?? ''));
        $details = trim((string)($_POST['details'] ?? ''));

        if ($type === '' || $title === '') {
            header("Location: /alqahtani/public/tenant/requests?err=1");
            exit;
        }

        TenantRequest::create([
            'tenant_id' => $tenantId,
            'occupancy_id' => $occId,
            'type' => $type,
            'title' => $title,
            'details' => $details,
        ]);

        header("Location: /alqahtani/public/tenant/requests?ok=1");
        exit;
    }
}
