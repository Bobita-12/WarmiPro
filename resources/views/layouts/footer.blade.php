<!-- Chatbot Button -->
<div id="chatbot-button" class="fixed bottom-6 right-6 z-40">
    <button onclick="toggleChatbot()" class="bg-primary text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform">
        <i class="fas fa-comment-dots fa-2x"></i>
    </button>
</div>

<!-- Chatbot Window -->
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

<!-- Footer -->
<footer class="bg-primary text-white">
    <div class="container mx-auto px-6 py-12">
        <div class="grid md:grid-cols-4 gap-8 text-center md:text-left">
            <div class="md:col-span-1">
                <h3 class="text-xl font-bold font-serif text-white mb-4">WARMI 360</h3>
                <p class="text-white/70 text-sm">Unidas por la seguridad, la fuerza y la sororidad.</p>
            </div>
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Explora</h4>
                <ul class="text-sm space-y-2">
                    <li><a href="/consultas" class="text-white/70 hover:text-white transition">Buzón de consultas</a></li>
                    <li><a href="/politicas" class="text-white/70 hover:text-white transition">Política de Privacidad</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Contáctanos</h4>
                <ul class="text-sm space-y-2">
                    <li><i class="fas fa-envelope mr-2"></i> <a href="mailto:warmi360peru@gmail.com" class="text-white/70 hover:text-white transition">warmi360peru@gmail.com</a></li>
                    <li><i class="fas fa-phone mr-2"></i> <a href="tel:+51987654321" class="text-white/70 hover:text-white transition">+51 987 654 321</a></li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i> Ica, Perú</li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold text-white mb-4">Síguenos</h4>
                <div class="flex space-x-4 justify-center md:justify-start">
                    <a href="https://www.facebook.com/Warmi360?locale=es_LA" class="text-white/70 hover:text-white transition"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white/70 hover:text-white transition"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white/70 hover:text-white transition"><i class="fab fa-tiktok fa-lg"></i></a>
                </div>
            </div>
        </div>
        <div class="mt-8 border-t border-white/10 pt-8 text-center text-white/70 text-sm">
            <p>"Cuando una mujer avanza, ninguna se queda atrás."</p>
            <p class="mt-4">© 2025 WARMI 360 – Todas las mujeres, todos los derechos.</p>
        </div>
    </div>
</footer>

<script src="{{ asset('js/common.js') }}"></script>
