<?php
 
require __DIR__.'/vendor/autoload.php';
 
$app = require_once __DIR__.'/bootstrap/app.php';
 
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
 
// Replace 'key:generate' with the command you want
$code = $kernel->call('optimize');
 
echo $kernel->output();
 