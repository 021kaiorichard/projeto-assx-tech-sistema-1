<?php

/**
 * Formulario de leitor.
 *
 * @var array<string, mixed>|null $reader
 * @var array<string, string> $errors
 */

$isEdit = $reader !== null;
$action = $isEdit ? '/leitores/' . (int) $reader['id'] : '/leitores';
$errors = $errors ?? [];

$statusChecked = $isEdit
    ? ((string) $reader['status'] === 'active')
    : (old('status', 'active') !== 'inactive');
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar leitor' : 'Novo leitor' ?></h1>
        <p class="page-subtitle">Dados de contato e identificação do leitor.</p>
    </div>
    <a href="/leitores" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados do leitor</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e($action) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="name" class="form-label">Nome completo *</label>
                            <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                   id="name" name="name" maxlength="120" required
                                   value="<?= e($isEdit ? $reader['name'] : old('name')) ?>">
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-5">
                            <label for="document" class="form-label">Documento (RG/CPF)</label>
                            <input type="text" class="form-control <?= isset($errors['document']) ? 'is-invalid' : '' ?>"
                                   id="document" name="document" maxlength="30"
                                   placeholder="ex: 12.345.678-9"
                                   value="<?= e($isEdit ? ($reader['document'] ?? '') : old('document')) ?>">
                            <?php if (isset($errors['document'])): ?>
                                <div class="invalid-feedback"><?= e($errors['document']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   id="email" name="email" maxlength="191"
                                   value="<?= e($isEdit ? ($reader['email'] ?? '') : old('email')) ?>">
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Telefone</label>
                            <input type="text" class="form-control" id="phone" name="phone" maxlength="30"
                                   placeholder="ex: (11) 99999-0000"
                                   value="<?= e($isEdit ? ($reader['phone'] ?? '') : old('phone')) ?>">
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Endereço</label>
                            <input type="text" class="form-control" id="address" name="address" maxlength="255"
                                   placeholder="Rua, número, bairro, cidade..."
                                   value="<?= e($isEdit ? ($reader['address'] ?? '') : old('address')) ?>">
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       id="status" name="status" value="active"
                                       <?= $statusChecked ? 'checked' : '' ?>>
                                <label class="form-check-label" for="status">
                                    Leitor ativo (pode realizar empréstimos)
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Cadastrar leitor' ?>
                        </button>
                        <a href="/leitores" class="btn btn-outline-secondary">Cancelar</a>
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
                    <li><i class="bi bi-check2 text-success me-1"></i> E-mail e documento são únicos quando informados.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> Leitores inativos não podem pegar empréstimos.</li>
                    <li><i class="bi bi-arrow-left-right text-accent me-1"></i> O nº de empréstimos aparece na listagem.</li>
                    <li><i class="bi bi-shield-lock text-accent me-1"></i> Leitores com empréstimo ativo não são excluídos.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
