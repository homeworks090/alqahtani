<?php
// app/controllers/ApiController.php

class ApiController extends Controller
{
    private function ensureLoaded(): void
    {
        foreach (['DB'] as $c) {
            if (!class_exists($c)) {
                $p = __DIR__ . '/../core/DB.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    // GET /api/search?q=...
    public function search(): void
    {
        $this->ensureLoaded();

        header('Content-Type: application/json; charset=utf-8');
        $q = trim((string)($_GET['q'] ?? ''));
        if ($q === '' || mb_strlen($q) < 2) {
            echo json_encode(['results' => []], JSON_UNESCAPED_UNICODE);
            return;
        }

        $db = DB::conn();
        $like = '%' . $q . '%';
        $base = function_exists('base_url') ? base_url() : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');

        $results = [];

        // tenants
        $st = $db->prepare("SELECT id, full_name, phone FROM tenants WHERE full_name LIKE :q OR phone LIKE :q ORDER BY id DESC LIMIT 5");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = [
                'type' => 'مستأجر/عميل',
                'label' => $r['full_name'] . (empty($r['phone']) ? '' : ' — ' . $r['phone']),
                'href' => $base . '/tenants/show?id=' . (int)$r['id'],
            ];
        }

        // owners
        $st = $db->prepare("SELECT id, full_name, phone FROM owners WHERE full_name LIKE :q OR phone LIKE :q ORDER BY id DESC LIMIT 5");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = [
                'type' => 'مالك',
                'label' => $r['full_name'] . (empty($r['phone']) ? '' : ' — ' . $r['phone']),
                'href' => $base . '/owners/show?id=' . (int)$r['id'],
            ];
        }

        // buildings
        $st = $db->prepare("SELECT id, name FROM buildings WHERE name LIKE :q ORDER BY id DESC LIMIT 5");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = [
                'type' => 'عمارة',
                'label' => $r['name'],
                'href' => $base . '/buildings/show?id=' . (int)$r['id'],
            ];
        }

        // units
        $st = $db->prepare("SELECT u.id, u.unit_no, b.name AS building_name FROM units u JOIN buildings b ON b.id=u.building_id WHERE u.unit_no LIKE :q OR b.name LIKE :q ORDER BY u.id DESC LIMIT 5");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = [
                'type' => 'وحدة/شقة',
                'label' => 'شقة ' . $r['unit_no'] . ' — ' . $r['building_name'],
                'href' => $base . '/units/show?id=' . (int)$r['id'],
            ];
        }

        // contracts (occupancies)
        $st = $db->prepare("SELECT o.id, o.official_contract_no, t.full_name, u.unit_no FROM occupancies o JOIN tenants t ON t.id=o.tenant_id JOIN units u ON u.id=o.unit_id WHERE o.official_contract_no LIKE :q OR t.full_name LIKE :q ORDER BY o.id DESC LIMIT 5");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $r) {
            $results[] = [
                'type' => 'عقد',
                'label' => ($r['official_contract_no'] ?: ('#' . (int)$r['id'])) . ' — ' . $r['full_name'] . ' (شقة ' . $r['unit_no'] . ')',
                'href' => $base . '/occupancies/show?id=' . (int)$r['id'],
            ];
        }

        echo json_encode(['results' => array_slice($results, 0, 20)], JSON_UNESCAPED_UNICODE);
    }
}
