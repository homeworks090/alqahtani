<?php
// snippets/Unit_listByBuilding_helper.php
// إذا Unit::listByBuilding غير موجود عندك: انسخ الدالة فقط داخل كلاس Unit
public static function listByBuilding(int $buildingId): array
{
    $db = DB::conn();
    $st = $db->prepare("SELECT * FROM units WHERE building_id=:bid ORDER BY id DESC");
    $st->execute([':bid'=>$buildingId]);
    return $st->fetchAll();
}
