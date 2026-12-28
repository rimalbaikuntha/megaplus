<?php
use App\Core\Flash;

$messages = Flash::pull();
if (!$messages) { return; }

$icons = ['success' => 'check', 'error' => 'alert', 'info' => 'info', 'warn' => 'alert'];
?>
<?php foreach ($messages as $message): ?>
    <div class="alert alert--<?= e($message['type']) ?>" role="alert">
        <?= icon($icons[$message['type']] ?? 'info') ?>
        <div><?= $message['message'] ?></div>
    </div>
<?php endforeach; ?>
