<?php require_once __DIR__ . '/Store.php3'; class AlphaServicephp3 { public function read($key) { return (new AlphaStorephp3())->load($key); } }
