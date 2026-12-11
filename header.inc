<a class="skip-link" href="#main-content">Skip to main content</a>
<header>
<?php include __DIR__ . '/nav.inc'; ?>
</header>
<?php if (!empty($db_setup_error) && empty($db_error)): ?>
<div class = "container">
    <p class="error" role="alert"><?= htmlspecialchars($db_setup_error, ENT_QUOTES, 'UTF-8') ?></p>
</div>
<?php endif; ?>
