<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cancion;

class CancionSeeder extends Seeder
{
    public function run(): void
    {
        Cancion::create([
            'titulo' => 'Ciudad Mágica',
            'album' => 'Destinología',
            'letra' => 'Y supe que era el destino lo que nos unía...'
        ]);

        Cancion::create([
            'titulo' => 'La Melodía de Dios',
            'album' => 'Destinología',
            'letra' => 'Y si acaso no brillara el sol, te doy mi corazón...'
        ]);

        Cancion::create([
            'titulo' => 'Ella',
            'album' => 'Obsesionario',
            'letra' => 'Ella es tan buena y tan mala a la vez...'
        ]);
    }
}

