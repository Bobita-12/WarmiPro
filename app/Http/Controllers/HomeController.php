<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Muestra la página principal
     *
     * @return View
     */
    public function index(): View
    {
        $team = [
            [
                'name' => 'Leidy',
                'role' => 'Líder de Proyecto',
                'description' => 'Líder de proyecto y diseñadora estratégica. Encargada de la página web.',
                'image' => 'https://via.placeholder.com/400x400?text=Leidy',
                'delay' => '0.3s',
            ],
            [
                'name' => 'Lynn',
                'role' => 'Desarrolladora Desktop',
                'description' => 'Desarrolladora de la plataforma de escritorio.',
                'image' => 'https://via.placeholder.com/400x400?text=Lynn',
                'delay' => '0.4s',
            ],
            [
                'name' => 'Alejandro',
                'role' => 'Co-creador App Móvil',
                'description' => 'Co-creador de la app móvil WARMI360.',
                'image' => 'https://via.placeholder.com/400x400?text=Alejandro',
                'delay' => '0.5s',
            ],
            [
                'name' => 'Alyssa',
                'role' => 'Co-creadora App Móvil',
                'description' => 'Co-creadora de la app móvil WARMI360.',
                'image' => 'https://via.placeholder.com/400x400?text=Alyssa',
                'delay' => '0.6s',
            ],
        ];

        $products = [
            [
                'name' => 'Llavero',
                'description' => 'Inspirado en la energía femenina y los ciclos de la naturaleza.',
                'price' => 'S/ 50.00',
                'image' => 'https://scontent.flim2-1.fna.fbcdn.net/v/t39.30808-6/571109467_122115608246995175_7845623106691367822_n.jpg?stp=dst-jpg_p552x414_tt6&_nc_cat=109&ccb=1-7&_nc_sid=127cfc&_nc_ohc=KujOYyzbqmAQ7kNvwHyN9c1&_nc_oc=Adlv33izrFebLwUW9xOyQsP3kr7nXdy24JGHxV9f_AZkr1lqEMW7Uwt0nWtK7OYbXuQ&_nc_zt=23&_nc_ht=scontent.flim2-1.fna&_nc_gid=_BMBgpqK2NUCd9YEH8RBmA&oh=00_Afc2TaF-W3nlo9QuS_TcRKS1gBeJh4sgGgByYvF96r0gtA&oe=68FF4B8E',
                'delay' => '0.3s',
            ],
            [
                'name' => 'Collar',
                'description' => 'Un símbolo de fuerza, energía y el poder de renacer cada día.',
                'price' => 'S/ 80.00',
                'image' => 'https://scontent.flim2-2.fna.fbcdn.net/v/t39.30808-6/570208380_122115608774995175_4614461980498422310_n.jpg?stp=dst-jpg_s720x720_tt6&_nc_cat=102&ccb=1-7&_nc_sid=127cfc&_nc_ohc=hSiATNqhqe4Q7kNvwEZ5fh8&_nc_oc=AdmITEcvE0fBivOUJ23hLXb8EW98BSjREO57ZN1lJbt7l7E3rCsxX7RcD83xYuS8t8A&_nc_zt=23&_nc_ht=scontent.flim2-2.fna&_nc_gid=Kf2_sq7WdxnzVS9fSWpetg&oh=00_AfeyWdc14vu8-bkEqe2BBNNBbzG8Kg_Mu04PP7XXlutKVg&oe=68FF6597',
                'delay' => '0.5s',
            ],
            [
                'name' => 'Ganchito de cabello',
                'description' => 'Representa el arraigo, la estabilidad y la conexión con nuestras raíces.',
                'price' => 'S/ 30.00',
                'image' => 'https://scontent.flim26-1.fna.fbcdn.net/v/t39.30808-6/569363821_122115608864995175_4451652342889721233_n.jpg?stp=dst-jpg_s590x590_tt6&_nc_cat=102&ccb=1-7&_nc_sid=127cfc&_nc_ohc=X4WgcWqjKyIQ7kNvwFy1uWJ&_nc_oc=AdnuIHLLgLSplBsH-VFZhkZdiCpB3pp6Zx0uNuQnjAgkol7mU1fzswnc8DY9qhO-so8&_nc_zt=23&_nc_ht=scontent.flim26-1.fna&_nc_gid=KsF6tzduOiM-R-9yk_7_Mg&oh=00_Afek58XrFl2A5GUlmHoDnnh1l2bRQUv10LAWordOie01Eg&oe=68FF6D6C',
                'delay' => '0.7s',
            ],
        ];

        $plans = [
            [
                'name' => 'Plan Gratuito',
                'price' => 'S/ 0.00',
                'button' => 'Empieza Gratis',
                'recommended' => false,
                'delay' => '0.3s',
                'features' => [
                    ['text' => 'Acceso a Comunidad Básica', 'disabled' => false],
                    ['text' => 'Contenido Educativo Limitado', 'disabled' => false],
                    ['text' => 'Monitoreo de Alertas', 'disabled' => true],
                    ['text' => 'Línea de Apoyo Psicológico', 'disabled' => true],
                ],
            ],
            [
                'name' => 'Plan Guardiana',
                'price' => 'S/ 5.00',
                'button' => 'Seleccionar Plan',
                'recommended' => false,
                'delay' => '0.5s',
                'features' => [
                    ['text' => 'Monitoreo de Alertas 24/7', 'disabled' => false],
                    ['text' => 'Red de Confianza Ilimitada', 'disabled' => false],
                    ['text' => 'Acceso a Comunidad Básica', 'disabled' => false],
                    ['text' => 'Línea de Apoyo Psicológico', 'disabled' => true],
                ],
            ],
            [
                'name' => 'Plan Warmi 360',
                'price' => 'S/ 10.00',
                'button' => 'Elegir Plan Completo',
                'recommended' => true,
                'delay' => '0.7s',
                'features' => [
                    ['text' => 'Todo del Plan Guardiana', 'disabled' => false],
                    ['text' => 'Acceso a Línea de Apoyo Psicológico', 'disabled' => false],
                    ['text' => 'Contenido Exclusivo de Autocuidado', 'disabled' => false],
                    ['text' => 'Talleres Virtuales con Especialistas', 'disabled' => false],
                ],
            ],
        ];

        $events = [
            [
                'day' => '16',
                'month' => 'Sep',
                'title' => 'Taller de Defensa Emocional',
                'description' => 'Aprende técnicas para gestionar tus emociones y fortalecer tu resiliencia en Ica.',
                'delay' => '0.3s',
            ],
            [
                'day' => '23',
                'month' => 'Sep',
                'title' => 'Lanzamiento en Comunidades Rurales',
                'description' => 'Llevamos WARMI 360 a nuevas comunidades para ampliar nuestro impacto.',
                'delay' => '0.5s',
            ],
        ];

        $testimonials = [
            [
                'text' => 'WARMI 360 me ayudó a sentirme acompañada en momentos difíciles. Es más que una app, es una red de esperanza.',
                'author' => '- María G., Usuaria de WARMI 360',
                'delay' => '0.3s',
            ],
            [
                'text' => 'Gracias a WARMI 360 pude pedir ayuda sin miedo. Hoy me siento más segura y empoderada.',
                'author' => '- Ana R., Miembro de la Comunidad',
                'delay' => '0.5s',
            ],
        ];

        return view('pages.index', compact('team', 'products', 'plans', 'events', 'testimonials'));
    }

    /**
     * Muestra la página de tienda
     *
     * @return View
     */
    public function tienda(): View
    {
        return view('pages.tienda', [
            'pageTitle' => 'Tienda'
        ]);
    }

    /**
     * Muestra la página de biblioteca
     *
     * @return View
     */
    public function biblioteca(): View
    {
        return view('pages.biblioteca', [
            'pageTitle' => 'Biblioteca'
        ]);
    }

    /**
     * Muestra la página de eventos
     *
     * @return View
     */
    public function eventos(): View
    {
        return view('pages.eventos', [
            'pageTitle' => 'Eventos'
        ]);
    }

    /**
     * Muestra la página de descargas
     *
     * @return View
     */
    public function descargas(): View
    {
        return view('pages.descargas', [
            'pageTitle' => 'Descargar'
        ]);
    }
}
