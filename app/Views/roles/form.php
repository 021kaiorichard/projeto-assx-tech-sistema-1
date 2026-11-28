<?php

/**
 * Formulario de perfil de acesso (criacao e edicao).
 *
 * @var array<string, mixed>|null $role
 * @var array<string, string> $errors
 */

$isEdit = $role !== null;
$action = $isEdit ? '/admin/roles/' . (int) $role['id'] : '/admin/roles';
$errors = $errors ?? [];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar perfil' : 'Novo perfil' ?></h1>
        <p class="page-subtitle">Defina o identificador e a descrição do perfil de acesso.</p>
    </div>
    <a href="/admin/roles" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados do perfil</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e($action) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Identificador *</label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            id="name"
                            name="name"
                            maxlength="50"
                            required
                            placeholder="ex: attendant"
                            value="<?= e($isEdit ? $role['name'] : old('name')) ?>"
                            <?= $isEdit && $role['name'] === 'admin' ? 'readonly' : '' ?>
                        >
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php else: ?>
                            <div class="form-text">Somente letras minúsculas, números, hífen ou sublinhado.</div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea
                            class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                            id="description"
                            name="description"
                            rows="3"
                            maxlength="255"
                            placeholder="Descreva as permissões deste perfil..."
                        ><?= e($isEdit ? ($role['description'] ?? '') : old('description')) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= e($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Criar perfil' ?>
                        </button>
                        <a href="/admin/roles" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h5 class="panel-title"><i class="bi bi-shield-check me-1 text-accent"></i> Perfis padrão</h5>
            </div>
            <div class="panel-body" style="font-size: 0.87rem;">
                <p class="mb-2"><strong>admin</strong> — acesso total (usuários, configs e todas as operações).</p>
                <p class="mb-0"><strong>librarian</strong> — acervo, leitores, empréstimos e relatórios.</p>
            </div>
        </div>
    </div>
</div>
