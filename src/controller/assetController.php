<?php
class AssetController
{
    private const SCRIPTS_DIR = __DIR__ . '/../utils/js_bricks/scripts_escape_game';

    public function __construct(?PDO $pdo = null)
    {
    }

    public function serveScript(string $file): void
    {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            exit;
        }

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
