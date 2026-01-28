<?php

// app/models/SettlementLock.php
// PATCH v1.5.3 (Hard Fix)
// الهدف: القفل يكون محفوظ في قاعدة البيانات فعلياً (وليس من الـ URL)
// - متوافق مع أي نسخة قديمة من جدول settlement_locks (أسماء أعمدة مختلفة)
// - قفل واحد فقط لكل (عمارة + من + إلى) عبر UNIQUE KEY

class SettlementLock
{
    private const TABLE = 'settlement_locks';

    /** @var array|null */
    private static $colMap = null;

    private static function loadDB(): void
    {
        if (!class_exists('DB')) {
            $p = __DIR__ . '/../core/DB.php';
            if (file_exists($p)) require_once $p;
        }
    }

    /**
     * Determine column names used in current DB table.
     * Supports old schemas:
     * - date_from/date_to
     * - period_from/period_to (current)
     */
    private static function detectColumns(PDO $db): array
    {
        if (self::$colMap !== null) return self::$colMap;

        $map = [
            'from' => 'period_from',
            'to' => 'period_to',
            'is_locked' => 'is_locked',
            'locked_at' => 'locked_at',
            'locked_by' => 'locked_by',
            'note' => 'note',
            'unlocked_at' => 'unlocked_at',
            'unlocked_by' => 'unlocked_by',
        ];

        try {
            $cols = $db->query("SHOW COLUMNS FROM " . self::TABLE)->fetchAll(PDO::FETCH_ASSOC) ?: [];
            $names = [];
            foreach ($cols as $c) $names[strtolower($c['Field'])] = true;

            // Old names
            if (!isset($names['period_from']) && isset($names['date_from'])) $map['from'] = 'date_from';
            if (!isset($names['period_to']) && isset($names['date_to'])) $map['to'] = 'date_to';

            // Some older patch may have "date_from/date_to" but also our new names; prefer new
            if (isset($names['period_from'])) $map['from'] = 'period_from';
            if (isset($names['period_to'])) $map['to'] = 'period_to';

            // If is_locked column missing, older schema might have "locked" as tinyint
            if (!isset($names['is_locked']) && isset($names['locked'])) $map['is_locked'] = 'locked';

            // locked_at/locked_by may be missing
            if (!isset($names['locked_at'])) $map['locked_at'] = null;
            if (!isset($names['locked_by'])) $map['locked_by'] = null;
            if (!isset($names['note'])) $map['note'] = null;
            if (!isset($names['unlocked_at'])) $map['unlocked_at'] = null;
            if (!isset($names['unlocked_by'])) $map['unlocked_by'] = null;
        } catch (Throwable $e) {
            // ignore
        }

        self::$colMap = $map;
        return $map;
    }

