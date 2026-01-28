<?php
// app/controllers/SettlementsController.php
// Patch v1.5.1: Settlement Lock (قفل يمنع التعديل إلا بفك القفل) + تنظيف شامل للكونترولر

class SettlementsController extends Controller
{
    private function loadCore(): void
    {
        if (!class_exists('DB')) {
            $p = __DIR__ . '/../core/DB.php';
            if (file_exists($p)) require_once $p;
        }

        foreach (['Settlement','Expense','OwnerTransfer','Payment','SettlementLock'] as $m) {
            if (!class_exists($m)) {
                $p = __DIR__ . '/../models/' . $m . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    private function ensureNotLocked(int $buildingId, string $from, string $to): void
    {
        $this->loadCore();
        if (class_exists('SettlementLock') && SettlementLock::isLocked($buildingId, $from, $to)) {
            header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}&locked=1");
            exit;
        }
    }

    // GET /settlements
    public function index(): void
    {
        $this->loadCore();
        $db = DB::conn();
        $buildings = $db->query("SELECT id, name FROM buildings ORDER BY name ASC")->fetchAll();
        $this->view('settlements/index', compact('buildings'));
    }

    // GET /settlements/archive
    // أرشيف التسويات المقفلة (مع زر طباعة)
    public function archive(): void
    {
        $this->loadCore();

        $buildingId = (int)($_GET['building_id'] ?? 0);
        $status = $_GET['status'] ?? 'locked'; // locked | all

        $db = DB::conn();
        $buildings = $db->query("SELECT id, name FROM buildings ORDER BY name ASC")->fetchAll();

        $locks = [];
        if (class_exists('SettlementLock')) {
            $locks = SettlementLock::listArchive($buildingId ?: null, $status);
            // Hard fallback: if user locked but nothing shows, display "all" so you can see the record
            if ($status !== 'all' && empty($locks)) {
                $locks = SettlementLock::listArchive($buildingId ?: null, 'all');
            }
        }

        $this->view('settlements/archive', compact('buildings', 'locks', 'buildingId', 'status'));
    }

    // GET /settlements/details?building_id=..&from=..&to=..
    public function details(): void
    {
        $this->loadCore();

        $buildingId = (int)($_GET['building_id'] ?? 0);
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');

        if ($buildingId <= 0) {
            echo "building_id غير صحيح";
            return;
        }

        $summary = method_exists('Settlement','buildingSummary')
            ? Settlement::buildingSummary($buildingId, $from, $to)
            : [];

        $expenses = class_exists('Expense') && method_exists('Expense','listByBuilding')
            ? Expense::listByBuilding($buildingId, $from, $to)
            : [];
        $expenseTotals = class_exists('Expense') && method_exists('Expense','totalsByBuilding')
            ? Expense::totalsByBuilding($buildingId, $from, $to)
            : ['total_all'=>0,'total_office'=>0,'total_owner'=>0];

        $transfers = class_exists('OwnerTransfer') && method_exists('OwnerTransfer','listByBuilding')
            ? OwnerTransfer::listByBuilding($buildingId, $from, $to)
            : [];
        $transferSum = class_exists('OwnerTransfer') && method_exists('OwnerTransfer','sumByBuilding')
            ? OwnerTransfer::sumByBuilding($buildingId, $from, $to)
            : 0;

        $ownerNet = method_exists('Settlement','ownerNetProfit')
            ? Settlement::ownerNetProfit($buildingId, $from, $to)
            : null;

        $officePayments = class_exists('Payment') && method_exists('Payment','officeAllocationsForBuilding')
            ? Payment::officeAllocationsForBuilding($buildingId, $from, $to)
            : [];

        $lock = class_exists('SettlementLock') ? SettlementLock::getActive($buildingId, $from, $to) : null;
        $isLocked = !empty($lock);

        $this->view('settlements/details', compact(
            'summary','buildingId','from','to',
            'expenses','expenseTotals',
            'transfers','transferSum',
            'ownerNet','officePayments',
            'lock','isLocked'
        ));
    }

    // POST /settlements/lock
    public function lock(): void
    {
        $this->loadCore();
        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');
        $note = trim((string)($_POST['note'] ?? ''));

        if ($buildingId > 0 && class_exists('SettlementLock')) {
            SettlementLock::lock($buildingId, $from, $to, $note ?: null, 'admin');
        }
        header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}&locked_now=1");
        exit;
    }

    // POST /settlements/unlock
    public function unlock(): void
    {
        $this->loadCore();
        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        if ($buildingId > 0 && class_exists('SettlementLock')) {
            SettlementLock::unlock($buildingId, $from, $to, 'admin');
        }
        header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}&unlocked_now=1");
        exit;
    }

