<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AiUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run()
{
    \App\Models\User::create([
        'name' => 'Gemini AI',
        'email' => 'ai@agente.com',
        'password' => bcrypt('secret123'), // No se usará para loguear
        'avatar' => null // O una URL de un robot
    ]);
}
}
