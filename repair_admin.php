<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'neonplayadmin@gmail.com')->first();
if ($user) {
    $user->password = Hash::make('12345678');
    $user->role = 'admin';
    $user->save();
    echo "Admin user updated successfully.\n";
} else {
    User::create([
        'name' => 'Neon Play Admin',
        'email' => 'neonplayadmin@gmail.com',
        'password' => Hash::make('12345678'),
        'role' => 'admin',
    ]);
    echo "Admin user created successfully.\n";
}
