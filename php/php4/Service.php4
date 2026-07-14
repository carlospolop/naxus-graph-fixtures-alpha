<?php require_once __DIR__ . '/Store.php4'; class AlphaServicephp4 { public function read($key) { return (new AlphaStorephp4())->load($key); } }
