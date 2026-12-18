<?php
// Default XAMPP configuration. Override locally in config/local.php if necessary.
return array_replace([
    'host' => '127.0.0.1',
    'port' => 3306,
    'user' => 'root',
    'password' => '',
    'database' => 'curtain_shop_ft',
], is_file(__DIR__.'/local.php') ? require __DIR__.'/local.php' : []);
