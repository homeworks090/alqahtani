<?php
// app/controllers/SearchController.php
// Global search suggestions for the topbar (Velzon-style).

class SearchController extends Controller
{
    /**
     * GET /search?q=...
     * Returns JSON suggestions: [{type,title,subtitle,url,badge}]
     */
    public function suggest(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $q = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($q) < 2) {
            echo json_encode(['ok' => true, 'items' => []], JSON_UNESCAPED_UNICODE);
            return;
        }

        $db = DB::conn();
        $like = '%' . $q . '%';
        $items = [];

        // Buildings
        $st = $db->prepare("SELECT id, name FROM buildings WHERE name LIKE :q ORDER BY id DESC LIMIT 5");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $items[] = [
                'type' => 'building',
                'title' => $r['name'],
                'subtitle' => 'عمارة',
                'url' => base_url() . '/buildings?focus=' . (int)$r['id'],
                'badge' => 'عمارة',
            ];
        }

        // Units
        $st = $db->prepare("SELECT u.id, u.unit_no, b.name AS building_name
                            FROM units u
                            JOIN buildings b ON b.id=u.building_id
                            WHERE u.unit_no LIKE :q OR b.name LIKE :q
                            ORDER BY u.id DESC LIMIT 6");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $items[] = [
                'type' => 'unit',
                'title' => 'شقة ' . $r['unit_no'],
                'subtitle' => $r['building_name'],
                'url' => base_url() . '/buildings?unit_focus=' . (int)$r['id'],
                'badge' => 'شقة',
            ];
        }

        // Tenants
        $st = $db->prepare("SELECT id, full_name, phone FROM tenants
                            WHERE full_name LIKE :q OR phone LIKE :q
                            ORDER BY id DESC LIMIT 6");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $items[] = [
                'type' => 'tenant',
                'title' => $r['full_name'],
                'subtitle' => ($r['phone'] ?: ''),
                'url' => base_url() . '/occupancies/show?tenant_id=' . (int)$r['id'],
                'badge' => 'مستأجر',
            ];
        }

        // Owners
        $st = $db->prepare("SELECT id, full_name, phone FROM owners
                            WHERE full_name LIKE :q OR phone LIKE :q OR national_id LIKE :q
                            ORDER BY id DESC LIMIT 6");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $items[] = [
                'type' => 'owner',
                'title' => $r['full_name'],
                'subtitle' => ($r['phone'] ?: ''),
                'url' => base_url() . '/buildings?owner_focus=' . (int)$r['id'],
                'badge' => 'مالك',
            ];
        }

        // Contracts (occupancies) by official contract no
        $st = $db->prepare("SELECT id, official_contract_no, status FROM occupancies
                            WHERE official_contract_no LIKE :q
                            ORDER BY id DESC LIMIT 6");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $items[] = [
                'type' => 'contract',
                'title' => (string)$r['official_contract_no'],
                'subtitle' => 'عقد: ' . $r['status'],
                'url' => base_url() . '/occupancies/show?id=' . (int)$r['id'],
                'badge' => 'عقد',
            ];
        }

        // Limit to 18
        $items = array_slice($items, 0, 18);
        echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
    }
}
