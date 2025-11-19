<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear categorías
        $categorias = [
            ['nombre' => 'Electrónica', 'descripcion' => 'Productos electrónicos diversos'],
            ['nombre' => 'Ropa', 'descripcion' => 'Prendas de vestir para todas las edades'],
            ['nombre' => 'Accesorios', 'descripcion' => 'Accesorios y complementos'],
            ['nombre' => 'Libros', 'descripcion' => 'Libros de diferentes géneros'],
            ['nombre' => 'Hogar', 'descripcion' => 'Artículos para el hogar'],
        ];

        foreach ($categorias as $cat) {
            Categoria::updateOrCreate(['nombre' => $cat['nombre']], $cat);
        }

        // Obtener categorías
        $electonica = Categoria::where('nombre', 'Electrónica')->first();
        $ropa = Categoria::where('nombre', 'Ropa')->first();
        $accesorios = Categoria::where('nombre', 'Accesorios')->first();
        $libros = Categoria::where('nombre', 'Libros')->first();
        $hogar = Categoria::where('nombre', 'Hogar')->first();

        // Crear productos de ejemplo
        $productos = [
            [
                'nombre' => 'Auriculares Inalámbricos',
                'descripcion' => 'Auriculares Bluetooth con cancelación de ruido',
                'precio' => 199.99,
                'stock' => 50,
                'id_categoria' => $electonica->id_categoria,
                'id_estado' => 1,
            ],
            [
                'nombre' => 'Camiseta Premium',
                'descripcion' => 'Camiseta de algodón 100% orgánico',
                'precio' => 49.99,
                'stock' => 100,
                'id_categoria' => $ropa->id_categoria,
                'id_estado' => 1,
            ],
            [
                'nombre' => 'Pulsera Inteligente',
                'descripcion' => 'Smartwatch con monitores de salud',
                'precio' => 299.99,
                'stock' => 25,
                'id_categoria' => $accesorios->id_categoria,
                'id_estado' => 1,
            ],
            [
                'nombre' => 'Emprendimiento Femenino',
                'descripcion' => 'Guía completa para emprender como mujer',
                'precio' => 39.99,
                'stock' => 75,
                'id_categoria' => $libros->id_categoria,
                'id_estado' => 1,
            ],
            [
                'nombre' => 'Lámpara LED Inteligente',
                'descripcion' => 'Lámpara con control por voz y aplicación móvil',
                'precio' => 149.99,
                'stock' => 40,
                'id_categoria' => $hogar->id_categoria,
                'id_estado' => 1,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::updateOrCreate(['nombre' => $producto['nombre']], $producto);
        }
    }
}
