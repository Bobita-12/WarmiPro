<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BibliotecaController extends Controller
{
    public function index(): View
    {
        $recursos = [
            'Libros' => [
                [
                    'titulo' => 'Empoderamiento Femenino con los Arquetipos Zodiacales',
                    'imagen' => 'https://www.penguinlibros.com/co/3213671-large_default/empoderamiento-femenino-con-los-arquetipos-zodiacales.webp',
                    'descripcion' => 'Guía práctica para potenciar la autoestima y la confianza.'
                ],
                [
                    'titulo' => 'Cuentos de Buenas Noches para Niñas Rebeldes: 100 Peruanas Extraordinarias',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/portada_cuentos-de-buenas-noches-para-ninas-rebeldes-100-peruanas-extraordinarias_v-600x839.jpg',
                    'descripcion' => 'Técnicas de atención plena para tu día a día.'
                ],
                [
                    'titulo' => 'Mujeres Fuera de la Caja',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/portada_mujeres-fuera-de-la-caja_carla-olivieri-600x920.jpg',
                    'descripcion' => 'Cómo desarrollar seguridad en ti misma en cualquier situación.'
                ],
                [
                    'titulo' => 'La Mujer Invisible',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/la-mujer-invisible_aurora-echevarria-perez-2-597x1024.jpg',
                    'descripcion' => 'Estrategias para liderar tu vida y proyectos con éxito.'
                ],
                [
                    'titulo' => 'Ana de las Tejas Verdes',
                    'imagen' => 'https://elcomercio.pe/resizer/ZtzbOe8GowA2FWhjjXqz5JK9kZg=/980x0/smart/filters:format(jpeg):quality(75)/cloudfront-us-east-1.images.arcpublishing.com/elcomercio/72ODFLGYWNFVJF57T7VQ2VGG6Q.png',
                    'descripcion' => 'Artículos sobre desarrollo personal y bienestar femenino.'
                ],
                [
                    'titulo' => 'Mujeres Poderosas',
                    'imagen' => 'https://elcomercio.pe/resizer/9PR7imtn7ZnN_OyTza-FrKr_lyQ=/980x0/smart/filters:format(jpeg):quality(75)/cloudfront-us-east-1.images.arcpublishing.com/elcomercio/6WTYQWQFBZBMTF44AC67UTWK5Q.png',
                    'descripcion' => 'Consejos de salud, moda y crecimiento personal.'
                ],
                [
                    'titulo' => 'Una Habitación Propia',
                    'imagen' => 'https://elcomercio.pe/resizer/L6GQNtlXvTsSp6bqZ2f_kEgMfw4=/980x0/smart/filters:format(jpeg):quality(75)/cloudfront-us-east-1.images.arcpublishing.com/elcomercio/MNPVTQ7PF5GRNGGLQQQMOLAZ6Q.png',
                    'descripcion' => 'Historias inspiradoras de mujeres líderes en el mundo.'
                ],
                [
                    'titulo' => 'El Síndrome de la Impostora',
                    'imagen' => 'https://elcomercio.pe/resizer/iMgD16SVhCtswNdpWRyob6QlIWY=/980x0/smart/filters:format(jpeg):quality(75)/cloudfront-us-east-1.images.arcpublishing.com/elcomercio/A7IKPLZ3PZGOJCJTCVZS35RJ2U.png',
                    'descripcion' => 'Tips de vida saludable y emocional para mujeres.'
                ],
                [
                    'titulo' => 'Mal educadas',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/347001_portada_mal-educadas_maria-florencia-freijo_-600x920.jpg',
                    'descripcion' => 'Guía para desaprender los límites impuestos.'
                ],
                [
                    'titulo' => '#AmigaDateCuenta #TuBarrioTeRespalda',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/tubarrioterespalda_andonella-y-plaqu-600x847.jpg',
                    'descripcion' => 'Guía de autodefensa y apoyo comunitario.'
                ],
                [
                    'titulo' => 'Quemar el miedo, del Colectivo Lastesis',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/329921_portada_quemar-el-miedo_lea-nicolas-caceres-diaz_-600x943.jpg',
                    'descripcion' => 'Guía para enfrentar el miedo y alzar la voz.'
                ],
                [
                    'titulo' => 'Ser mujer en el Perú',
                    'imagen' => 'https://sudaca.pe/wp-content/uploads/portada_ser-mujer-en-el-peru-600x918.png',
                    'descripcion' => 'Análisis profundo de la situación de la mujer peruana.'
                ],
            ],
            'Revistas' => [
                [
                    'titulo' => 'Empoderamia',
                    'imagen' => 'https://www.empoderamia.com/wp-content/uploads/2025/03/PortadaEdi50.png',
                    'descripcion' => 'Artículos sobre desarrollo personal y bienestar femenino.'
                ],
                [
                    'titulo' => 'Mujer y Vida',
                    'imagen' => 'https://pbs.twimg.com/media/EfKMJBuU8AMbC0i?format=jpg&name=medium',
                    'descripcion' => 'Consejos de salud, moda y crecimiento personal.'
                ],
                [
                    'titulo' => 'Lidera',
                    'imagen' => 'https://image.isu.pub/240301185651-8a7d0a5f970a747f866c1285a87fad67/jpg/page_1_thumb_large.jpg',
                    'descripcion' => 'Historias inspiradoras de mujeres líderes en el mundo.'
                ],
                [
                    'titulo' => 'Bienestar Total',
                    'imagen' => 'https://image.isu.pub/210917200217-19fc3f33cd28ebadd98ed00e61f1f55c/jpg/page_1_thumb_large.jpg',
                    'descripcion' => 'Tips de vida saludable y emocional para mujeres.'
                ]
            ],
            'Artículos' => [
                [
                    'titulo' => 'Derechos Femeninos',
                    'imagen' => 'https://www.expoknews.com/wp-content/uploads/2024/10/Principios-Empoderamiento-de-Mujeres.jpg',
                    'descripcion' => 'Todo lo que necesitas saber sobre tus derechos como mujer y cómo ejercerlos.'
                ],
                [
                    'titulo' => 'Salud Emocional',
                    'imagen' => 'https://mexico.unwomen.org/sites/default/files/Field%20Office%20Mexico/Imagenes/Publicaciones/2013/empoderamiento-mujeres%20jpg.jpg',
                    'descripcion' => 'Claves para mantener un equilibrio mental y emocional en situaciones de estrés.'
                ],
                [
                    'titulo' => 'Desarrollo Personal',
                    'imagen' => 'https://care.org.pe/wp-content/uploads/2022/03/INFOGRAFIA-8M-TEDM-958x1220.png',
                    'descripcion' => 'Estrategias para crecer profesional y personalmente, superando barreras.'
                ],
                [
                    'titulo' => 'Autocuidado',
                    'imagen' => 'https://www.comecso.com/wp-content/uploads/2018/02/Cartel-Final_Mujer-y-Empoderamiento-810x1252.jpg',
                    'descripcion' => 'Consejos prácticos para cuidarte física y emocionalmente en el día a día.'
                ]
            ],
            'Podcasts' => [
                [
                    'titulo' => 'Mujeres al Mando',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Mujeres+al+Mando',
                    'descripcion' => 'Conversaciones sobre empoderamiento y liderazgo femenino.'
                ],
                [
                    'titulo' => 'Emprender en Femenino',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Emprender',
                    'descripcion' => 'Historias y consejos para mejorar tu día a día.'
                ],
                [
                    'titulo' => 'Jefa de tu vida',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Jefa',
                    'descripcion' => 'Tips para cuidar tu mente y cuerpo mientras creces profesionalmente.'
                ],
                [
                    'titulo' => 'Balance en Acción',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Balance',
                    'descripcion' => 'Entrevistas a mujeres líderes que inspiran.'
                ],
                [
                    'titulo' => 'Chisme Corporativo',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Chisme',
                    'descripcion' => 'Anécdotas reales del mundo laboral y consejos de carrera.'
                ],
                [
                    'titulo' => 'Factor M',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Factor+M',
                    'descripcion' => 'Historias y consejos para mejorar tu día a día.'
                ],
                [
                    'titulo' => 'Lunes no me la ganas',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Lunes',
                    'descripcion' => 'Rutinas y mentalidad para empezar la semana con fuerza.'
                ],
                [
                    'titulo' => 'El club de las 4',
                    'imagen' => 'https://via.placeholder.com/300x300/8d67b9/ffffff?text=Club',
                    'descripcion' => 'Entrevistas a mujeres líderes que inspiran.'
                ]
            ]
        ];

        return view('pages.biblioteca', compact('recursos'));
    }
}
