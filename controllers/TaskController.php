<?php
/**
 * TaskController
 * Lògica de control del CRUD de tasques: demana les dades al Model,
 * valida amb el Validator i tria la Vista.
 */
class TaskController
{
    /** Model (es crea només quan cal) */
    private ?Tasca $tasca = null;

    /** Retorna el model Tasca amb la connexió Singleton. */
    private function model(): Tasca
    {
        if ($this->tasca === null) {
            $pdo = Database::getInstance()->getConnection();
            $this->tasca = new Tasca($pdo);
        }
        return $this->tasca;
    }

    /** GET /tasques → llistat */
    public function index(): void
    {
        $tasques = [];
        try {
            $tasques = $this->model()->getAll();
        } catch (PDOException $e) {
            FlashMessages::add('error', "No s'han pogut carregar les tasques.");
        }
        $this->render('tasques/index', ['tasques' => $tasques]);
    }

    /** GET /tasques/create → formulari buit */
    public function create(): void
    {
        $this->render('tasques/create', ['nom' => '', 'error' => null]);
    }

    /** POST /tasques → processa la creació */
    public function store(): void
    {
        $nom   = trim($_POST['nom'] ?? '');
        $error = Validator::validateNom($nom);

        if ($error === null) {
            try {
                $this->model()->create($nom);
                FlashMessages::add('success', "Tasca creada correctament.");
                $this->redirect('/tasques');
            } catch (PDOException $e) {
                $error = "No s'ha pogut crear la tasca.";
            }
        }
        // Error: tornem al formulari amb el missatge i el que s'havia escrit
        $this->render('tasques/create', ['nom' => $nom, 'error' => $error]);
    }

    /** GET /tasques/{id}/edit → formulari amb les dades actuals */
    public function edit(string $id): void
    {
        $tasca = $this->findOr404($id);
        $this->render('tasques/edit', ['tasca' => $tasca, 'error' => null]);
    }

    /** POST /tasques/{id} → processa l'actualització */
    public function update(string $id): void
    {
        $tasca = $this->findOr404($id);
        $nom   = trim($_POST['nom'] ?? '');
        $error = Validator::validateNom($nom);

        if ($error === null) {
            try {
                $this->model()->update($tasca['id'], $nom);
                FlashMessages::add('success', "Tasca actualitzada correctament.");
                $this->redirect('/tasques');
            } catch (PDOException $e) {
                $error = "No s'ha pogut actualitzar la tasca.";
            }
        }
        // Error: tornem a l'edició amb el valor que s'havia escrit
        $tasca['nom'] = $nom;
        $this->render('tasques/edit', ['tasca' => $tasca, 'error' => $error]);
    }

    /** POST /tasques/{id}/delete → elimina la tasca */
    public function destroy(string $id): void
    {
        $tasca = $this->findOr404($id);
        try {
            $this->model()->delete($tasca['id']);
            FlashMessages::add('success', "Tasca eliminada correctament.");
        } catch (PDOException $e) {
            FlashMessages::add('error', "No s'ha pogut eliminar la tasca.");
        }
        $this->redirect('/tasques');
    }

    // ---------- Mètodes auxiliars (privats) ----------

    /**
     * Valida l'id de la ruta i busca la tasca.
     * Si l'id no és vàlid o la tasca no existeix, mostra el 404 i acaba.
     */
    private function findOr404(string $id): array
    {
        $idValid = Validator::validateId($id);
        $tasca = null;
        if ($idValid !== null) {
            try {
                $tasca = $this->model()->find($idValid);
            } catch (PDOException $e) {
                $tasca = null;
            }
        }
        if ($tasca === null) {
            (new HomeController())->notFound();
            exit;
        }
        return $tasca;
    }

    /** Carrega una vista passant-li les dades */
    private function render(string $vista, array $dades = []): void
    {
        extract($dades);
        require __DIR__ . "/../views/$vista.php";
    }

    /** Redirigeix (tenint en compte el basePath) i acaba */
    private function redirect(string $url): never
    {
        header('Location: ' . BASE_PATH . $url);
        exit;
    }
}
