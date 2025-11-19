<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\PlanFeature;
use Illuminate\Database\Seeder;

class PlanesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Plan Gratuito
        $planGratuito = Plan::create([
            'nombre' => 'Plan Gratuito',
            'descripcion' => 'Acceso básico a la comunidad',
            'precio' => 0.00,
            'es_recomendado' => false,
            'orden' => 1
        ]);

        PlanFeature::create(['id_plan' => $planGratuito->id_plan, 'nombre' => '1 Contacto de Confianza', 'orden' => 1]);
        PlanFeature::create(['id_plan' => $planGratuito->id_plan, 'nombre' => 'Acceso Comunidad Básica', 'orden' => 2]);
        PlanFeature::create(['id_plan' => $planGratuito->id_plan, 'nombre' => 'Contenido Educativo Limitado', 'orden' => 3]);

        // Plan Guardiana
        $planGuardiana = Plan::create([
            'nombre' => 'Plan Guardiana',
            'descripcion' => 'Protección mejorada y seguimiento 24/7',
            'precio' => 49.99,
            'es_recomendado' => false,
            'orden' => 2
        ]);

        PlanFeature::create(['id_plan' => $planGuardiana->id_plan, 'nombre' => '3 Contactos de Confianza', 'orden' => 1]);
        PlanFeature::create(['id_plan' => $planGuardiana->id_plan, 'nombre' => 'Monitoreo 24/7', 'orden' => 2]);
        PlanFeature::create(['id_plan' => $planGuardiana->id_plan, 'nombre' => 'Acceso a Comunidad Avanzada', 'orden' => 3]);

        // Plan WARMI 360 (Recomendado)
        $planWarmi = Plan::create([
            'nombre' => 'Plan WARMI 360',
            'descripcion' => 'Acceso completo con todos los beneficios',
            'precio' => 99.99,
            'es_recomendado' => true,
            'orden' => 3
        ]);

        PlanFeature::create(['id_plan' => $planWarmi->id_plan, 'nombre' => '5 Contactos de Confianza', 'orden' => 1]);
        PlanFeature::create(['id_plan' => $planWarmi->id_plan, 'nombre' => 'Línea de Apoyo Psicológico', 'orden' => 2]);
        PlanFeature::create(['id_plan' => $planWarmi->id_plan, 'nombre' => 'Talleres Virtuales', 'orden' => 3]);
        PlanFeature::create(['id_plan' => $planWarmi->id_plan, 'nombre' => 'Contenido Exclusivo', 'orden' => 4]);
    }
}
