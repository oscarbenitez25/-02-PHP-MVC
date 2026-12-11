<?php // views/home/index.php
$titol = 'Inici · Gestió de Tasques';
require __DIR__ . '/../layouts/header.php'; ?>

<div class="card shadow text-center mx-auto hover-up" style="max-width: 520px;">
    <div class="card-body py-5">
        <i class="bi bi-check2-square display-3 text-primary"></i>
        <h1 class="text-primary fw-bold mt-2">Mini MVC</h1>
        <p class="text-muted">Gestor de Tasques amb PHP i Bootstrap</p>
        <a href="<?= BASE_PATH ?>/tasques" class="btn btn-primary me-2"><i class="bi bi-list-ul"></i> Veure Tasques</a>
        <a href="<?= BASE_PATH ?>/tasques/create" class="btn btn-success"><i class="bi bi-plus-circle"></i> Nova Tasca</a>
    </div>
</div>

<div class="row justify-content-center g-3 mt-3">
    <div class="col-6 col-md-2"><div class="card text-center p-2 hover-up"><i class="bi bi-eye text-primary fs-3"></i><strong>Visualitzar</strong><small class="text-muted">Consulta totes les tasques</small></div></div>
    <div class="col-6 col-md-2"><div class="card text-center p-2 hover-up"><i class="bi bi-plus-square text-success fs-3"></i><strong>Crear</strong><small class="text-muted">Afegeix noves tasques</small></div></div>
    <div class="col-6 col-md-2"><div class="card text-center p-2 hover-up"><i class="bi bi-pencil-square text-warning fs-3"></i><strong>Editar</strong><small class="text-muted">Modifica tasques existents</small></div></div>
    <div class="col-6 col-md-2"><div class="card text-center p-2 hover-up"><i class="bi bi-trash text-danger fs-3"></i><strong>Eliminar</strong><small class="text-muted">Esborra tasques</small></div></div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
