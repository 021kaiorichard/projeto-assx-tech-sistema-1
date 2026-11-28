<?php

/**
 * Pagina de erro generica (404, 405, 419, 500...).
 *
 * @var int $errorCode
 * @var string $errorMessage
 * @var string|null $errorDetails
 */
?>
<div class="error-page">
    <div class="error-icon"><i class="bi bi-exclamation-octagon"></i></div>
    <div class="error-code"><?= (int) $errorCode ?></div>
    <h1 class="error-message"><?= e($errorMessage) ?></h1>

    <?php if (!empty($errorDetails)): ?>
        <pre class="error-details"><?= e($errorDetails) ?></pre>
    <?php endif; ?>

    <a href="/" class="btn btn-primary">
        <i class="bi bi-house-door"></i> Voltar ao início
    </a>
</div>
