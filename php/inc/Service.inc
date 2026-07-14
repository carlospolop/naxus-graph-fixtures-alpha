<?php require_once __DIR__ . '/Store.inc'; class AlphaServiceinc { public function read($key) { return (new AlphaStoreinc())->load($key); } }
