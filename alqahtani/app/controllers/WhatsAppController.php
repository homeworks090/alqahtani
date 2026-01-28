<?php
// app/controllers/WhatsAppController.php
// Patch 25: زر واتساب للتذكير/التأخير لكل قسط
// يفتح رابط wa.me مع رسالة جاهزة للمستأجر

class WhatsAppController extends Controller
{
    private function ensureLoaded(): void
    {
        foreach (['DB','InstallmentWhatsApp'] as $c) {
            if (!class_exists($c)) {
                if ($c === 'DB') {
                    $p = __DIR__ . '/../core/DB.php';
                } else {
                    $p = __DIR__ . '/../models/' . $c . '.php';
                }
                if (file_exists($p)) require_once $p;
            }
        }
    }

    // GET /whatsapp/installment?id=123&mode=reminder|overdue
    public function installment(): void
    {
        $this->ensureLoaded();

        $id = (int)($_GET['id'] ?? 0);
        $mode = $_GET['mode'] ?? 'reminder';
        if (!in_array($mode, ['reminder','overdue'], true)) $mode = 'reminder';

        if ($id <= 0) {
            http_response_code(400);
            echo "طلب غير صالح";
            return;
        }

        $d = InstallmentWhatsApp::details($id);
        if (!$d) {
            http_response_code(404);
            echo "القسط غير موجود";
            return;
        }

        $tenantPhone = preg_replace('/\D+/', '', (string)($d['tenant_phone'] ?? ''));
        // إذا الرقم سعودي وبدأ بـ 0، نحوله إلى 966
        if (strlen($tenantPhone) >= 9 && str_starts_with($tenantPhone, '0')) {
            $tenantPhone = '966' . substr($tenantPhone, 1);
        }

        $msg = InstallmentWhatsApp::message($d, $mode);

        // إذا ما فيه رقم، نعرض الرسالة للنسخ
        if ($tenantPhone === '') {
            $this->view('whatsapp/message', ['msg' => $msg]);
            return;
        }

        $url = "https://wa.me/" . $tenantPhone . "?text=" . rawurlencode($msg);
        header("Location: " . $url);
        exit;
    }
}
