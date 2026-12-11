<?php // views/tasques/edit.php
$titol = 'Editar tasca #' . (int) $tasca['id'];
require __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/"><i class="bi bi-house-door-fill"></i> Inici</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/tasques">Tasques</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar Tasca #<?= (int) $tasca['id'] ?></li>
    </ol>
</nav>

<h1 class="h3"><i class="bi bi-pencil-square text-warning"></i> Editar Tasca</h1>
<p class="text-muted">Modifica la informació de la tasca</p>

<div class="card shadow-sm mx-auto" style="max-width: 520px;">
    <div class="card-header bg-warning"><i class="bi bi-card-text"></i> Tasca #<?= (int) $tasca['id'] ?></div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_PATH ?>/tasques/<?= (int) $tasca['id'] ?>" novalidate>
            <div class="mb-3">
                <label for="nom" class="form-label"><i class="bi bi-tag"></i> Nom de la Tasca *</label>
                <input type="text" class="form-control <?= !empty($error) ? 'is-invalid' : '' ?>" id="nom" name="nom"
                       value="<?= htmlspecialchars($tasca['nom']) ?>">
                <?php if (!empty($error)): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <div class="form-text">Màxim 255 caràcters</div>
            </div>
            <div class="text-end">
                <a href="<?= BASE_PATH ?>/tasques" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancel·lar</a>
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle"></i> Actualitzar Tasca</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
