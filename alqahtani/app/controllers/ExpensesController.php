<?php
// app/controllers/ExpensesController.php
// مصاريف العمارة + مرفقات + تصنيفات (Minimal Patch)

class ExpensesController extends Controller
{
    private function ensureModelsLoaded(): void
    {
        foreach (['Expense','Building','ExpenseCategory'] as $m) {
            if (!class_exists($m)) {
                $p = __DIR__ . '/../models/' . $m . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
        if (!class_exists('DB')) {
            $p = __DIR__ . '/../core/DB.php';
            if (file_exists($p)) require_once $p;
        }
    }

    private function unitsByBuilding(int $buildingId): array
    {
        $db = DB::conn();
        $st = $db->prepare("SELECT * FROM units WHERE building_id=:bid ORDER BY id DESC");
        $st->execute([':bid'=>$buildingId]);
        return $st->fetchAll() ?: [];
    }

    private function saveAttachmentIfAny(string $fieldName = 'attachment'): ?string
    {
        if (empty($_FILES[$fieldName]) || !isset($_FILES[$fieldName]['tmp_name']) || $_FILES[$fieldName]['tmp_name'] === '') {
            return null;
        }

        if (!empty($_FILES[$fieldName]['error']) && (int)$_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = $_FILES[$fieldName]['tmp_name'];
        $orig = $_FILES[$fieldName]['name'] ?? 'file';
        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

        // امتدادات مسموحة (صور + PDF)
        $allowed = ['pdf','jpg','jpeg','png','webp'];
        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $safeBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($orig, PATHINFO_FILENAME));
        $newName = $safeBase . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;

        $dirFs = __DIR__ . '/../../public/uploads/expenses';
        if (!is_dir($dirFs)) {
            @mkdir($dirFs, 0777, true);
        }

        $destFs = $dirFs . '/' . $newName;
        if (!move_uploaded_file($tmp, $destFs)) {
            return null;
        }

        // مسار نسبي يُستخدم كرابط
        return '/alqahtani/public/uploads/expenses/' . $newName;
    }

    // GET /expenses?building_id=1&from=YYYY-MM-DD&to=YYYY-MM-DD
    public function index(): void
    {
        $this->ensureModelsLoaded();

        $buildingId = (int)($_GET['building_id'] ?? 0);
        if ($buildingId <= 0) {
            // لم يتم تحديد عمارة: وجه المستخدم إلى صفحة العمارات لاختيارها.
            header("Location: /alqahtani/public/buildings");
            exit;
        }

        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to']   ?? date('Y-m-d');

        $building = null;
        if (class_exists('Building') && method_exists('Building','find')) {
            $building = Building::find($buildingId);
        } else {
            $db = DB::conn();
            $st = $db->prepare("SELECT * FROM buildings WHERE id=:id LIMIT 1");
            $st->execute([':id'=>$buildingId]);
            $building = $st->fetch();
        }

        $expenses = Expense::listByBuilding($buildingId, $from, $to);
        $totals   = Expense::totalsByBuilding($buildingId, $from, $to);

        $units = $this->unitsByBuilding($buildingId);
        $categories = Expense::categories();

        $this->view('expenses/index', compact('building','expenses','totals','units','categories','from','to'));
    }

    // POST /expenses/create
    public function create(): void
    {
        $this->ensureModelsLoaded();

        $buildingId = (int)($_POST['building_id'] ?? 0);
        $unitId = (int)($_POST['unit_id'] ?? 0);
        $expenseDate = trim((string)($_POST['expense_date'] ?? ''));
        $amount = (float)($_POST['amount'] ?? 0);
        $paidBy = trim((string)($_POST['paid_by'] ?? 'office'));
        $desc   = trim((string)($_POST['description'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));

        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        if ($buildingId <= 0 || $expenseDate === '' || $amount <= 0) {
            header("Location: /alqahtani/public/expenses?building_id={$buildingId}&from={$from}&to={$to}&err=1");
            exit;
        }

        $attachmentPath = $this->saveAttachmentIfAny('attachment');

        Expense::create(
            $buildingId,
            $unitId > 0 ? $unitId : null,
            $expenseDate,
            $amount,
            $paidBy,
            $desc ?: null,
            $category ?: null,
            $attachmentPath
        );

        header("Location: /alqahtani/public/expenses?building_id={$buildingId}&from={$from}&to={$to}&ok=1");
        exit;
    }

    // POST /expenses/delete
    public function delete(): void
    {
        $this->ensureModelsLoaded();

        $id = (int)($_POST['id'] ?? 0);
        $buildingId = (int)($_POST['building_id'] ?? 0);
        $from = $_POST['from'] ?? date('Y-m-01');
        $to   = $_POST['to'] ?? date('Y-m-d');

        if ($id > 0) {
            // محاولة حذف الملف من السيرفر إذا موجود
            $db = DB::conn();
            $st = $db->prepare("SELECT attachment_path FROM expenses WHERE id=:id LIMIT 1");
            $st->execute([':id'=>$id]);
            $row = $st->fetch();
            if (!empty($row['attachment_path'])) {
                $path = (string)$row['attachment_path'];
                // تحويل لمسار نظام الملفات
                $prefix = '/alqahtani/public/';
                if (str_starts_with($path, $prefix)) {
                    $fs = __DIR__ . '/../../public/' . substr($path, strlen($prefix));
                    if (file_exists($fs)) @unlink($fs);
                }
            }

            Expense::delete($id);
        }

        header("Location: /alqahtani/public/expenses?building_id={$buildingId}&from={$from}&to={$to}");
        exit;
    }


    // GET /expenses/reportPrint?building_id=1&from=...&to=...&unit_id=..&category=..
    public function reportPrint(): void
    {
        $this->ensureModelsLoaded();

        $buildingId = (int)($_GET['building_id'] ?? 0);
        if ($buildingId <= 0) { echo "حدد building_id"; return; }

        $from = $_GET['from'] ?? date('Y-m-01');
        $to   = $_GET['to'] ?? date('Y-m-d');
        $unitId = (int)($_GET['unit_id'] ?? 0);
        $category = trim((string)($_GET['category'] ?? ''));

        // building
        $db = DB::conn();
        $st = $db->prepare("SELECT * FROM buildings WHERE id=:id LIMIT 1");
        $st->execute([':id'=>$buildingId]);
        $building = $st->fetch();

        $units = $this->unitsByBuilding($buildingId);
        $categories = Expense::categories();

        $expenses = Expense::listByBuildingFiltered($buildingId, $from, $to, $unitId>0?$unitId:null, $category?:null);
        $totals   = Expense::totalsByBuildingFiltered($buildingId, $from, $to, $unitId>0?$unitId:null, $category?:null);

        $this->view('expenses/report_print', compact('building','from','to','unitId','category','units','categories','expenses','totals'));
    }
}
