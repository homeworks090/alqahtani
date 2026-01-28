<?php
// app/controllers/ExportController.php

class ExportController extends Controller
{
    /**
     * GET /exports/installments?type=overdue|upcoming&days=30&building_id=
     */
    public function installments(): void
    {
        $type = (string)($_GET['type'] ?? 'overdue');
        $days = (int)($_GET['days'] ?? 30);
        $buildingId = (int)($_GET['building_id'] ?? 0);

        $db = DB::conn();
        $where = [];
        $params = [];

        if ($type === 'upcoming') {
            $where[] = "vis.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)";
            $params[':days'] = $days;
        } else {
            $where[] = "vis.status_code = 'overdue'";
        }
        $where[] = "vis.status_code IN ('overdue','unpaid','partial')";

        if ($buildingId > 0) {
            $where[] = "b.id = :bid";
            $params[':bid'] = $buildingId;
        }

        $sql = "
            SELECT
              b.name AS building_name,
              u.unit_no,
              t.full_name AS tenant_name,
              o.official_contract_no,
              vis.installment_no,
              vis.due_date,
              vis.amount,
              vis.paid_amount,
              vis.remaining_amount,
              vis.status_code
            FROM v_installment_status vis
            JOIN occupancies o ON o.id = vis.occupancy_id
            JOIN tenants t ON t.id = o.tenant_id
            JOIN units u ON u.id = o.unit_id
            JOIN buildings b ON b.id = u.building_id
        ";
        if ($where) $sql .= " WHERE " . implode(' AND ', $where);
        $sql .= " ORDER BY vis.due_date ASC, vis.installment_no ASC LIMIT 5000";

        $st = $db->prepare($sql);
        foreach ($params as $k => $v) {
            if ($k === ':days') $st->bindValue($k, (int)$v, PDO::PARAM_INT);
            else $st->bindValue($k, $v);
        }
        $st->execute();
        $rows = $st->fetchAll() ?: [];

        $filename = 'installments_' . $type . '_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $out = fopen('php://output', 'w');
        // UTF-8 BOM for Excel
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($out, ['العمارة','الشقة','المستأجر','رقم العقد','رقم القسط','تاريخ الاستحقاق','المبلغ','المدفوع','المتبقي','الحالة']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['building_name'] ?? '',
                $r['unit_no'] ?? '',
                $r['tenant_name'] ?? '',
                $r['official_contract_no'] ?? '',
                $r['installment_no'] ?? '',
                $r['due_date'] ?? '',
                $r['amount'] ?? '',
                $r['paid_amount'] ?? '',
                $r['remaining_amount'] ?? '',
                $r['status_code'] ?? '',
            ]);
        }
        fclose($out);
        exit;
    }
}
