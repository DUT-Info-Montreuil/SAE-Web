<?php

abstract class BDD
{
    protected static ?PDO $pdo = null;

    public function __construct()
    {
        if (self::$pdo === null) {
            $chemin = getenv('REMEMBER_BASE') ?: __DIR__ . '/../../data/remember.sqlite';

            if (!is_file($chemin)) {
                throw new RuntimeException('Base absente. Exécutez scripts/initialiser.php.');
            }

            self::$pdo = new PDO('sqlite:' . $chemin);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
            self::$pdo->exec('PRAGMA busy_timeout = 5000');
        }
    }
}
