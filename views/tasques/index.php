<?php // views/tasques/index.php
$titol = 'Llistat de tasques';
require __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/"><i class="bi bi-house-door-fill"></i> Inici</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tasques</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3"><i class="bi bi-list-ul"></i> Llistat de tasques</h1>
    <a href="<?= BASE_PATH ?>/tasques/create" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nova Tasca</a>
</div>

<?php if (empty($tasques)): ?>
    <!-- Empty state -->
    <div class="text-center py-5 border rounded bg-white">
        <i class="bi bi-inbox display-3 text-secondary"></i>
        <h4 class="mt-2">No hi ha tasques</h4>
        <p class="text-muted">Encara no has creat cap tasca.</p>
        <a href="<?= BASE_PATH ?>/tasques/create" class="btn btn-success"><i class="bi bi-plus-circle"></i> Crea la primera</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover bg-white align-middle">
            <thead class="table-primary">
                <tr><th>ID</th><th>Nom de la Tasca</th><th>Accions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($tasques as $t): ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= (int) $t['id'] ?></span></td>
                    <td class="fw-bold"><?= htmlspecialchars($t['nom']) ?></td>
                    <td>
                        <a href="<?= BASE_PATH ?>/tasques/<?= (int) $t['id'] ?>/edit" class="btn btn-sm btn-warning" title="Editar"><i class="bi bi-pencil-fill"></i></a>
                        <form method="POST" action="<?= BASE_PATH ?>/tasques/<?= (int) $t['id'] ?>/delete" class="d-inline"
                              data-nom="<?= htmlspecialchars($t['nom']) ?>"
                              onsubmit="return confirm('Estàs segur que vols eliminar la tasca \'' + this.dataset.nom + '\'?')">
                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="alert alert-info"><i class="bi bi-info-circle"></i> <strong>Total:</strong> <?= count($tasques) ?> tasques registrades</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
