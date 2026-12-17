<?php

class Liens
{
    public static function suivi(string $code): string
    {
        $base = getenv('REMEMBER_URL');

        if (!$base) {
            $port = (int) ($_SERVER['SERVER_PORT'] ?? 80);
            $dossier = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
            $base = 'http://127.0.0.1' . ($port === 80 ? '' : ':' . $port) . rtrim($dossier, '/.');
        }

        if (!filter_var($base, FILTER_VALIDATE_URL) || !in_array(parse_url($base, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new RuntimeException('REMEMBER_URL doit être une adresse HTTP ou HTTPS complète.');
        }

        return rtrim($base, '/') . '/index.php?module=suivi&code=' . rawurlencode($code);
    }
}
