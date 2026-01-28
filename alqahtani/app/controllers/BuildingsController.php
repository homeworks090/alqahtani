<?php
require_once BASE_PATH . '/app/models/Building.php';
require_once BASE_PATH . '/app/models/Owner.php';

class BuildingsController extends Controller
{
    public function index(): void
    {
        $ownerId = isset($_GET['owner_id']) && $_GET['owner_id'] !== '' ? (int)$_GET['owner_id'] : null;

        $rows = Building::listCards($ownerId);
        $owners = Owner::all();

        $this->view('buildings/index', [
            'buildings' => $rows,
            'owner_id' => $ownerId,
            'owners' => $owners,
        ]);
    }

    public function create(): void
    {
        $ownerId = (int)($_POST['owner_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $cr = (float)($_POST['commission_rate'] ?? 5);

        if ($ownerId <= 0 || $name === '') {
            http_response_code(400);
            echo "بيانات ناقصة";
            return;
        }

        Building::create([
            'owner_id' => $ownerId,
            'name' => $name,
            'address' => $_POST['address'] ?? null,
            'commission_rate' => $cr,
        ]);

        header("Location: /alqahtani/public/buildings");
        exit;
    }

    // كشف حساب المالك للعمارة
    public function ownerStatement(): void
    {
        require_once BASE_PATH . '/app/models/Unit.php';
        require_once BASE_PATH . '/app/models/Expense.php';
        require_once BASE_PATH . '/app/models/OwnerTransfer.php';
        require_once BASE_PATH . '/app/models/OwnerStatementReport.php';

        $buildingId = (int)($_GET['id'] ?? 0);
        if ($buildingId <= 0) {
            http_response_code(400);
            echo "رقم العمارة غير صحيح";
            return;
        }

        $from = $_GET['from'] ?? date('Y-01-01');
        $to   = $_GET['to']   ?? date('Y-m-d');
        $unitId = isset($_GET['unit_id']) && $_GET['unit_id'] !== '' ? (int)$_GET['unit_id'] : null;

        $building = Building::find($buildingId);
        if (!$building) {
            http_response_code(404);
            echo "العمارة غير موجودة";
            return;
        }

        $owner = Owner::find((int)$building['owner_id']);

        // قائمة الشقق للفلترة
        $db = DB::conn();
        $st = $db->prepare("SELECT id, unit_no FROM units WHERE building_id = :bid ORDER BY CAST(unit_no AS UNSIGNED), unit_no");
        $st->execute([':bid'=>$buildingId]);
        $units = $st->fetchAll() ?: [];

        $report = new OwnerStatementReport();
        $rows = $report->officePayments($buildingId, $from, $to, $unitId);
        $directOwner = $report->ownerPayments($buildingId, $from, $to, $unitId);
        $transfers = $report->ownerTransfers($buildingId, $from, $to);
        $expenses = $report->expenses($buildingId, $from, $to, $unitId);
        $totals = $report->totals($buildingId, $from, $to, $unitId);

        $this->view('buildings/owner_statement', [
            'building' => $building,
            'owner' => $owner,
            'from' => $from,
            'to' => $to,
            'unit_id' => $unitId,
            'units' => $units,
            'office_rows' => $rows,
            'owner_rows' => $directOwner,
            'transfers' => $transfers,
            'expenses' => $expenses,
            'totals' => $totals,
            'has_transfer_allocations' => $report->hasTransferAllocations(),
        ]);
    }
}
