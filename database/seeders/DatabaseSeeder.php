<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Pastikan hanya ini yang ada di run():
        $this->call([
            PerpustakaanSeeder::class,
        ]);

        // JANGAN ADA kode lain yang mendeklarasikan class PerpustakaanSeeder di sini.
    }
}
