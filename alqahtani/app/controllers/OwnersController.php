<?php
require_once BASE_PATH . '/app/models/Owner.php';

class OwnersController extends Controller
{
    public function create(): void
    {
        $name = trim($_POST['full_name'] ?? '');
        if ($name === '') {
            http_response_code(400);
            echo "اسم المالك مطلوب";
            return;
        }

        Owner::create([
            'full_name' => $name,
            'phone' => $_POST['phone'] ?? null,
            'email' => $_POST['email'] ?? null,
            'address' => $_POST['address'] ?? null,
            'notes' => $_POST['notes'] ?? null,
        ]);

        header("Location: /alqahtani/public/buildings");
        exit;
    }
}
