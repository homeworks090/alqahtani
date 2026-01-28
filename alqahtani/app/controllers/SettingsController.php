<?php
// app/controllers/SettingsController.php
// Patch: صفحة إعدادات بيانات المكتب (عربي + مودال)

class SettingsController extends Controller
{
    private function ensureModelsLoaded(): void
    {
        foreach (['OfficeSettings'] as $m) {
            if (!class_exists($m)) {
                $p = __DIR__ . '/../models/' . $m . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    public function index(): void
    {
        $this->ensureModelsLoaded();
        $office = OfficeSettings::get();
        $saved = (int)($_GET['saved'] ?? 0);

        $this->view('settings/index', compact('office','saved'));
    }

    public function save(): void
    {
        $this->ensureModelsLoaded();

        // دعم تشغيل المشروع داخل مجلد مثل /alqahtani/public
        $BASE_URL = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

        // رفع الشعار اختياري
        $logo_path = '';
        if (!empty($_FILES['logo']['name']) && ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmp = $_FILES['logo']['tmp_name'];
            $name = $_FILES['logo']['name'];
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            $allowed = ['png','jpg','jpeg','webp'];
            if (in_array($ext, $allowed, true)) {
                $dir = BASE_PATH . '/public/uploads/office';
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }

                $fileName = 'logo_' . date('Ymd_His') . '.' . $ext;
                $dest = $dir . '/' . $fileName;

                if (@move_uploaded_file($tmp, $dest)) {
                    $logo_path = $BASE_URL . '/uploads/office/' . $fileName;
                }
            }
        }

        // لو ما رفع شعار جديد، خذ القديم من hidden input
        if ($logo_path === '') {
            $logo_path = trim((string)($_POST['logo_path'] ?? ''));
        }

        OfficeSettings::save([
            'office_name' => $_POST['office_name'] ?? '',
            'phone'       => $_POST['phone'] ?? '',
            'whatsapp'    => $_POST['whatsapp'] ?? '',
            'address'     => $_POST['address'] ?? '',
            'logo_path'   => $logo_path,
        ]);

        header('Location: ' . $BASE_URL . '/settings?saved=1');
        exit;
    }
}
