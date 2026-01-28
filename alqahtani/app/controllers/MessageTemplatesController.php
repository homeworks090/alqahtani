<?php
// app/controllers/MessageTemplatesController.php

class MessageTemplatesController extends Controller
{
    private function ensureLoaded(): void
    {
        foreach (['DB','MessageTemplate'] as $c) {
            if (!class_exists($c)) {
                $p = ($c === 'DB') ? __DIR__ . '/../core/DB.php' : __DIR__ . '/../models/' . $c . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    public function index(): void
    {
        $this->ensureLoaded();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $key = trim((string)($_POST['template_key'] ?? ''));
            $title = trim((string)($_POST['title'] ?? ''));
            $body = trim((string)($_POST['body'] ?? ''));

            if ($key !== '' && $title !== '' && $body !== '') {
                MessageTemplate::upsert($key, $title, $body);
                header('Location: ' . (base_url() . '/messageTemplates')); // fallback dynamic
                exit;
            }
        }

        $templates = MessageTemplate::all();
        $this->view('message_templates/index', [
            'templates' => $templates,
            'page_title' => 'قوالب رسائل واتساب'
        ]);
    }
}
