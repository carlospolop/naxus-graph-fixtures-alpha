<?php require_once __DIR__ . '/Store.profile'; class AlphaServiceprofile { public function read($key) { return (new AlphaStoreprofile())->load($key); } }
