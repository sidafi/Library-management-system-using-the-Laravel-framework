<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'Users: ';
foreach(\App\Models\User::all() as $user) {
    echo $user->name . ' (' . $user->email . ') - Roles: ';
    foreach($user->roles as $role) {
        echo $role->name . ', ';
    }
    echo PHP_EOL;
}
echo PHP_EOL;
