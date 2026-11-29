<?php

abstract class BDD
{
    protected static ?PDO $pdo = null;

    public function __construct()
    {
        if (self::$pdo === null) {
            $cheminBase = __DIR__ . '/../../data/photo.sqlite';

            if (!is_file($cheminBase)) {
                die('Base des packs absente.');
            }

            self::$pdo = new PDO('sqlite:' . $cheminBase);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
    }
}
