<?php
use App\Core\Session;
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
?>
<?php if ($flashSuccess || $flashError): ?>
<script>
    window.__mylmsFlash = {
        success: <?= json_encode((string) ($flashSuccess ?? ''), JSON_UNESCAPED_UNICODE) ?>,
        error: <?= json_encode((string) ($flashError ?? ''), JSON_UNESCAPED_UNICODE) ?>
    };
</script>
<noscript>
    <?php if ($flashSuccess): ?><div class="alert alert-success"><?= e((string) $flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-error"><?= e((string) $flashError) ?></div><?php endif; ?>
</noscript>
<?php endif; ?>
