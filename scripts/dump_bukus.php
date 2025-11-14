<?php
$project = dirname(__DIR__);
require $project . '/vendor/autoload.php';
$app = require $project . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Buku;

$rows = Buku::select('id','judul','cover_buku')->get()->toArray();
echo json_encode($rows, JSON_PRETTY_PRINT);
