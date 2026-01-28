<?php
require_once BASE_PATH . '/app/models/Unit.php';

class UnitsController extends Controller
{
    public function index(): void
    {
        $buildingId = isset($_GET['building_id']) ? (int)$_GET['building_id'] : 0;
        if ($buildingId <= 0) {
            http_response_code(400);
            echo "building_id مطلوب";
            return;
        }

        $data = Unit::listCardsByBuilding($buildingId);
        $data['building_id'] = $buildingId;

        $this->view('units/index', $data);
    }

    public function create(): void
    {
        $buildingId = (int)($_POST['building_id'] ?? 0);
        $unitNo = trim($_POST['unit_no'] ?? '');

        if ($buildingId <= 0 || $unitNo === '') {
            http_response_code(400);
            echo "بيانات ناقصة";
            return;
        }

        Unit::create([
            'building_id' => $buildingId,
            'unit_no' => $unitNo,
            'floor' => $_POST['floor'] ?? null,
            'unit_type' => $_POST['unit_type'] ?? null,
            'status' => $_POST['status'] ?? 'available',
            'rent_amount' => (float)($_POST['rent_amount'] ?? 0),
        ]);

        header("Location: /alqahtani/public/units?building_id=" . $buildingId);
        exit;
    }
}
