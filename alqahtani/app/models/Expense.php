<?php
// app/models/Expense.php
class Expense
{
    // قائمة تصنيفات بسيطة (بدون جدول مستقل)
    // قائمة تصنيفات (من جدول مستقل إذا موجود، وإلا قائمة افتراضية)
public static function categories(): array
{
    // إذا موديل ExpenseCategory موجود والجدول موجود -> اقرأ من DB
    if (class_exists('ExpenseCategory') && method_exists('ExpenseCategory', 'all')) {
        try {
            $rows = ExpenseCategory::allActive();
            if (!empty($rows)) {
                $out = [];
                foreach ($rows as $r) {
                    $name = (string)($r['name'] ?? '');
                    if ($name !== '') $out[$name] = $name;
                }
                if (!empty($out)) return $out;
            }
        } catch (Throwable $e) {
            // تجاهل والرجوع للقائمة الافتراضية
        }
    }

    // قائمة افتراضية
    return [
        'صيانة' => 'صيانة',
        'كهرباء' => 'كهرباء',
        'ماء' => 'ماء',
        'نظافة' => 'نظافة',
        'حارس' => 'حارس',
        'مصعد' => 'مصعد',
        'أخرى' => 'أخرى',
    ];
}

    /**
     * ملاحظة: لدعم (التصنيف + المرفق) تحتاج الأعمدة التالية في جدول expenses:
     * - category (VARCHAR)
     * - attachment_path (VARCHAR)
     */
    public static function create(
        int $buildingId,
        ?int $unitId,
        string $expenseDate,
        float $amount,
        string $paidBy,
        ?string $description,
        ?string $category = null,
        ?string $attachmentPath = null
    ): int {
        $db = DB::conn();
        $paidBy = ($paidBy === 'owner') ? 'owner' : 'office';

        $st = $db->prepare("
            INSERT INTO expenses (building_id, unit_id, expense_date, amount, paid_by, description, category, attachment_path, created_at)
            VALUES (:building_id, :unit_id, :expense_date, :amount, :paid_by, :description, :category, :attachment_path, NOW())
        ");
        $st->execute([
            ':building_id' => $buildingId,
            ':unit_id' => $unitId ?: null,
            ':expense_date' => $expenseDate,
            ':amount' => $amount,
            ':paid_by' => $paidBy,
            ':description' => $description,
            ':category' => $category,
            ':attachment_path' => $attachmentPath,
        ]);

        return (int)$db->lastInsertId();
    }

    public static function listByBuilding(int $buildingId, string $from, string $to): array
{
    return self::listByBuildingFiltered($buildingId, $from, $to, null, null);
}

public static function listByBuildingFiltered(int $buildingId, string $from, string $to, ?int $unitId = null, ?string $category = null): array
{
    $db = DB::conn();
    $sql = "
        SELECT e.*, u.unit_no
        FROM expenses e
        LEFT JOIN units u ON u.id = e.unit_id
        WHERE e.building_id = :bid
          AND DATE(e.expense_date) BETWEEN :from AND :to
    ";
    $params = [':bid'=>$buildingId, ':from'=>$from, ':to'=>$to];

    if (!empty($unitId)) {
        $sql .= " AND e.unit_id = :unit_id ";
        $params[':unit_id'] = $unitId;
    }
    if (!empty($category)) {
        $sql .= " AND e.category = :category ";
        $params[':category'] = $category;
    }

    $sql .= " ORDER BY e.expense_date DESC, e.id DESC ";
    $st = $db->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

    public static function totalsByBuilding(int $buildingId, string $from, string $to): array
{
    return self::totalsByBuildingFiltered($buildingId, $from, $to, null, null);
}

public static function totalsByBuildingFiltered(int $buildingId, string $from, string $to, ?int $unitId = null, ?string $category = null): array
{
    $db = DB::conn();
    $sql = "
        SELECT
          COALESCE(SUM(amount),0) AS total_all,
          COALESCE(SUM(CASE WHEN paid_by='office' THEN amount ELSE 0 END),0) AS total_office,
          COALESCE(SUM(CASE WHEN paid_by='owner' THEN amount ELSE 0 END),0) AS total_owner
        FROM expenses
        WHERE building_id = :bid
          AND DATE(expense_date) BETWEEN :from AND :to
    ";
    $params = [':bid'=>$buildingId, ':from'=>$from, ':to'=>$to];

    if (!empty($unitId)) {
        $sql .= " AND unit_id = :unit_id ";
        $params[':unit_id'] = $unitId;
    }
    if (!empty($category)) {
        $sql .= " AND category = :category ";
        $params[':category'] = $category;
    }

    $st = $db->prepare($sql);
    $st->execute($params);
    return $st->fetch() ?: ['total_all'=>0,'total_office'=>0,'total_owner'=>0];
}

    public static function delete(int $id): void
    {
        $db = DB::conn();
        $st = $db->prepare("DELETE FROM expenses WHERE id = :id");
        $st->execute([':id'=>$id]);
    }
    public static function deleteRange(int $buildingId, string $from, string $to): int
    {
        $db = DB::conn();
        $st = $db->prepare("
            DELETE FROM expenses
            WHERE building_id = :bid
              AND DATE(expense_date) BETWEEN :from AND :to
        ");
        $st->execute([':bid'=>$buildingId, ':from'=>$from, ':to'=>$to]);
        return (int)$st->rowCount();
    }
}
