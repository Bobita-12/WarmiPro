<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Plan;
use App\Models\PlanFeature;
use App\Models\Biblioteca;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Verificar que el usuario sea admin
     */
    private function checkAdmin()
    {
        $usuarioRol = session('usuario_rol');
        if (!$usuarioRol || (int)$usuarioRol !== 3) {
            return false;
        }
        return true;
    }

    /**
     * Mostrar dashboard
     */
    public function dashboard(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        return view('pages.admin.dashboard');
    }

    /**
     * Gestión de usuarias
     */
    public function usuarios(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        
        // Excluir admins (rol 3) de la lista
        $usuarias = Usuario::where('id_role', '!=', 3)->get();
        $total = Usuario::where('id_role', '!=', 3)->count();
        $activas = Usuario::where('id_role', '!=', 3)->where('id_estado', 1)->count();
        $inactivas = Usuario::where('id_role', '!=', 3)->where('id_estado', '!=', 1)->count();
        
        return view('pages.admin.usuarios', compact('usuarias', 'total', 'activas', 'inactivas'));
    }

    /**
     * Crear nuevo usuario
     */
    public function crearUsuario(Request $request): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        try {
            $validated = $request->validate([
                'dni' => 'required|string|size:8|unique:usuarios,dni',
                'nombres' => 'required|string|max:100',
                'apellidos' => 'required|string|max:100',
                'correo' => 'required|email|unique:usuarios,correo',
                'telefono' => 'required|string|size:9|unique:usuarios,telefono',
                'pin' => 'required|string|size:6|regex:/^\d{6}$/',
                'id_estado' => 'required|in:1,2,3',
                'id_role' => 'required|in:1,2',
            ]);

            // Hash del PIN
            $validated['pin_hash'] = Hash::make($validated['pin']);
            unset($validated['pin']);
            
            Usuario::create($validated);
            return response()->json(['success' => true, 'message' => 'Usuario creado exitosamente']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear usuario: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar usuario
     */
    public function actualizarUsuario(Request $request, $id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // No permitir editar admins
        if ($usuario->id_role === 3) {
            return response()->json(['error' => 'No puedes editar administradores'], 403);
        }

        try {
            // Validación dinámica - solo valida campos que vienen en la request
            $rules = [];
            
            if ($request->has('dni')) {
                $rules['dni'] = 'required|string|size:8|unique:usuarios,dni,' . $id . ',id_usuario';
            }
            if ($request->has('nombres')) {
                $rules['nombres'] = 'required|string|max:100';
            }
            if ($request->has('apellidos')) {
                $rules['apellidos'] = 'required|string|max:100';
            }
            if ($request->has('correo')) {
                $rules['correo'] = 'required|email|unique:usuarios,correo,' . $id . ',id_usuario';
            }
            if ($request->has('telefono')) {
                $rules['telefono'] = 'required|string|size:9|unique:usuarios,telefono,' . $id . ',id_usuario';
            }
            if ($request->has('pin')) {
                $rules['pin'] = 'required|string|size:6|regex:/^\d{6}$/';
            }
            if ($request->has('id_estado')) {
                $rules['id_estado'] = 'required|in:1,2,3';
            }
            if ($request->has('id_role')) {
                $rules['id_role'] = 'required|in:1,2';
            }

            $validated = $request->validate($rules);

            // Hash del PIN si viene en la request
            if (isset($validated['pin'])) {
                $validated['pin_hash'] = Hash::make($validated['pin']);
                unset($validated['pin']);
            }

            $usuario->update($validated);
            return response()->json(['success' => true, 'message' => 'Usuario actualizado']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar usuario: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar usuario
     */
    public function eliminarUsuario($id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // No permitir eliminar admins
        if ($usuario->id_role === 3) {
            return response()->json(['error' => 'No puedes eliminar administradores'], 403);
        }

        $usuario->delete();
        return response()->json(['success' => true, 'message' => 'Usuario eliminado']);
    }

    /**
     * Gestión de productos
     */
    public function productos(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        return view('pages.admin.productos');
    }

    /**
     * Gestión de planes
     */
    public function planes(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        
        $planes = Plan::orderBy('id_plan')->get();
        
        // Calcular estadísticas
        $totalSuscriptores = 0;
        $ingresosMRC = 0;
        
        foreach ($planes as $plan) {
            $suscriptores = $plan->contarSuscriptores();
            $totalSuscriptores += $suscriptores;
            $ingresosMRC += $plan->precio * $suscriptores;
        }
        
        $tasaRenovacion = 94; // Placeholder
        
        return view('pages.admin.planes', compact('planes', 'totalSuscriptores', 'ingresosMRC', 'tasaRenovacion'));
    }

    /**
     * Actualizar plan
     */
    public function actualizarPlan(Request $request, $id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $plan = Plan::find($id);
        if (!$plan) {
            return response()->json(['error' => 'Plan no encontrado'], 404);
        }

        try {
            $validated = $request->validate([
                'nombre' => 'sometimes|string|max:100|unique:planes,nombre,' . $id . ',id_plan',
                'descripcion' => 'sometimes|string|max:500',
                'precio' => 'sometimes|numeric|min:0',
                'duracion_meses' => 'sometimes|nullable|integer|min:1',
            ]);

            $plan->update($validated);
            return response()->json(['success' => true, 'message' => 'Plan actualizado']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar plan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Crear nuevo plan
     */
    public function crearPlan(Request $request): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:100|unique:planes,nombre',
                'descripcion' => 'required|string|max:500',
                'precio' => 'required|numeric|min:0',
                'duracion_meses' => 'sometimes|nullable|integer|min:1'
            ]);

            $plan = Plan::create($validated);
            return response()->json(['success' => true, 'message' => 'Plan creado exitosamente', 'id' => $plan->id_plan]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear plan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar plan
     */
    public function eliminarPlan($id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $plan = Plan::find($id);
        if (!$plan) {
            return response()->json(['error' => 'Plan no encontrado'], 404);
        }

        // No permitir eliminar si tiene suscriptores
        if ($plan->contarSuscriptores() > 0) {
            return response()->json(['error' => 'No puedes eliminar un plan con suscriptores'], 400);
        }

        $plan->delete();
        return response()->json(['success' => true, 'message' => 'Plan eliminado']);
    }

    /**
     * Gestión de biblioteca
     */
    public function biblioteca(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        
        $recursos = Biblioteca::all();
        $totalRecursos = $recursos->count();
        $tipoMasPopular = $recursos->groupBy('tipo')->map->count()->sortDesc()->keys()->first() ?? 'No disponible';
        
        return view('pages.admin.biblioteca', [
            'recursos' => $recursos,
            'totalRecursos' => $totalRecursos,
            'tipoMasPopular' => $tipoMasPopular
        ]);
    }
    
    /**
     * Crear nuevo recurso en la biblioteca
     */
    public function crearRecurso(Request $request): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        
        try {
            $validado = $request->validate([
                'titulo' => 'required|string|max:150',
                'descripcion' => 'nullable|string',
                'tipo' => 'required|string|in:articulo,video,documento,audio',
                'autor' => 'required|string|max:100',
                'enlace' => 'nullable|url'
            ]);
            
            $validado['id_estado'] = 1;
            $validado['fecha_publicacion'] = now()->format('Y-m-d');
            
            Biblioteca::create($validado);
            
            return response()->json([
                'success' => true,
                'message' => 'Recurso creado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al crear el recurso: ' . $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Actualizar recurso
     */
    public function actualizarRecurso(Request $request, $id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        
        try {
            $recurso = Biblioteca::where('id_recurso', $id)->first();
            
            if (!$recurso) {
                return response()->json(['error' => 'Recurso no encontrado'], 404);
            }
            
            $validado = $request->validate([
                'titulo' => 'required|string|max:150',
                'descripcion' => 'nullable|string',
                'tipo' => 'required|string|in:articulo,video,documento,audio',
                'autor' => 'required|string|max:100',
                'enlace' => 'nullable|url'
            ]);
            
            $recurso->update($validado);
            
            return response()->json([
                'success' => true,
                'message' => 'Recurso actualizado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al actualizar el recurso: ' . $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Eliminar recurso
     */
    public function eliminarRecurso($id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }
        
        try {
            $recurso = Biblioteca::where('id_recurso', $id)->first();
            
            if (!$recurso) {
                return response()->json(['error' => 'Recurso no encontrado'], 404);
            }
            
            $recurso->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Recurso eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el recurso: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Gestión de eventos
     */
    public function eventos(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        return view('pages.admin.eventos');
    }

    /**
     * Configuración
     */
    public function configuracion(): View
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        return view('pages.admin.configuracion');
    }
}

