<?php
// app/models/MessageTemplate.php

class MessageTemplate
{
    public static function all(): array
    {
        $db = DB::conn();
        $st = $db->query("SELECT template_key, title, body FROM message_templates ORDER BY title ASC");
        return $st->fetchAll() ?: [];
    }

    public static function find(string $key): ?array
    {
        $db = DB::conn();
        $st = $db->prepare("SELECT template_key, title, body FROM message_templates WHERE template_key = :k LIMIT 1");
        $st->execute([':k' => $key]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function upsert(string $key, string $title, string $body): void
    {
        $db = DB::conn();
        $st = $db->prepare(
            "INSERT INTO message_templates (template_key, title, body)
             VALUES (:k,:t,:b)
             ON DUPLICATE KEY UPDATE title = VALUES(title), body = VALUES(body)"
        );
        $st->execute([':k' => $key, ':t' => $title, ':b' => $body]);
    }

    /** Render template body with {{var}} placeholders */
    public static function render(string $body, array $vars): string
    {
        return preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function($m) use ($vars){
            $k = $m[1];
            return (string)($vars[$k] ?? '');
        }, $body) ?? $body;
    }
}
