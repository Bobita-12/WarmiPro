<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventosController extends Controller
{
    public function index(): View
    {
        $proximosEventos = [
            [
                'day' => '16',
                'month' => 'Sep',
                'title' => 'Taller de Defensa Emocional',
                'description' => 'Aprende técnicas para gestionar tus emociones y fortalecer tu resiliencia en Ica.',
                'modal_id' => 'inscripcion-taller',
                'delay' => '0.3s',
            ],
            [
                'day' => '23',
                'month' => 'Sep',
                'title' => 'Lanzamiento en Comunidades Rurales',
                'description' => 'Llevamos WARMI 360 a nuevas comunidades para ampliar nuestro impacto.',
                'modal_id' => 'info-lanzamiento',
                'delay' => '0.5s',
            ],
            [
                'day' => '05',
                'month' => 'Oct',
                'title' => 'Webinar: Finanzas para Emprendedoras',
                'description' => 'Virtual. Aprende a gestionar tu negocio y alcanzar la independencia económica.',
                'modal_id' => 'inscripcion-webinar',
                'delay' => '0.7s',
            ],
        ];

        $eventosPasados = [
            [
                'date' => 'Agosto 2025',
                'image' => 'https://revistaseguridad360.com/wp-content/uploads/2022/03/seguridad-digital-1.jpg',
                'title' => 'Taller de Seguridad Digital',
                'description' => 'Aprendimos a protegernos en línea y a identificar riesgos digitales.',
                'delay' => '0.3s',
            ],
            [
                'date' => 'Julio 2025',
                'image' => 'https://tse1.mm.bing.net/th/id/OIP.Y2wLs56uJWb-9GYLPAwJdAHaEK?rs=1&pid=ImgDetMain&o=7&rm=33',
                'title' => 'Charla: El Poder del Amor Propio',
                'description' => 'Una tarde de conexión y reencuentro con nuestra fuerza interior.',
                'delay' => '0.5s',
            ],
            [
                'date' => 'Junio 2025',
                'image' => 'https://tse3.mm.bing.net/th/id/OIP.AhvZJ7Cx9lXc-hYY4DpDVQHaEe?w=1160&h=700&rs=1&pid=ImgDetMain&o=7&rm=3',
                'title' => 'Encuentro de Sororidad',
                'description' => 'Celebramos nuestros lazos y fortalecimos nuestra red de apoyo mutuo.',
                'delay' => '0.7s',
            ],
        ];

        return view('pages.eventos', compact('proximosEventos', 'eventosPasados'));
    }

    /**
     * Admin view for managing events
     */
    public function adminIndex(): View
    {
        // Verificar que el usuario sea admin
        $usuarioRol = session('usuario_rol');
        if (!$usuarioRol || (int)$usuarioRol !== 3) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        $eventos = Evento::with('estado')->get();
        $proximosEventos = $eventos->filter(fn($e) => Carbon::parse($e->fecha_inicio)->isFuture());
        $eventosPassados = $eventos->filter(fn($e) => Carbon::parse($e->fecha_inicio)->isPast());

        return view('pages.admin.eventos', compact('eventos', 'proximosEventos', 'eventosPassados'));
    }

    /**
     * Store a newly created event
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'fecha' => 'required|date_format:Y-m-d',
                'hora' => 'required|date_format:H:i',
                'descripcion' => 'nullable|string',
            ]);

            // Combinar fecha y hora
            $fechaInicio = $validated['fecha'] . ' ' . $validated['hora'] . ':00';
            
            $evento = Evento::create([
                'titulo' => $validated['titulo'],
                'fecha_inicio' => $fechaInicio,
                'descripcion' => $validated['descripcion'] ?? '',
                'id_estado' => 1,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Evento creado exitosamente',
                'evento_id' => (int) $evento->id_evento
            ], 201);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validación fallida',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al guardar'
            ], 500);
        }
    }

    /**
     * Update the specified event
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'fecha' => 'required|date_format:Y-m-d',
                'hora' => 'required|date_format:H:i',
                'descripcion' => 'nullable|string',
            ]);

            $evento = Evento::findOrFail($id);
            
            // Combinar fecha y hora
            $fechaInicio = $validated['fecha'] . ' ' . $validated['hora'] . ':00';

            $evento->update([
                'titulo' => $validated['titulo'],
                'fecha_inicio' => $fechaInicio,
                'descripcion' => $validated['descripcion'] ?? '',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Evento actualizado exitosamente'
            ], 200);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validación fallida',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al guardar'
            ], 500);
        }
    }

    /**
     * Delete the specified event
     */
    public function destroy($id): JsonResponse
    {
        try {
            $evento = Evento::findOrFail($id);
            $evento->delete();

            return response()->json([
                'success' => true,
                'message' => 'Evento eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
