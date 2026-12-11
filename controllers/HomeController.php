<?php
/**
 * HomeController
 * Pàgina principal i pàgina 404.
 */
class HomeController
{
    /** GET / → pàgina principal */
    public function index(): void
    {
        $this->render('home/index');
    }

    /** Pàgina 404 (ruta inexistent o tasca que no existeix) */
    public function notFound(): void
    {
        http_response_code(404);
        $this->render('home/404');
    }

    /** Carrega una vista passant-li les dades */
    private function render(string $vista, array $dades = []): void
    {
        extract($dades);
        require __DIR__ . "/../views/$vista.php";
    }
}
