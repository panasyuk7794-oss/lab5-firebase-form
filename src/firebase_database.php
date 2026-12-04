<?php
// src/firebase_database.php
declare(strict_types=1);
 
use Kreait\Firebase\Factory;
use Kreait\Firebase\Contract\Database;
 
function database(): Database
{
    static $db = null;
    if ($db === null) {
        $key    = $_ENV['FIREBASE_CREDENTIALS'] ?? '';
        $dbUrl  = $_ENV['FIREBASE_DATABASE_URL'] ?? '';
        $kpath  = dirname(__DIR__) . '/' . $key;
 
        if ($key === '' || $dbUrl === '' || !is_file($kpath)) {
            throw new RuntimeException('Невірний .env або немає service-account.json');
        }
 
        $factory = (new Factory)
            ->withServiceAccount($kpath)
            ->withDatabaseUri($dbUrl);
 
        $db = $factory->createDatabase();
    }
    return $db;
}
