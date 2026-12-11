<?php
/**
 * FlashMessages
 * Missatges guardats a la sessió que es mostren un sol cop.
 * Tipus: success, error, warning, info (s'integren amb les alertes de Bootstrap).
 */
class FlashMessages
{
    /** Tipus permesos => classe d'alerta de Bootstrap */
    private const TYPES = [
        'success' => 'success',
        'error'   => 'danger',
        'warning' => 'warning',
        'info'    => 'info',
    ];

    /** Iniciem la sessió si encara no està iniciada */
    private static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Afegeix un missatge a la sessió.
     */
    public static function add(string $type, string $message): void
    {
        self::start();
        if (!isset(self::TYPES[$type])) {
            $type = 'info';
        }
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /**
     * Retorna l'HTML dels missatges pendents i els esborra de la sessió
     * (així només es mostren un cop).
     */
    public static function render(): string
    {
        self::start();
        $html = '';
        foreach ($_SESSION['flash'] ?? [] as $flash) {
            $classe = self::TYPES[$flash['type']];
            $html .= '<div class="alert alert-' . $classe . ' alert-dismissible fade show" role="alert">'
                   . htmlspecialchars($flash['message'])
                   . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tanca"></button>'
                   . '</div>';
        }
        unset($_SESSION['flash']);
        return $html;
    }
}
