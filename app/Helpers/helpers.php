<?php
/**
 * Helper Functions para Vistas
 * Funciones que simplifican el manejo de rutas y assets en las vistas
 */

/**
 * Obtiene la ruta a un asset (imagen, CSS, JS)
 * 
 * @param string $path Ruta relativa al directorio public
 * @return string Ruta completa al asset
 */
function asset($path)
{
    return '/' . ltrim($path, '/');
}

/**
 * Obtiene la ruta a un archivo de vista
 * 
 * @param string $path Ruta relativa al directorio resources/views
 * @return string Ruta completa al archivo
 */
function resource_path($path = '')
{
    $base = dirname(__DIR__, 2); // Sube dos niveles desde helpers.php
    return $base . '/resources/' . ltrim($path, '/');
}

/**
 * Redirige a una URL específica
 * 
 * @param string $path Ruta a la que redirigir
 * @param int $statusCode Código de estado HTTP
 */
function redirect($path, $statusCode = 302)
{
    header("Location: " . asset($path), true, $statusCode);
    exit;
}

/**
 * Obtiene la URL base de la aplicación
 * 
 * @return string URL base
 */
function url($path = '')
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    return $protocol . '://' . $host . asset($path);
}

/**
 * Verifica si la ruta actual coincide con la dada
 * 
 * @param string $route Ruta a verificar
 * @return bool
 */
function is_active_route($route)
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return $currentPath === asset($route);
}

/**
 * Retorna clases CSS basadas en condición (útil para active links)
 * 
 * @param bool $condition Condición a verificar
 * @param string $activeClass Clases cuando es verdadero
 * @param string $inactiveClass Clases cuando es falso
 * @return string
 */
function class_if($condition, $activeClass = '', $inactiveClass = '')
{
    return $condition ? $activeClass : $inactiveClass;
}

/**
 * Escapa HTML para prevenir XSS
 * 
 * @param string $string Texto a escapar
 * @return string Texto escapado
 */
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Obtiene un parámetro de GET de forma segura
 * 
 * @param string $key Clave del parámetro
 * @param mixed $default Valor por defecto
 * @return mixed
 */
function get_input($key, $default = null)
{
    return $_GET[$key] ?? $default;
}

/**
 * Obtiene un parámetro de POST de forma segura
 * 
 * @param string $key Clave del parámetro
 * @param mixed $default Valor por defecto
 * @return mixed
 */
function post_input($key, $default = null)
{
    return $_POST[$key] ?? $default;
}
