<?php require_once __DIR__ . '/Store.php5'; class AlphaServicephp5 { public function read($key) { return (new AlphaStorephp5())->load($key); } }
