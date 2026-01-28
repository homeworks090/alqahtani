<?php
// app/core/Controller.php

// Patch: تعريف APP_PATH حتى لا تتعطل بعض الـ Views التي تستخدمه
if (!defined('APP_PATH') && defined('BASE_PATH')) {
    define('APP_PATH', BASE_PATH . '/app');
}

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);

        $file = BASE_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($file)) {
            http_response_code(500);
            echo "View غير موجود: " . htmlspecialchars($view, ENT_QUOTES, 'UTF-8');
            return;
        }

        require $file;
    }
}
