<?php

namespace Database\Seeders;

use App\Models\Evento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Eventos próximos
        Evento::create([
            'titulo' => 'Taller de Defensa Emocional',
            'descripcion' => 'Aprende técnicas para gestionar tus emociones y fortalecer tu resiliencia.',
            'fecha_inicio' => now()->addDays(5)->setHour(10)->setMinute(0),
            'fecha_fin' => now()->addDays(5)->setHour(12)->setMinute(0),
            'lugar' => 'Ica',
            'cupo' => 50,
            'costo' => 0.00,
            'id_estado' => 1,
        ]);

        Evento::create([
            'titulo' => 'Lanzamiento en Comunidades Rurales',
            'descripcion' => 'Llevamos WARMI 360 a nuevas comunidades para ampliar nuestro impacto.',
            'fecha_inicio' => now()->addDays(12)->setHour(14)->setMinute(0),
            'fecha_fin' => now()->addDays(12)->setHour(17)->setMinute(0),
            'lugar' => 'Virtual',
            'cupo' => 100,
            'costo' => 0.00,
            'id_estado' => 1,
        ]);

        Evento::create([
            'titulo' => 'Webinar: Finanzas para Emprendedoras',
            'descripcion' => 'Aprende a gestionar tu negocio y alcanzar la independencia económica.',
            'fecha_inicio' => now()->addDays(20)->setHour(18)->setMinute(0),
            'fecha_fin' => now()->addDays(20)->setHour(19)->setMinute(30),
            'lugar' => 'Virtual',
            'cupo' => 200,
            'costo' => 0.00,
            'id_estado' => 1,
        ]);

        // Eventos pasados
        Evento::create([
            'titulo' => 'Taller de Seguridad Digital',
            'descripcion' => 'Aprendimos a protegernos en línea y a identificar riesgos digitales.',
            'fecha_inicio' => now()->subDays(30)->setHour(15)->setMinute(0),
            'fecha_fin' => now()->subDays(30)->setHour(17)->setMinute(0),
            'lugar' => 'Ica',
            'cupo' => 45,
            'costo' => 0.00,
            'id_estado' => 1,
        ]);

        Evento::create([
            'titulo' => 'Charla: El Poder del Amor Propio',
            'descripcion' => 'Una tarde de conexión y reencuentro con nuestra fuerza interior.',
            'fecha_inicio' => now()->subDays(60)->setHour(16)->setMinute(0),
            'fecha_fin' => now()->subDays(60)->setHour(18)->setMinute(0),
            'lugar' => 'Lima',
            'cupo' => 80,
            'costo' => 0.00,
            'id_estado' => 1,
        ]);

        Evento::create([
            'titulo' => 'Encuentro de Sororidad',
            'descripcion' => 'Celebramos nuestros lazos y fortalecimos nuestra red de apoyo mutuo.',
            'fecha_inicio' => now()->subDays(90)->setHour(14)->setMinute(0),
            'fecha_fin' => now()->subDays(90)->setHour(17)->setMinute(0),
            'lugar' => 'Cusco',
            'cupo' => 60,
            'costo' => 0.00,
            'id_estado' => 1,
        ]);
    }
}