    // POST /settlements/addTransfer
    public function addTransfer(): void
    {
        $this->loadCore();

        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        $this->ensureNotLocked($buildingId, $from, $to);

        $date = trim((string)($_POST['transfer_date'] ?? ''));
        $amount = (float)($_POST['amount'] ?? 0);
        $note = trim((string)($_POST['note'] ?? ''));

        if ($buildingId <= 0 || $date === '' || $amount <= 0 || !class_exists('OwnerTransfer')) {
            header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}&t_err=1");
            exit;
        }

        OwnerTransfer::create($buildingId, $date, $amount, $note ?: null);

        header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}&t_ok=1");
        exit;
    }

    // POST /settlements/deleteTransfer
    public function deleteTransfer(): void
    {
        $this->loadCore();

        $id = (int)($_POST['id'] ?? 0);
        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        $this->ensureNotLocked($buildingId, $from, $to);

        if ($id > 0 && class_exists('OwnerTransfer') && method_exists('OwnerTransfer', 'delete')) {
            OwnerTransfer::delete($id);
        }

        header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}");
        exit;
    }

    // POST /settlements/deleteExpense
    public function deleteExpense(): void
    {
        $this->loadCore();

        $id = (int)($_POST['id'] ?? 0);
        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        $this->ensureNotLocked($buildingId, $from, $to);

        if ($id > 0 && class_exists('Expense') && method_exists('Expense', 'delete')) {
            Expense::delete($id);
        }

        header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}");
        exit;
    }

    // POST /settlements/reset
    public function reset(): void
    {
        $this->loadCore();

        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        $this->ensureNotLocked($buildingId, $from, $to);

        if ($buildingId > 0) {
            if (class_exists('OwnerTransfer') && method_exists('OwnerTransfer', 'deleteRange')) {
                OwnerTransfer::deleteRange($buildingId, $from, $to);
            }
            if (class_exists('Expense') && method_exists('Expense', 'deleteRange')) {
                Expense::deleteRange($buildingId, $from, $to);
            }
        }

        header("Location: /alqahtani/public/settlements/details?building_id={$buildingId}&from={$from}&to={$to}&reset=1");
        exit;
    }

    // GET /settlements/print
    public function print(): void
    {
        $this->loadCore();

        $buildingId = (int)($_GET['building_id'] ?? 0);
        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');

        if ($buildingId <= 0) {
            echo "building_id غير صحيح";
            return;
        }

        if (file_exists(BASE_PATH . '/app/models/OfficeSettings.php')) {
            require_once BASE_PATH . '/app/models/OfficeSettings.php';
        }
        $office = class_exists('OfficeSettings') ? OfficeSettings::get() : [
            'office_name' => 'بيانات المكتب', 'phone'=>'', 'whatsapp'=>'', 'address'=>'', 'logo_path'=>'',
        ];

        $summary = method_exists('Settlement','buildingSummary') ? Settlement::buildingSummary($buildingId, $from, $to) : [];
        $paymentsDetails = method_exists('Settlement','buildingPaymentsDetails') ? Settlement::buildingPaymentsDetails($buildingId, $from, $to) : [];
        $expensesDetails = method_exists('Settlement','buildingExpensesDetails') ? Settlement::buildingExpensesDetails($buildingId, $from, $to) : [];
        $transfers = method_exists('Settlement','buildingTransfers') ? Settlement::buildingTransfers($buildingId, $to) : [];

        $this->view('settlements/print', [
            'office' => $office,
            'building_id' => $buildingId,
            'from' => $from,
            'to' => $to,
            'summary' => $summary,
            'paymentsDetails' => $paymentsDetails,
            'expensesDetails' => $expensesDetails,
            'transfers' => $transfers,
        ]);
    }
}
