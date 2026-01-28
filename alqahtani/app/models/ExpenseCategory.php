<?php
// app/models/ExpenseCategory.php

require_once BASE_PATH . '/app/core/DB.php';

class ExpenseCategory
{
    public static function all(): array
    {
        $db = DB::conn();
        $st = $db->query("SELECT id, name, sort_order, is_active FROM expense_categories ORDER BY sort_order ASC, id DESC");
        return $st->fetchAll() ?: [];
    }

    public static function create(string $name, int $sortOrder, int $isActive): void
    {
        $db = DB::conn();
        $st = $db->prepare("INSERT INTO expense_categories (name, sort_order, is_active) VALUES (:name, :sort_order, :is_active)");
        $st->execute([
            ':name' => $name,
            ':sort_order' => $sortOrder,
            ':is_active' => $isActive,
        ]);
    }

    public static function update(int $id, string $name, int $sortOrder, int $isActive): void
    {
        $db = DB::conn();
        $st = $db->prepare("UPDATE expense_categories SET name=:name, sort_order=:sort_order, is_active=:is_active WHERE id=:id");
        $st->execute([
            ':id' => $id,
            ':name' => $name,
            ':sort_order' => $sortOrder,
            ':is_active' => $isActive,
        ]);
    }

    public static function delete(int $id): void
    {
        $db = DB::conn();
        $st = $db->prepare("DELETE FROM expense_categories WHERE id=:id");
        $st->execute([':id' => $id]);
    }
}