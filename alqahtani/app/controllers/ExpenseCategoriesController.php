<?php
// app/controllers/ExpenseCategoriesController.php

require_once BASE_PATH . '/app/core/Controller.php';
require_once BASE_PATH . '/app/core/DB.php';
require_once BASE_PATH . '/app/models/ExpenseCategory.php';

class ExpenseCategoriesController extends Controller
{
    public function index(): void
    {
        $categories = ExpenseCategory::all();
        $this->view('expense_categories/index', [
            'categories' => $categories,
        ]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            echo "Method غير مسموح";
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '') {
            header('Location: /alqahtani/public/expenseCategories?err=1');
            return;
        }

        ExpenseCategory::create($name, $sort, $isActive);

        header('Location: /alqahtani/public/expenseCategories?saved=1');
    }

    public function update(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            echo "Method غير مسموح";
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $sort = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($id <= 0 || $name === '') {
            header('Location: /alqahtani/public/expenseCategories?err=1');
            return;
        }

        ExpenseCategory::update($id, $name, $sort, $isActive);

        header('Location: /alqahtani/public/expenseCategories?saved=1');
    }

    public function delete(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            echo "Method غير مسموح";
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            ExpenseCategory::delete($id);
        }

        header('Location: /alqahtani/public/expenseCategories?deleted=1');
    }
}