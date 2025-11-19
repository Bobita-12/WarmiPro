<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('admin-title', 'Panel de Administración') | WARMI 360</title>
    
    <!-- FAVICON -->
    <link rel="icon" href="{{ asset('img/corazon.png') }}" type="image/png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#8d67b9',
                        'primary-light': '#aa8dca',
                        'secondary': '#c6b3dc',
                        'background-light': '#e3d9ed',
                        'text-dark': '#4C3558',
                        'text-muted': '#6a5a7a',
                    },
                    fontFamily: {
                        'sans': ['Poppins', 'sans-serif'],
                        'serif': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        .tab-btn {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            color: #6a5a7a;
        }
        .tab-btn:hover {
            background-color: #e3d9ed;
            color: #4C3558;
        }
        .tab-btn.active {
            background-color: #8d67b9;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(141, 103, 185, 0.3);
        }
        
        /* Estilos para Modales */
        .modal-backdrop {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            z-index: 50 !important;
            transition: opacity 0.3s ease-out;
            pointer-events: none !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 1rem !important;
            overflow: auto !important;
            background-color: rgba(0, 0, 0, 0.5) !important;
            opacity: 0 !important;
            visibility: hidden !important;
        }
        .modal-backdrop.hidden {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
        }
        .modal-backdrop.flex {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
        body.modal-open {
            overflow: hidden;
        }
        .modal-content {
            position: relative !important;
            flex-shrink: 0 !important;
            display: block !important;
            transform: scale(0.95);
            opacity: 0;
            transition: all 0.3s ease-out;
            pointer-events: none;
            z-index: 51 !important;
            margin: auto !important;
        }
        .modal-content.visible {
            transform: scale(1);
            opacity: 1;
            pointer-events: auto;
            z-index: 51 !important;
        }
        .modal-close-btn {
            position: relative;
            font-size: 1.5rem;
            color: #6a5a7a;
            transition: transform 0.3s ease;
            cursor: pointer;
        }
        .modal-close-btn:hover {
            color: #4C3558;
            transform: scale(1.2);
        }

        /* Estilos Chatbot */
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

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid #c6b3dc;
            background-color: rgba(255, 255, 255, 0.5);
            transition: ring 0.3s, border-color 0.3s;
        }
        .form-input:focus {
            outline: none;
            border-color: #8d67b9;
            --tw-ring-color: #8d67b9;
            box-shadow: 0 0 0 2px var(--tw-ring-color);
        }
        .form-input:disabled {
            background-color: #e3d9ed;
            color: #6a5a7a;
            cursor: not-allowed;
        }

        /* Estilos para Scroll Bar en Modales */
        .modal-content {
            position: relative;
        }
        .scroll-content {
            display: block;
            overflow-y: scroll !important;
            overflow-x: hidden;
            scrollbar-width: auto;
            scrollbar-color: #8d67b9 rgba(199, 179, 220, 0.3);
            scroll-behavior: smooth;
        }
        .scroll-content::-webkit-scrollbar {
            width: 12px;
        }
        .scroll-content::-webkit-scrollbar-track {
            background: rgba(199, 179, 220, 0.15);
        }
        .scroll-content::-webkit-scrollbar-thumb {
            background: #8d67b9;
            border-radius: 6px;
            border: 2px solid rgba(199, 179, 220, 0.3);
        }
        .scroll-content::-webkit-scrollbar-thumb:hover {
            background: #6f4d8f;
        }
    </style>
</head>

<body class="text-text-dark font-sans bg-background-light">

<!-- Admin Header -->
@include('components.admin-header')

<!-- Sidebar y Main Content -->
<div class="flex min-h-screen pt-20">
    <!-- Sidebar -->
    @include('components.admin-sidebar')
    
    <!-- Main Content -->
    <main class="flex-1 lg:ml-64 transition-all duration-300">
        <div class="p-6 md:p-8">
            @yield('admin-content')
        </div>
    </main>
</div>

<!-- Modales -->
@include('components.admin-modals')

<!-- Chatbot -->
<div id="chatbot-button" class="fixed bottom-6 right-6 z-40">
    <button onclick="toggleChatbot()" class="bg-primary text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform">
        <i class="fas fa-comment-dots fa-2x"></i>
    </button>
</div>

<div id="chatbot-window" class="fixed bottom-24 right-6 w-80 h-[500px] bg-white rounded-2xl shadow-2xl z-40 hidden flex-col">
    <div class="bg-primary text-white p-4 rounded-t-2xl font-bold flex justify-between items-center">
        <span>WARMI 360 - Habla con Luna</span>
        <button onclick="toggleChatbot()" class="text-white hover:text-secondary">&times;</button>
    </div>
    <div class="flex-1 p-4 overflow-y-auto" id="chat-body">
        <div class="flex justify-start mb-3">
            <div class="bg-background-light text-text-dark p-3 rounded-lg max-w-xs">Hola 👋 Soy Luna. ¿En qué puedo ayudarte hoy?</div>
        </div>
    </div>
    <div class="p-4 border-t border-gray-200">
        <div class="flex">
            <input type="text" id="user-input" placeholder="Escribe tu mensaje..." class="flex-1 border border-secondary rounded-l-lg p-2 focus:outline-none focus:ring-2 focus:ring-primary">
            <button onclick="sendMessage()" class="bg-primary text-white px-4 rounded-r-lg hover:bg-primary-light transition">Enviar</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/admin.js') }}"></script>
<script src="{{ asset('js/common.js') }}"></script>

</body>
</html>
