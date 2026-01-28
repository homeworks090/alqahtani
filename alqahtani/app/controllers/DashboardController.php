<?php
// app/controllers/DashboardController.php
// Patch: لوحة تنبيهات (Dashboard)

class DashboardController extends Controller
{
    private function loadCore(): void
    {
        if (!class_exists('DB')) {
            $p = __DIR__ . '/../core/DB.php';
            if (file_exists($p)) require_once $p;
        }
        foreach (['DashboardStats'] as $m) {
            if (!class_exists($m)) {
                $p = __DIR__ . '/../models/' . $m . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
        // هذه موديلات قد تكون مطلوبة في بعض الحالات (وجود جدول التوزيع)
        if (!class_exists('OwnerTransferAllocation')) {
            $p = __DIR__ . '/../models/OwnerTransferAllocation.php';
            if (file_exists($p)) require_once $p;
        }
    }

    public function index(): void
    {
        $this->loadCore();
        $stats = class_exists('DashboardStats') ? DashboardStats::summary() : [];
        $today = date('Y-m-d');
        $this->view('dashboard/index', compact('stats', 'today'));
    }

    /**
     * عرض كل الأقساط المتأخرة.
     */
    public function overdue(): void
    {
        $this->loadCore();
        $rows = DashboardStats::overdueInstallments(300);
        $today = date('Y-m-d');
        $title = 'جميع الأقساط المتأخرة';
        $this->view('dashboard/list_overdue', compact('rows', 'today', 'title'));
    }

    /**
     * عرض كل الأقساط المستحقة اليوم.
     */
    public function dueToday(): void
    {
        $this->loadCore();
        $rows = DashboardStats::dueTodayInstallments(300);
        $today = date('Y-m-d');
        $title = 'جميع الأقساط المستحقة اليوم';
        $this->view('dashboard/list_due_today', compact('rows', 'today', 'title'));
    }

    /**
     * عرض كل أموال المكتب غير المحولة.
     */
    public function officeOutstanding(): void
    {
        $this->loadCore();
        $rows = DashboardStats::officeOutstandingPayments(300);
        $today = date('Y-m-d');
        $title = 'أموال عند المكتب (غير محولة)';
        $this->view('dashboard/list_office', compact('rows', 'today', 'title'));
    }

    /**
     * عرض كل التحويلات التي تحتاج توزيع.
     */
    public function transfersNeedAllocation(): void
    {
        $this->loadCore();
        $rows = DashboardStats::transfersNeedingAllocation(300);
        $today = date('Y-m-d');
        $title = 'تحويلات تحتاج توزيع';
        $this->view('dashboard/list_transfers', compact('rows', 'today', 'title'));
    }

    public function testDb(): void
    {
        try {
            DB::conn();
            echo "✅ الاتصال بقاعدة البيانات ناجح";
        } catch (Throwable $e) {
            http_response_code(500);
            echo "❌ فشل الاتصال: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
