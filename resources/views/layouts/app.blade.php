<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WARMI 360 | Cuidarte es tu mejor Defensa')</title>
    
    <!-- FAVICON (LOGO) -->
    <link rel="icon" href="{{ asset('img/corazon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('img/corazon.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS (BEFORE config) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration (AFTER Tailwind CSS loads) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#8d67b9',
                        'primary-light': '#aa8dca',
                        'secondary': '#c6b3dc',
                        'background-light': '#e3d9ed',
                        'white': '#ffffff',
                        'text-dark': '#4C3558',
                        'text-muted': '#6a5a7a',
                        'dark-bg': '#4C3558',
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Styles -->
    <style>
        @keyframes gradient-animation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .hero-background-image {
            background-image: url('https://s.france24.com/media/display/2f1603b2-618a-11ea-b917-005056a98db9/w:1280/p:16x9/MOBILISATION.jpg');
            background-size: cover;
            background-position: center center;
            position: relative;
            z-index: 1;
        }
        .hero-background-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(76, 53, 88, 0.6);
            z-index: 2;
        }
        .hero-content {
            position: relative;
            z-index: 3;
        }
        body {
            background-color: #ffffff;
        }
        .hero-gradient-bg {
            background: linear-gradient(120deg, #4C3558, #8d67b9);
        }
        .cta-gradient-bg {
            background: linear-gradient(120deg, #8d67b9, #4C3558);
        }
        .card-hover {
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .card-hover:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 35px -10px rgba(76, 53, 88, 0.2), 0 10px 15px -5px rgba(76, 53, 88, 0.1);
        }
        .reveal {
            opacity: 0;
            transform: translateY(50px) scale(0.98);
            transition: opacity 0.8s cubic-bezier(0.165, 0.84, 0.44, 1), transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .glassmorphism-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 1.5rem;
            transition: transform 0.3s ease-in-out;
        }
        .glassmorphism-card-dark {
            background: rgba(227, 217, 237, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(227, 217, 237, 0.2);
            border-radius: 1.5rem;
        }
        .plan-card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .plan-card.recommended {
            border-color: #8d67b9;
            box-shadow: 0 10px 30px -5px rgba(141, 103, 185, 0.3);
        }
        .plan-card:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px -8px rgba(141, 103, 185, 0.4);
        }
        .team-member .description {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.6s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.6s ease-in-out;
            opacity: 0;
        }
        .team-member.active .description {
            max-height: 120px;
            opacity: 1;
        }
        .section-image-left, .section-image-right {
            display: flex;
            align-items: center;
            gap: 4rem;
        }
        .section-image-left .image-container { order: 0; }
        .section-image-left .text-container { order: 1; }
        .section-image-right .image-container { order: 1; }
        .section-image-right .text-container { order: 0; }

        @media (max-width: 768px) {
            .section-image-left, .section-image-right { flex-direction: column; gap: 2.5rem; }
            .section-image-left .image-container, .section-image-right .image-container { order: 0; }
            .section-image-left .text-container, .section-image-right .text-container { order: 1; text-align: center;}
        }

        #chatbot-window { transition: opacity 0.4s ease, transform 0.4s ease; }
        #chatbot-window.hidden { opacity: 0; transform: translateY(20px) scale(0.95); pointer-events: none; }
        .chat-bubble {
            opacity: 0;
            transform: translateY(15px) scale(0.98);
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .chat-bubble.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    </style>
    
    @stack('css')
</head>

<body class="text-text-dark font-sans">

    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')

    @stack('scripts')

</body>
</html>
