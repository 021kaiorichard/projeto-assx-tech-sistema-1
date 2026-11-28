<?php

/**
 * Mensagens flash (sucesso/erro) exibidas apos redirect.
 *
 * @var string|null $flashSuccess
 * @var string|null $flashError
 * @var array<string, string>|null $flashErrors
 */

$flashSuccess = $flashSuccess ?? \LibraryManager\Core\Session::pullFlash('success');
$flashError = $flashError ?? \LibraryManager\Core\Session::pullFlash('error');

if (!isset($flashErrors)) {
    $flashErrors = $errors ?? \LibraryManager\Core\Session::pullFlash('errors');
}
?>
<?php if (!empty($flashSuccess)): ?>
    <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span><?= e($flashSuccess) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($flashError)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= e($flashError) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($flashErrors) && is_array($flashErrors)): ?>
    <div class="alert alert-danger" role="alert">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Corrija os campos abaixo:</strong>
        </div>
        <ul class="mb-0 ps-4">
            <?php foreach ($flashErrors as $fieldError): ?>
                <li><?= e($fieldError) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
