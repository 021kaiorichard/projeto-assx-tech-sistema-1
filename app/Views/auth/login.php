<?php

/**
 * Pagina de login.
 *
 * @var string|null $error
 */

use LibraryManager\Core\Session;

$error = $error ?? Session::pullFlash('error');
?>
<div class="guest-head">
    <h1>Acesse sua conta</h1>
    <p>Entre com as suas credenciais para continuar.</p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= e($error) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="/login" novalidate>
    <?= csrf_field() ?>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="admin@library.local"
                value="<?= e(old('email')) ?>"
                autocomplete="username"
                required
                autofocus
            >
        </div>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Senha</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            >
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">
        <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
    </button>
</form>

<div class="guest-hint">
    <i class="bi bi-shield-check"></i>
    <span>Acesso restrito a equipe da biblioteca</span>
</div>
