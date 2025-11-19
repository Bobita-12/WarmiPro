@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-text-dark to-primary text-white pt-32 pb-24 overflow-hidden">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-6xl font-serif font-bold leading-tight mb-4 animate-fade-in">Nuestra Biblioteca</h1>
        <p class="text-lg md:text-xl text-white/80 max-w-2xl mx-auto animate-fade-in" style="animation-delay: 0.2s;">
            Recursos de bienestar, seguridad y empoderamiento seleccionados para ti.
        </p>
    </div>
</section>

<!-- Sección de Recursos -->
<section class="py-20 px-4 bg-background-light">
    <div class="max-w-7xl mx-auto">
        @foreach($recursos as $categoria => $items)
        <div class="mb-20">
            <!-- Título de Categoría -->
            <h2 class="text-3xl md:text-4xl font-serif font-bold text-text-dark mb-12 text-center md:text-left animate-fade-in">
                {{ $categoria }}
            </h2>

            <!-- Grid de Recursos -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($items as $index => $recurso)
                <div class="group animate-fade-in" style="animation-delay: {{ (0.1 + $index * 0.05) }}s">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 h-full flex flex-col">
                        <!-- Imagen -->
                        <div class="relative overflow-hidden h-64 bg-gray-200">
                            <img 
                                src="{{ $recurso['imagen'] }}" 
                                alt="{{ $recurso['titulo'] }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                onerror="this.src='https://via.placeholder.com/300x400/c6b3dc/4C3558?text={{ urlencode($recurso['titulo']) }}'"
                            >
                        </div>

                        <!-- Contenido -->
                        <div class="p-6 flex-1 flex flex-col">
                            <h4 class="font-bold text-lg mb-3 text-text-dark line-clamp-2 h-14">
                                {{ $recurso['titulo'] }}
                            </h4>
                            <p class="text-text-muted text-sm mb-6 flex-1 line-clamp-3">
                                {{ $recurso['descripcion'] }}
                            </p>
                            
                            <button 
                                onclick="openModal('{{ $categoria }}-{{ $index }}')"
                                class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-light transition-colors duration-300"
                            >
                                Leer más
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Modal Backdrop -->
<div id="modal-backdrop" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="closeModalOnBackdrop(event)">
    <!-- Los modales se inyectarán aquí -->
</div>

<!-- Script para Modales Dinámicos -->
<script>
    const recursos = @json($recursos);
    const modalBackdrop = document.getElementById('modal-backdrop');

    // Crear todos los modales dinámicamente
    Object.keys(recursos).forEach(categoria => {
        recursos[categoria].forEach((item, index) => {
            const modalContent = document.createElement('div');
            modalContent.id = `modal-${categoria}-${index}`;
            modalContent.className = 'hidden bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-y-auto max-h-[90vh] animate-scale-in';
            
            modalContent.innerHTML = `
                <div class="sticky top-0 bg-gradient-to-r from-primary to-primary-light text-white p-6 flex justify-between items-center">
                    <h3 class="text-2xl font-bold font-serif">${item.titulo}</h3>
                    <button onclick="closeModal(event)" class="text-2xl hover:text-secondary transition">×</button>
                </div>
                
                <div class="p-8">
                    <img 
                        src="${item.imagen}" 
                        alt="${item.titulo}"
                        class="w-full max-h-96 object-contain rounded-xl mb-6"
                        onerror="this.src='https://via.placeholder.com/600x400/c6b3dc/4C3558?text=${encodeURIComponent(item.titulo)}'"
                    >
                    <p class="text-text-muted text-lg leading-relaxed mb-6">
                        ${item.descripcion}
                    </p>
                    <div class="bg-background-light p-4 rounded-lg text-sm text-text-muted">
                        <p><strong>Categoría:</strong> ${categoria}</p>
                    </div>
                </div>
            `;
            
            modalBackdrop.appendChild(modalContent);
        });
    });

    function openModal(modalId) {
        const modal = document.getElementById(`modal-${modalId}`);
        if (modal) {
            modal.classList.remove('hidden');
            modalBackdrop.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(event) {
        event.stopPropagation();
        const backdrop = document.getElementById('modal-backdrop');
        backdrop.classList.add('hidden');
        backdrop.querySelectorAll('[id^="modal-"]').forEach(m => m.classList.add('hidden'));
        document.body.style.overflow = 'auto';
    }

    function closeModalOnBackdrop(event) {
        if (event.target === modalBackdrop) {
            closeModal(event);
        }
    }
</script>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scale-in {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.6s ease-out forwards;
        opacity: 0;
    }

    .animate-scale-in {
        animation: scale-in 0.3s ease-out;
    }
</style>
@endsection
