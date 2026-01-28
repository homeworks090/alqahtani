<?php
// app/models/ActivityLog.php

class ActivityLog
{
    public static function list(int $limit = 200, int $offset = 0, string $q = '', string $action = ''): array
    {
        $db = DB::conn();
        $where = [];
        $params = [];

        if ($q !== '') {
            $where[] = "(actor LIKE :q OR message LIKE :q OR entity_type LIKE :q)";
            $params[':q'] = '%'.$q.'%';
        }
        if ($action !== '') {
            $where[] = "action = :a";
            $params[':a'] = $action;
        }

        $sql = "SELECT id, actor, action, entity_type, entity_id, message, ip, created_at
                FROM activity_logs";
        if ($where) $sql .= " WHERE " . implode(' AND ', $where);
        $sql .= " ORDER BY id DESC LIMIT :lim OFFSET :off";

        $st = $db->prepare($sql);
        foreach ($params as $k => $v) $st->bindValue($k, $v);
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->bindValue(':off', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll() ?: [];
    }

    public static function actions(): array
    {
        $db = DB::conn();
        $st = $db->query("SELECT action, COUNT(*) c FROM activity_logs GROUP BY action ORDER BY c DESC");
        return $st->fetchAll() ?: [];
    }
}
