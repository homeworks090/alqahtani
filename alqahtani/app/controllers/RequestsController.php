<?php
// app/controllers/RequestsController.php
require_once BASE_PATH . '/app/models/TenantRequest.php';

class RequestsController extends Controller
{
    public function index(): void
    {
        $status = (string)($_GET['status'] ?? '');
        $rows = TenantRequest::listAll($status, 300);
        $this->view('requests/index', [
            'rows' => $rows,
            'status' => $status,
        ]);
    }

    /** لوحة كانبان للطلبات (Velzon CRM-style) */
    public function board(): void
    {
        $all = TenantRequest::listAll('', 500);
        $cols = [
            'new' => [],
            'in_progress' => [],
            'resolved' => [],
            'closed' => [],
        ];
        foreach ($all as $r) {
            $s = $r['status'] ?? 'new';
            if (!isset($cols[$s])) $s = 'new';
            $cols[$s][] = $r;
        }
        $this->view('requests/board', ['cols' => $cols]);
    }

    public function show(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo "id مطلوب";
            return;
        }
        $req = TenantRequest::find($id);
        if (!$req) {
            http_response_code(404);
            echo "الطلب غير موجود";
            return;
        }
        $this->view('requests/show', ['req' => $req, 'flash' => $_SESSION['flash'] ?? null]);
        unset($_SESSION['flash']);
    }

    public function updateStatus(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $status = (string)($_POST['status'] ?? 'new');
        $note = trim((string)($_POST['admin_note'] ?? ''));

        if ($id <= 0) {
            http_response_code(400);
            echo "id مطلوب";
            return;
        }

        $allowed = ['new','in_progress','resolved','closed'];
        if (!in_array($status, $allowed, true)) $status = 'new';

        TenantRequest::updateStatus($id, $status, $note);

        if (function_exists('log_activity')) {
            log_activity('request_update', 'tenant_request', $id, "تحديث حالة الطلب إلى {$status}");
        }

        $_SESSION['flash'] = 'تم تحديث حالة الطلب.';
        // AJAX support
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'id' => $id, 'status' => $status], JSON_UNESCAPED_UNICODE);
            exit;
        }

        header("Location: /alqahtani/public/requests/show?id=" . $id);
        exit;
    }
}
