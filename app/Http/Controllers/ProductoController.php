<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProductoController extends Controller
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
     * Mostrar gestión de productos
     */
    public function index(Request $request)
    {
        if (!$this->checkAdmin()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }
        
        // Obtener productos con categorías
        $productos = Producto::with('categoria')->get();
        $categorias = Categoria::all();
        
        // Calcular estadísticas
        $totalProductos = $productos->count();
        $stockBajo = $productos->where('stock', '<', 10)->count();
        $ventasEsteMes = 0; // Placeholder - se calcula desde pedidos si es necesario
        
        $data = [
            'productos' => $productos,
            'categorias' => $categorias,
            'totalProductos' => $totalProductos,
            'stockBajo' => $stockBajo,
            'ventasEsteMes' => $ventasEsteMes
        ];
        
        // Check if this is an AJAX/fetch request (only by explicit header)
        // This is a fetch request ONLY if X-Requested-With header is present
        if ($request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json($data);
        }
        
        // Default: return the HTML view
        return view('admin.productos', $data);
    }

    /**
     * Mostrar un producto específico
     */
    public function show($id)
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $producto = Producto::with('categoria')->where('id_producto', $id)->first();
        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        return response()->json($producto);
    }

    /**
     * Crear nuevo producto
     */
    public function store(Request $request): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:100',
                'descripcion' => 'nullable|string|max:500',
                'precio' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'id_categoria' => 'required|exists:categorias,id_categoria',
                'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'id_estado' => 'required|in:1,2,3',
            ]);

            // Procesar imagen si existe
            $rutaImagen = null;
            if ($request->hasFile('imagen')) {
                $archivo = $request->file('imagen');
                $nombreArchivo = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $archivo->getClientOriginalName());
                $rutaImagen = $archivo->storeAs('productos', $nombreArchivo, 'public');
            } elseif ($request->has('imagen_url') && $request->imagen_url) {
                $rutaImagen = $request->imagen_url;
            }

            $validated['imagen'] = $rutaImagen;
            Producto::create($validated);
            
            return response()->json(['success' => true, 'message' => 'Producto creado exitosamente']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear producto: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar producto
     */
    public function update(Request $request, $id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $producto = Producto::where('id_producto', $id)->first();
        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        try {
            // Validación dinámica
            $rules = [];
            
            if ($request->has('nombre')) {
                $rules['nombre'] = 'required|string|max:100';
            }
            if ($request->has('descripcion')) {
                $rules['descripcion'] = 'nullable|string|max:500';
            }
            if ($request->has('precio')) {
                $rules['precio'] = 'required|numeric|min:0';
            }
            if ($request->has('stock')) {
                $rules['stock'] = 'required|integer|min:0';
            }
            if ($request->has('id_categoria')) {
                $rules['id_categoria'] = 'required|exists:categorias,id_categoria';
            }
            if ($request->hasFile('imagen')) {
                $rules['imagen'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
            }
            if ($request->has('id_estado')) {
                $rules['id_estado'] = 'required|in:1,2,3';
            }

            $validated = $request->validate($rules);

            // Procesar imagen si existe
            if ($request->hasFile('imagen')) {
                // Eliminar imagen anterior si existe
                if ($producto->imagen && \Storage::disk('public')->exists($producto->imagen)) {
                    \Storage::disk('public')->delete($producto->imagen);
                }
                
                $archivo = $request->file('imagen');
                $nombreArchivo = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $archivo->getClientOriginalName());
                $validated['imagen'] = $archivo->storeAs('productos', $nombreArchivo, 'public');
            } elseif ($request->has('imagen_url') && $request->imagen_url) {
                $validated['imagen'] = $request->imagen_url;
            }

            $producto->update($validated);
            
            return response()->json(['success' => true, 'message' => 'Producto actualizado']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar producto: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar producto
     */
    public function destroy($id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $producto = Producto::where('id_producto', $id)->first();
        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        // Eliminar imagen si existe
        if ($producto->imagen && \Storage::disk('public')->exists($producto->imagen)) {
            \Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();
        return response()->json(['success' => true, 'message' => 'Producto eliminado']);
    }

    /**
     * Crear nueva categoría
     */
    public function storeCategoria(Request $request): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:100|unique:categorias,nombre',
                'descripcion' => 'nullable|string|max:500',
            ]);

            Categoria::create($validated);
            return response()->json(['success' => true, 'message' => 'Categoría creada exitosamente']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Validación fallida: ' . json_encode($e->errors())], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear categoría: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Eliminar categoría
     */
    public function destroyCategoria($id): JsonResponse
    {
        if (!$this->checkAdmin()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $categoria = Categoria::where('id_categoria', $id)->first();
        if (!$categoria) {
            return response()->json(['error' => 'Categoría no encontrado'], 404);
        }

        // Verificar si tiene productos
        if ($categoria->productos()->count() > 0) {
            return response()->json(['error' => 'No puedes eliminar una categoría con productos'], 400);
        }

        $categoria->delete();
        return response()->json(['success' => true, 'message' => 'Categoría eliminada']);
    }
}
