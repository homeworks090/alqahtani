<?php
// snippets/Building_find_helper.php
// إذا Building::find غير موجود عندك: انسخ الدالة فقط داخل كلاس Building
public static function find(int $id): ?array
{
    $db = DB::conn();
    $st = $db->prepare("SELECT * FROM buildings WHERE id=:id LIMIT 1");
    $st->execute([':id'=>$id]);
    $r = $st->fetch();
    return $r ?: null;
}
