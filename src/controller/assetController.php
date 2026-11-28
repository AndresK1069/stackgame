<?php
/**
 * Sert les scripts JS stockés dans utils/js_bricks/scripts_escape_game/.
 * Ce dossier est hors de public/ : le navigateur ne peut pas y accéder directement,
 * ils sont donc distribués par cette route : GET /js/{nom}  (ex : /js/enigme -> enigme.js)
 * L'URL n'a volontairement pas d'extension, pour passer par le routeur quel que soit le serveur.
 */
class AssetController
{
    private const SCRIPTS_DIR = __DIR__ . '/../utils/js_bricks/scripts_escape_game';

    public function __construct(?PDO $pdo = null)
    {
    }

    /** URL d'un script (nom sans extension), avec un numéro de version pour éviter le cache périmé. */
    public static function scriptUrl(string $name): string
    {
        $path = self::SCRIPTS_DIR . '/' . $name . '.js';
        $version = is_file($path) ? filemtime($path) : 0;
        return BASE_URL . '/js/' . $name . '?v=' . $version;
    }

    public function serveScript(string $file): void   // $file = nom sans extension
    {
        // Seuls les scripts de jeu, et uniquement pour un utilisateur connecté
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            exit;
        }

        // Nom simple uniquement (lettres, chiffres, _) : pas de "../"
        if (!preg_match('/^[A-Za-z0-9_]+$/', $file)) {
            http_response_code(404);
            exit;
        }

        $path = self::SCRIPTS_DIR . '/' . $file . '.js';
        if (!is_file($path)) {
            http_response_code(404);
            exit;
        }

        $etag = '"' . md5_file($path) . '"';
        header('Content-Type: application/javascript; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-cache');
        header('ETag: ' . $etag);

        if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
            http_response_code(304);
            exit;
        }

        readfile($path);
        exit;
    }
}
