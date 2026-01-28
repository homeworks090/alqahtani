<?php
class Tenant
{
    public static function create(array $d): int
    {
        $db = DB::conn();
        $st = $db->prepare("INSERT INTO tenants (full_name, phone, email) VALUES (:n,:p,:e)");
        $st->execute([
            ':n' => trim($d['full_name']),
            ':p' => $d['phone'] ?? null,
            ':e' => $d['email'] ?? null,
        ]);
        return (int)$db->lastInsertId();
    }
}
