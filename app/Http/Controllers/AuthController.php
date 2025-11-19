<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('pages.login');
    }

    public function register(): View
    {
        return view('pages.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dni' => 'required|string|size:8|unique:usuarios,dni',
            'nombres' => 'required|string|min:2|max:100',
            'apellidos' => 'required|string|min:2|max:100',
            'correo' => 'required|email|unique:usuarios,correo',
            'telefono' => 'required|string|size:9|unique:usuarios,telefono',
            'sexo' => 'required|in:Femenino,Masculino,Otro',
            'pin' => 'required|string|digits:6|confirmed',
            'pin_confirmation' => 'required|string|digits:6',
            'terminos' => 'required|accepted',
        ]);

        try {
            // Validar que PIN y confirmation coincidan manualmente
            if ($validated['pin'] !== $validated['pin_confirmation']) {
                return back()
                    ->withInput($request->except('pin', 'pin_confirmation'))
                    ->with('error', 'Los PINs no coinciden.');
            }

            // Crear hash del PIN
            $pinHash = \Illuminate\Support\Facades\Hash::make($validated['pin']);

            $usuario = Usuario::create([
                'dni' => $validated['dni'],
                'nombres' => $validated['nombres'],
                'apellidos' => $validated['apellidos'],
                'correo' => $validated['correo'],
                'telefono' => $validated['telefono'],
                'sexo' => $validated['sexo'],
                'pin_hash' => $pinHash,
                'id_role' => 1,
                'id_estado' => 1,
            ]);

            \Log::info('Usuario registrado exitosamente', [
                'correo' => $validated['correo'],
                'pin_ingresado' => $validated['pin'],
                'pin_hash_generado' => substr($pinHash, 0, 20),
                'id_usuario' => $usuario->id_usuario
            ]);

            // Redirigir al login con mensaje de éxito
            return redirect()
                ->route('login')
                ->with('success', '¡Registro exitoso! Por favor inicia sesión con tus credenciales.');
        } catch (\Illuminate\Database\QueryException $e) {
            // Error de base de datos
            $message = 'Error en la base de datos';
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $message = 'Algunos datos ya están registrados (DNI, correo o teléfono).';
            }
            \Log::error('Error al registrar usuario', [
                'error' => $e->getMessage(),
                'correo' => $validated['correo'] ?? 'desconocido'
            ]);
            return back()
                ->withInput($request->except('pin', 'pin_confirmation'))
                ->with('error', $message);
        } catch (\Exception $e) {
            // Otros errores
            \Log::error('Error general al registrar', [
                'error' => $e->getMessage(),
                'correo' => $validated['correo'] ?? 'desconocido'
            ]);
            return back()
                ->withInput($request->except('pin', 'pin_confirmation'))
                ->with('error', 'Error al registrar la cuenta. Por favor, intenta de nuevo.');
        }
    }

    public function handleLogin(Request $request): JsonResponse
    {
        try {
            // Validación manual para evitar problemas con JSON
            $input = $request->all();
            
            if (!isset($input['correo']) || !isset($input['pin'])) {
                return response()->json([
                    'success' => false,
                    'error' => 'Correo y PIN son requeridos.'
                ], 422);
            }
            
            if (!filter_var($input['correo'], FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'success' => false,
                    'error' => 'El correo no es válido.'
                ], 422);
            }
            
            if (!is_numeric($input['pin']) || strlen($input['pin']) !== 6) {
                return response()->json([
                    'success' => false,
                    'error' => 'El PIN debe tener exactamente 6 dígitos.'
                ], 422);
            }

            $correo = trim($input['correo']);
            $pin = trim($input['pin']);

            $usuario = Usuario::where('correo', $correo)->first();

            if (!$usuario) {
                \Log::warning('Usuario no encontrado en login', ['correo' => $correo]);
                return response()->json([
                    'success' => false,
                    'error' => 'Las credenciales no coinciden con nuestros registros.'
                ], 401);
            }

            // Verificar PIN
            if (!Hash::check($pin, $usuario->pin_hash)) {
                \Log::warning('PIN inválido', ['correo' => $correo]);
                return response()->json([
                    'success' => false,
                    'error' => 'Las credenciales no coinciden con nuestros registros.'
                ], 401);
            }

            if ($usuario->id_estado !== 1) {
                \Log::warning('Cuenta desactivada', ['correo' => $correo]);
                return response()->json([
                    'success' => false,
                    'error' => 'Tu cuenta ha sido desactivada. Contacta con el administrador.'
                ], 403);
            }

            // Guardar en sesión
            $request->session()->put('usuario_id', $usuario->id_usuario);
            $request->session()->put('usuario_rol', (int)$usuario->id_role);
            $request->session()->put('usuario_nombre', $usuario->nombres);
            $request->session()->put('usuario', $usuario);

            \Log::info('Login exitoso', [
                'usuario_id' => $usuario->id_usuario,
                'correo' => $usuario->correo,
                'rol' => $usuario->id_role
            ]);

            // Determinar redirección según rol
            if ((int)$usuario->id_role === 3) {
                $redirect = '/admin/dashboard';
            } else {
                $redirect = '/';
            }

            return response()->json([
                'success' => true,
                'redirect' => $redirect,
                'message' => 'Bienvenida ' . $usuario->nombres
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Error general en handleLogin', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json([
                'success' => false,
                'error' => 'Error al procesar tu solicitud. Por favor intenta de nuevo.'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['usuario_id', 'usuario_rol', 'usuario_nombre']);
        return redirect('/')->with('success', 'Sesión cerrada.');
    }
}

