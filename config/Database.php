<?php
/**
 * Database
 * Connexió a MySQL amb PDO mitjançant el patró Singleton:
 * només es crea una connexió per petició.
 */
class Database
{
    // Dades de connexió (XAMPP per defecte)
    private const HOST = 'localhost';
    private const DB   = 'mini_mvc';
    private const USER = 'root';
    private const PASS = '';

    /** Única instància de la classe */
    private static ?Database $instance = null;

    /** Connexió PDO */
    private PDO $connection;

    /**
     * Constructor privat: ningú pot fer "new Database()" des de fora.
     * @throws PDOException si no es pot connectar
     */
    private function __construct()
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB . ';charset=utf8mb4';
        $this->connection = new PDO($dsn, self::USER, self::PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    /** Evita clonar la instància */
    private function __clone() {}

    /**
     * Retorna l'única instància (la crea la primera vegada).
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retorna la connexió PDO.
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
