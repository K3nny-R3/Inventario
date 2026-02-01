<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\categoria;
use App\Models\proveedor;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        categoria::create(['nombre' => 'Electrónica']);
        categoria::create(['nombre' => 'Ropa']);
        categoria::create(['nombre' => 'Hogar']);
        categoria::create(['nombre' => 'Juguetes']);
        categoria::create(['nombre' => 'Libros']);

        proveedor::create(['nombre' => 'Proveedor A']);
        proveedor::create(['nombre' => 'Proveedor B']);
        proveedor::create(['nombre' => 'Proveedor C']);
        proveedor::create(['nombre' => 'Proveedor D']);
        proveedor::create(['nombre' => 'Proveedor E']);
    }
}
