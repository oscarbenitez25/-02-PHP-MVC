<?php
/**
 * Tasca (Model)
 * Gestiona les dades de la taula "tasques". Només llegeix i escriu dades:
 * no fa echo ni decideix què es mostra.
 */
class Tasca
{
    private PDO $db;

    /**
     * Rep la connexió des de fora (injecció de dependències).
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retorna totes les tasques (les més noves primer).
     * @return array llista de tasques [id, nom]
     */
    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM tasques ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Busca una tasca pel seu id.
     * @return array|null la tasca, o null si no existeix
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM tasques WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Crea una tasca nova.
     */
    public function create(string $nom): void
    {
        $stmt = $this->db->prepare("INSERT INTO tasques (nom) VALUES (:nom)");
        $stmt->execute(['nom' => $nom]);
    }

    /**
     * Actualitza el nom d'una tasca.
     */
    public function update(int $id, string $nom): void
    {
        $stmt = $this->db->prepare("UPDATE tasques SET nom = :nom WHERE id = :id");
        $stmt->execute(['nom' => $nom, 'id' => $id]);
    }

    /**
     * Elimina una tasca.
     */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM tasques WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}
