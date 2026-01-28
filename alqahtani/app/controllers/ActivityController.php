<?php
// app/controllers/ActivityController.php

require_once BASE_PATH . '/app/models/ActivityLog.php';

class ActivityController extends Controller
{
    public function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $action = trim((string)($_GET['action'] ?? ''));
        $page = max(1, (int)($_GET['p'] ?? 1));
        $limit = 200;
        $offset = ($page - 1) * $limit;

        $rows = ActivityLog::list($limit, $offset, $q, $action);
        $actions = ActivityLog::actions();

        $this->view('activity/index', compact('rows','q','action','actions','page'));
    }
}
