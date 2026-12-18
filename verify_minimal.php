<?php
require __DIR__.'/vendor/autoload.php';

// Use Laravel's own bootstrap
$app = require __DIR__.'/bootstrap/app.php';
$laravel = $app;
$kernel = $laravel->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Use DB facade
$db = \Illuminate\Support\Facades\DB::connection();
$driver = $db->getDriverName();
echo "Database driver: $driver\n";

// Get database name from config
$config = \Illuminate\Support\Facades\Config::get('database.connections.mysql');
$dbName = $config['database'];
echo "Database name: $dbName\n";

// Check current record counts
echo "\n--- Current Record Counts ---\n";
foreach (['users','properties','roles','permissions','organizations','wards','municipalities'] as $t) {
    $c = \Illuminate\Support\Facades\DB::table($t)->count();
    echo "  $t: $c\n";
}