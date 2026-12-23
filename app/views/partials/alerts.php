<?php
$flashes = Flash::consume();
if (!empty($flashes)):
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php foreach ($flashes as $f): ?>
        window.SiPahangNotify.toast(<?= json_encode((string) $f['type']) ?>, <?= json_encode((string) $f['message']) ?>);
    <?php endforeach; ?>
});
</script>
<?php endif; ?>

