<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DescargasController extends Controller
{
    public function index(): View
    {
        $pilares = [
            [
                'icono' => 'fa-bell',
                'numero' => '1',
                'titulo' => 'Botón de Emergencia',
                'descripcion' => 'Envía alertas con tu ubicación a contactos de confianza y centros de ayuda.'
            ],
            [
                'icono' => 'fa-map-marked-alt',
                'numero' => '2',
                'titulo' => 'Mapa Seguro',
                'descripcion' => 'Identifica zonas seguras y rutas recomendadas en tiempo real.'
            ],
            [
                'icono' => 'fa-users',
                'numero' => '3',
                'titulo' => 'Comunidad Activa',
                'descripcion' => 'Conecta con otras mujeres, comparte experiencias y recibe apoyo.'
            ],
            [
                'icono' => 'fa-book-open',
                'numero' => '4',
                'titulo' => 'Educación Integral',
                'descripcion' => 'Accede a contenidos sobre derechos, salud emocional y empoderamiento.'
            ],
        ];

        return view('pages.descargas', compact('pilares'));
    }
}
