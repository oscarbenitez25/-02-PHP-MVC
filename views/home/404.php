<?php // views/home/404.php
$titol = '404 - Pàgina no trobada';
require __DIR__ . '/../layouts/header.php'; ?>

<div class="card border-danger shadow mx-auto" style="max-width: 560px;">
    <div class="card-header bg-danger text-white">
        <i class="bi bi-exclamation-triangle"></i> 404 - Pàgina no trobada
    </div>
    <div class="card-body text-center py-4">
        <i class="bi bi-question-circle display-4 text-secondary"></i>
        <h4 class="mt-2">Ups! Aquesta pàgina no existeix</h4>
        <p class="text-muted">La pàgina que cerques pot haver estat eliminada, canviada de nom o no estar disponible temporalment.</p>
        <a href="<?= BASE_PATH ?>/" class="btn btn-primary"><i class="bi bi-house-door"></i> Tornar a l'inici</a>
        <a href="<?= BASE_PATH ?>/tasques" class="btn btn-outline-primary"><i class="bi bi-list-ul"></i> Veure tasques</a>
        <div class="alert alert-light border text-start mt-4 mb-0 small">
            <strong><i class="bi bi-lightbulb"></i> Què pots fer?</strong>
            <ul class="mb-0">
                <li>Comprova que l'URL sigui correcta</li>
                <li>Torna a la pàgina principal</li>
                <li>Explora les tasques disponibles</li>
            </ul>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
