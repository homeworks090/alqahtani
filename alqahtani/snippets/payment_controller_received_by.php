// أثناء حفظ الدفعة
$receivedBy = ($_POST['received_by'] ?? 'office');
$receivedBy = ($receivedBy === 'owner') ? 'owner' : 'office';

// INSERT يجب أن يحتوي received_by
