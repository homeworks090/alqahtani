<?php
// snippets/Patch25_button_snippet.php
// داخل جدول الأقساط (installments) بجانب زر السداد/الطباعة أضف:

$due = $inst['due_date'] ?? '';
$remain = max(0, (float)($inst['amount'] ?? 0) - (float)($inst['paid_amount'] ?? 0));
$today = date('Y-m-d');
$mode = ($due !== '' && $due < $today && $remain > 0) ? 'overdue' : 'reminder';
$waUrl = "/alqahtani/public/whatsapp/installment?id=" . (int)$inst['id'] . "&mode=" . $mode;
?>
<a class="btn btn-sm btn-outline-success" target="_blank" href="<?php echo $waUrl; ?>">واتساب</a>