    /**
     * Ensure table exists and has required columns.
     * No FK to avoid errno 150.
     */
    public static function ensureTable(): void
    {
        self::loadDB();

        try {
            $db = DB::conn();

            // Create if not exists
            $existsStmt = $db->query("SHOW TABLES LIKE '" . self::TABLE . "'");
            $exists = $existsStmt && $existsStmt->fetchColumn();

            if (!$exists) {
                $sql = "CREATE TABLE IF NOT EXISTS " . self::TABLE . " (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    building_id BIGINT UNSIGNED NOT NULL,
                    period_from DATE NOT NULL,
                    period_to DATE NOT NULL,
                    is_locked TINYINT(1) NOT NULL DEFAULT 1,
                    note VARCHAR(255) NULL,
                    locked_by VARCHAR(64) NULL,
                    locked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    unlocked_by VARCHAR(64) NULL,
                    unlocked_at DATETIME NULL,
                    UNIQUE KEY uq_building_period (building_id, period_from, period_to),
                    KEY idx_building (building_id),
                    KEY idx_period (period_from, period_to),
                    KEY idx_locked (is_locked, locked_at)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
                $db->exec($sql);
                self::$colMap = null;
                return;
            }

            // Table exists: migrate old schemas to the current expected layout
            $cols = $db->query("SHOW COLUMNS FROM " . self::TABLE)->fetchAll(PDO::FETCH_ASSOC) ?: [];
            $names = [];
            foreach ($cols as $c) $names[strtolower($c['Field'])] = $c;

            // Rename date_from/date_to -> period_from/period_to if needed
            if (!isset($names['period_from']) && isset($names['date_from'])) {
                $db->exec("ALTER TABLE " . self::TABLE . " CHANGE date_from period_from DATE NOT NULL");
                self::$colMap = null;
                $names['period_from'] = ['Field' => 'period_from'];
            }
            if (!isset($names['period_to']) && isset($names['date_to'])) {
                $db->exec("ALTER TABLE " . self::TABLE . " CHANGE date_to period_to DATE NOT NULL");
                self::$colMap = null;
                $names['period_to'] = ['Field' => 'period_to'];
            }

            // If older column was 'locked' rename to is_locked
            if (!isset($names['is_locked']) && isset($names['locked'])) {
                $db->exec("ALTER TABLE " . self::TABLE . " CHANGE locked is_locked TINYINT(1) NOT NULL DEFAULT 1");
                self::$colMap = null;
                $names['is_locked'] = ['Field' => 'is_locked'];
            }

            // Add missing columns (non-breaking)
            $add = [];
            if (!isset($names['note'])) $add[] = "ADD COLUMN note VARCHAR(255) NULL";
            if (!isset($names['locked_by'])) $add[] = "ADD COLUMN locked_by VARCHAR(64) NULL";
            if (!isset($names['locked_at'])) $add[] = "ADD COLUMN locked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP";
            if (!isset($names['unlocked_by'])) $add[] = "ADD COLUMN unlocked_by VARCHAR(64) NULL";
            if (!isset($names['unlocked_at'])) $add[] = "ADD COLUMN unlocked_at DATETIME NULL";

            // Ensure base required columns exist
            if (!isset($names['period_from'])) $add[] = "ADD COLUMN period_from DATE NOT NULL";
            if (!isset($names['period_to'])) $add[] = "ADD COLUMN period_to DATE NOT NULL";
            if (!isset($names['is_locked'])) $add[] = "ADD COLUMN is_locked TINYINT(1) NOT NULL DEFAULT 1";

            if ($add) {
                $db->exec("ALTER TABLE " . self::TABLE . " " . implode(', ', $add));
                self::$colMap = null;
            }

            // Ensure unique key exists
            $idx = $db->query("SHOW INDEX FROM " . self::TABLE . " WHERE Key_name='uq_building_period'")->fetchAll(PDO::FETCH_ASSOC) ?: [];
            if (empty($idx)) {
                // Drop duplicates before adding unique key (just in case)
                // Keep the latest by locked_at if exists
                try {
                    $db->exec("DELETE t1 FROM " . self::TABLE . " t1
                              INNER JOIN " . self::TABLE . " t2
                                ON t1.building_id=t2.building_id
                               AND t1.period_from=t2.period_from
                               AND t1.period_to=t2.period_to
                               AND t1.id < t2.id");
                } catch (Throwable $e) {
                    // ignore
                }
                try {
                    $db->exec("ALTER TABLE " . self::TABLE . " ADD UNIQUE KEY uq_building_period (building_id, period_from, period_to)");
                } catch (Throwable $e) {
                    // ignore
                }
            }

            self::$colMap = null;
        } catch (Throwable $e) {
            // If permissions limited, gracefully treat as no lock
        }
    }

    /**
     * Get active lock row (is_locked=1).
     */
    public static function getActive(int $buildingId, string $from, string $to): ?array
    {
        self::ensureTable();
        try {
            $db = DB::conn();
            $m = self::detectColumns($db);

            $colFrom = $m['from'];
            $colTo = $m['to'];
            $colLocked = $m['is_locked'];

            $stmt = $db->prepare(
                "SELECT * FROM " . self::TABLE . " WHERE building_id=? AND {$colFrom}=? AND {$colTo}=? AND {$colLocked}=1 LIMIT 1"
            );
            $stmt->execute([$buildingId, $from, $to]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }

    public static function isLocked(int $buildingId, string $from, string $to): bool
    {
        return self::getActive($buildingId, $from, $to) !== null;
    }

    /**
     * Lock (insert/update) one row for this period.
     */
    public static function lock(int $buildingId, string $from, string $to, ?string $note = null, ?string $by = null): bool
    {
        self::ensureTable();
        try {
            $db = DB::conn();
            $m = self::detectColumns($db);

            // We enforce using current column names if present
            $colFrom = $m['from'] ?? 'period_from';
            $colTo = $m['to'] ?? 'period_to';
            $colLocked = $m['is_locked'] ?? 'is_locked';

            // Build safe insert according to available columns
            $fields = ["building_id", $colFrom, $colTo, $colLocked];
            $values = [":building_id", ":from", ":to", "1"];

            if (($m['note'] ?? null) !== null) {
                $fields[] = $m['note'];
                $values[] = ":note";
            }
            if (($m['locked_by'] ?? null) !== null) {
                $fields[] = $m['locked_by'];
                $values[] = ":by";
            }
            if (($m['locked_at'] ?? null) !== null) {
                $fields[] = $m['locked_at'];
                $values[] = "NOW()";
            }
            if (($m['unlocked_by'] ?? null) !== null) {
                $fields[] = $m['unlocked_by'];
                $values[] = "NULL";
            }
            if (($m['unlocked_at'] ?? null) !== null) {
                $fields[] = $m['unlocked_at'];
                $values[] = "NULL";
            }

            // ON DUPLICATE UPDATE: set locked=1 and update note/by/time
            $updates = ["{$colLocked}=1"];
            if (($m['note'] ?? null) !== null) $updates[] = ($m['note'] . "=VALUES(" . $m['note'] . ")");
            if (($m['locked_by'] ?? null) !== null) $updates[] = ($m['locked_by'] . "=VALUES(" . $m['locked_by'] . ")");
            if (($m['locked_at'] ?? null) !== null) $updates[] = ($m['locked_at'] . "=NOW()");
            if (($m['unlocked_by'] ?? null) !== null) $updates[] = ($m['unlocked_by'] . "=NULL");
            if (($m['unlocked_at'] ?? null) !== null) $updates[] = ($m['unlocked_at'] . "=NULL");

            $sql = "INSERT INTO " . self::TABLE . " (" . implode(',', $fields) . ") VALUES (" . implode(',', $values) . ")\n"
                 . "ON DUPLICATE KEY UPDATE " . implode(', ', $updates);

            $stmt = $db->prepare($sql);
            $stmt->bindValue(':building_id', $buildingId, PDO::PARAM_INT);
            $stmt->bindValue(':from', $from);
            $stmt->bindValue(':to', $to);
            if (strpos($sql, ':note') !== false) $stmt->bindValue(':note', $note);
            if (strpos($sql, ':by') !== false) $stmt->bindValue(':by', $by);

            return $stmt->execute();
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Unlock: keep record for archive but set is_locked=0.
     */
    public static function unlock(int $buildingId, string $from, string $to, ?string $by = null): bool
    {
        self::ensureTable();
        try {
            $db = DB::conn();
            $m = self::detectColumns($db);

            $colFrom = $m['from'] ?? 'period_from';
            $colTo = $m['to'] ?? 'period_to';
            $colLocked = $m['is_locked'] ?? 'is_locked';

            $set = ["{$colLocked}=0"];
            $params = [];

            if (($m['unlocked_by'] ?? null) !== null) {
                $set[] = $m['unlocked_by'] . "=?";
                $params[] = $by;
            }
            if (($m['unlocked_at'] ?? null) !== null) {
                $set[] = $m['unlocked_at'] . "=NOW()";
            }

            $sql = "UPDATE " . self::TABLE . " SET " . implode(', ', $set) . " WHERE building_id=? AND {$colFrom}=? AND {$colTo}=?";
            $params[] = $buildingId;
            $params[] = $from;
            $params[] = $to;

            $stmt = $db->prepare($sql);
            return $stmt->execute($params);
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Archive list. status: locked|all
     */
    public static function listArchive(?int $buildingId = null, string $status = 'locked'): array
    {
        self::ensureTable();
        try {
            $db = DB::conn();
            $m = self::detectColumns($db);

            $colFrom = $m['from'] ?? 'period_from';
            $colTo = $m['to'] ?? 'period_to';
            $colLocked = $m['is_locked'] ?? 'is_locked';

            $where = [];
            $params = [];
            if ($buildingId && $buildingId > 0) {
                $where[] = 'building_id=?';
                $params[] = $buildingId;
            }
            if ($status !== 'all') {
                $where[] = "{$colLocked}=1";
            }

            $sql = "SELECT * FROM " . self::TABLE;
            if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
            $sql .= ' ORDER BY id DESC';

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            if (!$rows) return [];

            // Enrich building name
            $buildingMap = [];
            try {
                $bs = $db->query("SELECT id, name FROM buildings")->fetchAll(PDO::FETCH_ASSOC);
                foreach (($bs ?: []) as $b) $buildingMap[(string)$b['id']] = $b['name'];
            } catch (Throwable $e) {}

            foreach ($rows as &$r) {
                $r['building_name'] = $buildingMap[(string)($r['building_id'] ?? '')] ?? null;
                // Normalize keys so views don't break
                if (!isset($r['period_from']) && isset($r[$colFrom])) $r['period_from'] = $r[$colFrom];
                if (!isset($r['period_to']) && isset($r[$colTo])) $r['period_to'] = $r[$colTo];
                $r['is_locked'] = (int)($r[$colLocked] ?? ($r['is_locked'] ?? 0));
            }
            unset($r);

            return $rows;
        } catch (Throwable $e) {
            return [];
        }
    }
}
