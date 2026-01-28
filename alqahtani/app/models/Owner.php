<?php
class Owner
{
    public static function find(int $id): ?array
    {
        $db = DB::conn();
        $st = $db->prepare("SELECT * FROM owners WHERE id = :id LIMIT 1");
        $st->execute([":id" => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function all(): array
    {
        $db = DB::conn();
        $st = $db->query("SELECT id, full_name, phone FROM owners ORDER BY id DESC");
        return $st->fetchAll();
    }

    public static function create(array $d): int
    {
        $db = DB::conn();
        $st = $db->prepare("INSERT INTO owners (full_name, phone, email, address, notes) VALUES (:n,:p,:e,:a,:no)");
        $st->execute([
            ':n' => trim($d['full_name']),
            ':p' => $d['phone'] ?? null,
            ':e' => $d['email'] ?? null,
            ':a' => $d['address'] ?? null,
            ':no' => $d['notes'] ?? null,
        ]);
        return (int)$db->lastInsertId();
    }
}
