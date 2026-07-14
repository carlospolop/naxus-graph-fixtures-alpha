<?php require_once __DIR__ . '/Service.profile'; function alpha_profile_main() { return (new AlphaServiceprofile())->read('health'); }
