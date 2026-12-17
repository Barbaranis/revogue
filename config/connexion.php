<?php
// Configuration locale unique, non publiée sur GitHub.
function configuration(): array {
    $f = __DIR__ . '/local.php';
    if (!is_file($f)) throw new RuntimeException('Copiez config/exemple.php vers config/local.php et configurez MySQL.');
    return require $f;
}
function connexion(): PDO {
    $c = configuration();
    return new PDO('mysql:host='.$c['host'].';port='.$c['port'].';dbname='.$c['database'].';charset=utf8mb4', $c['user'], $c['password'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
}
