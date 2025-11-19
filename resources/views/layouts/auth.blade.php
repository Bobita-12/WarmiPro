<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'WARMI 360')</title>
    
    <!-- FAVICON -->
    <link rel="icon" href="{{ asset('img/corazonblanco.png') }}" type="image/png">
    
    <!-- Tailwind CSS (DEBE IR PRIMERO) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind Config (DESPUÉS del CDN) -->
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
        body {
            background-color: #ffffff;
        }
    </style>
</head>

<body class="text-text-dark font-sans">
    @yield('content')
</body>

</html>
