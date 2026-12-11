<?php // views/tasques/create.php
$titol = 'Nova tasca';
require __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/"><i class="bi bi-house-door-fill"></i> Inici</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/tasques">Tasques</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nova Tasca</li>
    </ol>
</nav>

<h1 class="h3"><i class="bi bi-plus-circle text-success"></i> Nova Tasca</h1>
<p class="text-muted">Afegeix una nova tasca a la llista</p>

<div class="card shadow-sm mx-auto" style="max-width: 520px;">
    <div class="card-header bg-success text-white"><i class="bi bi-card-text"></i> Informació de la Tasca</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_PATH ?>/tasques" novalidate>
            <div class="mb-3">
                <label for="nom" class="form-label"><i class="bi bi-tag"></i> Nom de la Tasca *</label>
                <input type="text" class="form-control <?= !empty($error) ? 'is-invalid' : '' ?>" id="nom" name="nom"
                       placeholder="Escriu el nom de la tasca..." value="<?= htmlspecialchars($nom ?? '') ?>">
                <?php if (!empty($error)): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <div class="form-text">Màxim 255 caràcters</div>
            </div>
            <div class="text-end">
                <a href="<?= BASE_PATH ?>/tasques" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancel·lar</a>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Guardar Tasca</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
