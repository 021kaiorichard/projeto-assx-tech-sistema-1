<?php

/**
 * Formulario de usuario (criacao e edicao).
 *
 * @var array<string, mixed>|null $user
 * @var list<array<string, mixed>> $roles
 * @var array<string, string> $errors
 */

$isEdit = $user !== null;
$action = $isEdit ? '/admin/users/' . (int) $user['id'] : '/admin/users';
$errors = $errors ?? [];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar usuário' : 'Novo usuário' ?></h1>
        <p class="page-subtitle">
            <?= $isEdit
                ? 'Atualize os dados, o perfil e o acesso do usuário.'
                : 'Preencha os dados para criar uma conta de acesso.' ?>
        </p>
    </div>
    <a href="/admin/users" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title"><?= $isEdit ? 'Dados do usuário' : 'Dados do novo usuário' ?></h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e($action) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nome *</label>
                            <input
                                type="text"
                                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                id="name"
                                name="name"
                                maxlength="120"
                                required
                                value="<?= e($isEdit ? $user['name'] : old('name')) ?>"
                            >
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail *</label>
                            <input
                                type="email"
                                class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                id="email"
                                name="email"
                                maxlength="191"
                                required
                                value="<?= e($isEdit ? $user['email'] : old('email')) ?>"
                            >
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">
                                Senha <?= $isEdit ? '(deixe vazio para manter)' : '*' ?>
                            </label>
                            <input
                                type="password"
                                class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                id="password"
                                name="password"
                                autocomplete="new-password"
                                <?= $isEdit ? '' : 'required' ?>
                                minlength="8"
                                placeholder="Mínimo 8 caracteres"
                            >
                            <?php if (isset($errors['password'])): ?>
                                <div class="invalid-feedback"><?= e($errors['password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="role_id" class="form-label">Perfil *</label>
                            <select
                                class="form-select <?= isset($errors['role_id']) ? 'is-invalid' : '' ?>"
                                id="role_id"
                                name="role_id"
                                required
                            >
                                <option value="">Selecione...</option>
                                <?php foreach ($roles as $role): ?>
                                    <?php
                                    $selected = $isEdit
                                        ? (int) $user['role_id'] === (int) $role['id']
                                        : (string) old('role_id') === (string) $role['id'];
                                    ?>
                                    <option value="<?= (int) $role['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                                        <?= e(ucfirst((string) $role['name'])) ?> — <?= e((string) ($role['description'] ?? '')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['role_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['role_id']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="is_active"
                                    name="is_active"
                                    value="1"
                                    <?= (!$isEdit || (bool) $user['is_active']) && old('is_active', '1') !== '0' ? 'checked' : '' ?>
                                >
                                <label class="form-check-label" for="is_active">
                                    Usuário ativo (pode fazer login)
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Criar usuário' ?>
                        </button>
                        <a href="/admin/users" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h5 class="panel-title"><i class="bi bi-info-circle me-1 text-accent"></i> Observações</h5>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2" style="font-size: 0.87rem;">
                    <li><i class="bi bi-check2 text-success me-1"></i> Senhas armazenadas com <code>password_hash</code> (bcrypt).</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> O e-mail precisa ser único no sistema.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> Usuários inativos não conseguem entrar.</li>
                    <li><i class="bi bi-shield-lock text-accent me-1"></i> Só o perfil <strong>admin</strong> acessa este menu.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
