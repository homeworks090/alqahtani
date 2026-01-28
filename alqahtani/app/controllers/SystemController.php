<?php
// app/controllers/SystemController.php

class SystemController extends Controller
{
    public function health(): void
    {
        $checks = [];

        // Base URL
        $checks['base_url'] = function_exists('base_url') ? base_url() : '(غير متاح)';

        // DB
        $dbOk = false;
        $dbError = null;
        try {
            if (!class_exists('DB')) require_once __DIR__ . '/../core/DB.php';
            $pdo = DB::conn();
            $pdo->query('SELECT 1');
            $dbOk = true;
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }
        $checks['db_ok'] = $dbOk;
        $checks['db_error'] = $dbError;

        // Tables
        $required = ['owners','buildings','units','tenants','occupancies','installments'];
        $missing = [];
        if ($dbOk) {
            try {
                $pdo = DB::conn();
                foreach ($required as $t) {
                    $st = $pdo->prepare("SHOW TABLES LIKE :t");
                    $st->execute([':t' => $t]);
                    $row = $st->fetch();
                    if (!$row) $missing[] = $t;
                }
            } catch (Throwable $e) {
                $missing = $required;
            }
        }
        $checks['missing_tables'] = $missing;

        // Uploads folder
        $uploads = BASE_PATH . '/public/uploads';
        $checks['uploads_path'] = $uploads;
        $checks['uploads_exists'] = is_dir($uploads);
        $checks['uploads_writable'] = is_dir($uploads) && is_writable($uploads);

        // PHP extensions
        $checks['pdo_mysql'] = extension_loaded('pdo_mysql');

        $this->view('system/health', ['checks' => $checks, 'page_title' => 'فحص النظام']);
    }
}
