<?php
/**
 * Validator
 * Tota la lògica de validació: dades dels formularis i paràmetres de la ruta.
 */
class Validator
{
    /**
     * Valida el nom d'una tasca: obligatori (després de trim) i màxim 255 caràcters.
     * @return string|null missatge d'error, o null si és correcte
     */
    public static function validateNom(string $nom): ?string
    {
        $nom = trim($nom);
        if ($nom === '') {
            return "El nom de la tasca és obligatori.";
        }
        if (mb_strlen($nom) > 255) {
            return "El nom no pot tenir més de 255 caràcters.";
        }
        return null;
    }

    /**
     * Valida l'id de la ruta: ha de ser un enter positiu.
     * @return int|null l'id com a enter, o null si no és vàlid
     */
    public static function validateId(string $id): ?int
    {
        if (!ctype_digit($id)) {
            return null;
        }
        $id = (int) $id;
        return $id > 0 ? $id : null;
    }
}
