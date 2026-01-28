<?php
// app/controllers/RemindersController.php

class RemindersController extends Controller
{
    private function ensureLoaded(): void
    {
        foreach (['DB','MessageTemplate','Occupancy'] as $c) {
            if (!class_exists($c)) {
                $p = ($c === 'DB') ? __DIR__ . '/../core/DB.php' : __DIR__ . '/../models/' . $c . '.php';
                if (file_exists($p)) require_once $p;
            }
        }
    }

    // GET /reminders
    public function index(): void
    {
        $this->ensureLoaded();
        $db = DB::conn();
        $days = (int)($_GET['days'] ?? 7);
        $days = max(1, min(30, $days));

        // Installments due soon (unpaid)
        $sqlDue = "
            SELECT
              i.id AS installment_id,
              i.installment_no,
              i.due_date,
              i.amount,
              t.full_name AS tenant_name,
              t.phone AS tenant_phone,
              u.unit_no,
              b.name AS building_name
            FROM installments i
            JOIN occupancies o ON o.id = i.occupancy_id AND o.status = 'active'
            JOIN tenants t ON t.id = o.tenant_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
            LEFT JOIN (
              SELECT installment_id, SUM(allocated_amount) AS paid_amount
              FROM payment_allocations
              GROUP BY installment_id
            ) pa ON pa.installment_id = i.id
            WHERE (i.amount - COALESCE(pa.paid_amount,0)) > 0
              AND i.due_date >= CURDATE()
              AND i.due_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)
            ORDER BY i.due_date ASC
        ";
        $st = $db->prepare($sqlDue);
        $st->bindValue(':days', $days, PDO::PARAM_INT);
        $st->execute();
        $dueSoon = $st->fetchAll() ?: [];

        // Overdue installments
        $sqlOver = str_replace('i.due_date >= CURDATE()\n              AND i.due_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY)', 'i.due_date < CURDATE()', $sqlDue);
        $st2 = $db->prepare($sqlOver);
        $st2->bindValue(':days', $days, PDO::PARAM_INT);
        $st2->execute();
        $overdue = $st2->fetchAll() ?: [];

        // Expiring contracts 30 days
        $expDays = (int)($_GET['exp'] ?? 30);
        $expDays = max(1, min(180, $expDays));
        $expiring = Occupancy::expiring($expDays);

        $this->view('reminders/index', [
            'page_title' => 'التذكيرات السريعة',
            'days' => $days,
            'exp_days' => $expDays,
            'dueSoon' => $dueSoon,
            'overdue' => $overdue,
            'expiring' => $expiring,
        ]);
    }
}
