<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'UNIVERSIDAD PERUANA UNION',
            'ruc' => '20138122256',
            'address' => 'Carretera Salida a Arequipa Km. 6 Chullunquiani, Av. Héroes de la Guerra del Pacífico, Juliaca 21100',
            'phone' => null
        ]);
    }
}
