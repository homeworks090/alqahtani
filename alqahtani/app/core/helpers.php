<?php
// app/core/helpers.php
// Helpers shared across views/controllers.

/**
 * Returns base URL path of the app (e.g. /alqahtani/public).
 * Works when app is deployed in a subfolder.
 */
if (!function_exists('base_url')) {
    function base_url(): string {
        // SCRIPT_NAME example: /alqahtani/public/index.php
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $base = str_replace('/index.php', '', $script);
        $base = rtrim($base, '/');
        return $base;
    }
}

/** Escape HTML */
if (!function_exists('h')) {
    function h($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Build WhatsApp wa.me link for a phone and message.
 * Phone is normalized to digits. If starts with 0, assumes KSA and converts to 966.
 */
if (!function_exists('wa_link')) {
    function wa_link(string $phone, string $message): string {
        $p = preg_replace('/\D+/', '', $phone);
        if ($p !== '' && str_starts_with($p, '0')) {
            $p = '966' . substr($p, 1);
        }
        if ($p === '') {
            return '#';
        }
        return 'https://wa.me/' . $p . '?text=' . rawurlencode($message);
    }
}
