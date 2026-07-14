<?php require_once __DIR__ . '/Store.php'; class AlphaServicephp { public function read($key) { return (new AlphaStorephp())->load($key); } }
