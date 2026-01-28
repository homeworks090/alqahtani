<?php
// app/controllers/ReportsController.php

class ReportsController extends Controller
{
    private function ensureLoaded(): void
    {
        foreach (['DB','Occupancy','MessageTemplate'] as $c) {
            if (!class_exists($c)) {
                $p = ($c === 'DB') ? __DIR__ . '/../core/DB.php' : __DIR__ . '/../models/' . $c . '.php';
                if (!file_exists($p)) continue;
                require_once $p;
            }
        }
    }

    // GET /reports/expiring?days=30
    public function expiring(): void
    {
        $this->ensureLoaded();
        $days = (int)($_GET['days'] ?? 30);
        if ($days <= 0) $days = 30;
        $days = min(365, $days);

        $rows = Occupancy::expiring($days);

        $tpl = MessageTemplate::find('contract_expiring');
        $tplBody = $tpl['body'] ?? "نذكركم بأن عقدكم سينتهي بتاريخ {{end_date}} للوحدة {{unit_no}} في عمارة {{building_name}}. للتمديد تواصلوا معنا.";

        $this->view('reports/expiring', [
            'rows' => $rows,
            'days' => $days,
            'tplBody' => $tplBody,
            'page_title' => 'العقود القريبة من الانتهاء'
        ]);
    }
}
