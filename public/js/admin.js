// --- Lógica de Modales ---
let modalBackdrop = null;

function getModalBackdrop() {
    if (!modalBackdrop) {
        modalBackdrop = document.getElementById('modal-backdrop');
    }
    return modalBackdrop;
}

function openModal(modalType, data = null) {
    const backdrop = getModalBackdrop();
    if (!backdrop) {
        console.error('Modal backdrop not found');
        return;
    }
    
    // Ocultar todos los contenidos de modales primero
    document.querySelectorAll('.modal-content').forEach(modal => {
        modal.classList.remove('visible');
    });

    // Mostrar el contenido del modal específico
    const modalContent = document.getElementById(`modal-content-${modalType}`);
    if (!modalContent) {
        console.error(`Modal content ${modalType} not found`);
        return;
    }
    
    if (modalContent) {
        
        if (modalType === 'add-producto') {
            const form = modalContent.querySelector('form');
            if (data) {
                document.getElementById('modal-producto-title').textContent = 'Editar Producto';
                form.querySelector('#producto-id').value = data.id;
                form.querySelector('#producto-nombre').value = data.nombre;
                form.querySelector('#producto-precio').value = data.precio;
                form.querySelector('#producto-stock').value = data.stock;
                form.querySelector('#producto-categoria').value = data.categoria;
                form.querySelector('#producto-img').value = data.img;
                form.querySelector('#producto-desc').value = data.desc;
            } else {
                document.getElementById('modal-producto-title').textContent = 'Añadir Producto';
                form.reset();
                form.querySelector('#producto-id').value = '';
            }
        }
        
        if (modalType === 'add-recurso') {
            const form = modalContent.querySelector('form');
            if (form) {
                if (data) {
                    document.getElementById('modal-recurso-title').textContent = 'Editar Recurso';
                    form.querySelector('#recurso-id').value = data.id;
                    form.querySelector('#recurso-titulo').value = data.titulo;
                    form.querySelector('#recurso-tipo').value = data.tipo;
                    form.querySelector('#recurso-autor').value = data.autor;
                    form.querySelector('#recurso-enlace').value = data.enlace || '';
                    form.querySelector('#recurso-desc').value = data.desc;
                } else {
                    document.getElementById('modal-recurso-title').textContent = 'Nuevo Recurso';
                    form.reset();
                    form.querySelector('#recurso-id').value = '';
                }
            }
        }
        
        if (modalType === 'add-evento') {
            const form = modalContent.querySelector('form');
            if (data) {
                document.getElementById('modal-evento-title').textContent = 'Editar Evento';
                form.querySelector('#evento-id').value = data.id;
                form.querySelector('#evento-titulo').value = data.titulo;
                form.querySelector('#evento-fecha').value = data.fecha;
                form.querySelector('#evento-hora').value = data.hora;
                form.querySelector('#evento-desc').value = data.desc;
            } else {
                document.getElementById('modal-evento-title').textContent = 'Añadir Evento';
                form.reset();
                form.querySelector('#evento-id').value = '';
            }
        }

        if (modalType === 'edit-plan') {
            const form = modalContent.querySelector('form');
            const featuresList = document.getElementById('plan-features-list');
            
            if (data) {
                document.getElementById('modal-plan-title').textContent = `Editar ${data.nombre}`;
                document.getElementById('plan-id').value = data.id;
                document.getElementById('plan-nombre').value = data.nombre;
                document.getElementById('plan-precio').value = data.precio;
                document.getElementById('plan-desc').value = data.desc || '';
                if (document.getElementById('plan-duracion')) {
                    document.getElementById('plan-duracion').value = data.duracion || '';
                }
                
                // Limpiar features list si existe
                if (featuresList) {
                    featuresList.innerHTML = '';
                }
            }
        }
        
        modalContent.classList.add('visible');
    }

    // Mostrar el backdrop
    backdrop.classList.remove('hidden');
    backdrop.classList.add('flex');
    document.body.classList.add('modal-open');
}

function closeModal(event) {
    const backdrop = getModalBackdrop();
    if (!backdrop) return;
    
    // Si hay un evento, verificar que sea un click en el backdrop o un botón de cerrar
    if (event && event.target) {
        // Si el evento viene de un botón, permitir cerrar
        if (event.target.closest('button') && (event.target.textContent.includes('×') || event.target.textContent.includes('Cancelar'))) {
            // Continuar con el cierre
        } else if (event.target === backdrop) {
            // Click en el backdrop
        } else {
            // No permitir cerrar si es otro elemento
            return;
        }
    }
    
    backdrop.classList.add('hidden');
    backdrop.classList.remove('flex');
    document.body.classList.remove('modal-open');
    document.querySelectorAll('.modal-content').forEach(modal => {
        modal.classList.remove('visible');
    });
}

// --- Gestor de Características del Plan ---
function createFeatureLi(text) {
    const li = document.createElement('li');
    li.className = 'glassmorphism-card p-2 rounded-lg flex justify-between items-center bg-white/60';
    li.innerHTML = `
        <span class="text-text-muted text-sm">${text}</span>
        <button type="button" onclick="removeFeature(this)" class="bg-red-100 text-red-600 p-1 rounded-full text-xs hover:bg-red-500 hover:text-white transition w-6 h-6">
            <i class="fas fa-trash"></i>
        </button>
    `;
    return li;
}

function addFeature() {
    const input = document.getElementById('new-feature-input');
    const list = document.getElementById('plan-features-list');
    const text = input.value.trim();
    if (text) {
        list.appendChild(createFeatureLi(text));
        input.value = '';
    }
}

function removeFeature(button) {
    button.parentElement.remove();
}

function savePlan() {
    const id = document.getElementById('plan-id').value;
    const nombre = document.getElementById('plan-nombre').value;
    const precio = document.getElementById('plan-precio').value;
    const desc = document.getElementById('plan-desc').value;
    
    if (!id || !precio) {
        alert('Por favor completa los campos requeridos');
        return;
    }
    
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/admin/planes/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({
            nombre: nombre,
            precio: precio,
            descripcion: desc
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ Plan actualizado correctamente', 'success');
            closeModal({ target: document.getElementById('modal-backdrop') });
            // Recargar la página después de 1 segundo
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast('❌ Error: ' + (data.error || 'No se pudo guardar'), 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('❌ Error al guardar el plan', 'error');
    });
}

// --- Chatbot ---
// Usar la variable global chatbotWindow de common.js
// No declarar aquí para evitar duplicación

function toggleChatbot() {
    if (!chatbotWindow) {
        chatbotWindow = document.getElementById('chatbot-window');
    }
    if (chatbotWindow && chatbotWindow.classList.contains('hidden')) {
        chatbotWindow.classList.remove('hidden');
        chatbotWindow.classList.add('flex');
    } else if (chatbotWindow) {
        chatbotWindow.classList.add('hidden');
        chatbotWindow.classList.remove('flex');
    }
}

function sendMessage() {
    const input = document.getElementById('user-input');
    const chatBody = document.getElementById('chat-body');
    const message = input.value.trim();

    if (message) {
        const userMsg = document.createElement('div');
        userMsg.className = 'flex justify-end mb-3 chat-bubble';
        userMsg.innerHTML = `<div class="bg-primary text-white p-3 rounded-lg max-w-xs shadow">${message}</div>`;
        chatBody.appendChild(userMsg);
        setTimeout(() => userMsg.classList.add('visible'), 50);

        input.value = '';
        chatBody.scrollTop = chatBody.scrollHeight;
        
        setTimeout(() => {
            const botMsg = document.createElement('div');
            botMsg.className = 'flex justify-start mb-3 chat-bubble';
            botMsg.innerHTML = `<div class="bg-background-light text-text-dark p-3 rounded-lg max-w-xs shadow">Gracias por tu mensaje. Un especialista se pondrá en contacto contigo pronto.</div>`;
            chatBody.appendChild(botMsg);
            setTimeout(() => botMsg.classList.add('visible'), 50);
            chatBody.scrollTop = chatBody.scrollHeight;
        }, 1200);
    }
}

if (document.getElementById('user-input')) {
    document.getElementById('user-input').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
}

// --- Lógica de Edición en Línea ---
function toggleEdit(button, rowId) {
    const row = button.closest('.table-row-card');
    if (!row) return;
    
    const isEditing = row.classList.contains('editing');
    row.classList.toggle('editing');
    
    const editBtn = row.querySelector('.edit-btn');
    const saveBtn = row.querySelector('.save-btn');
    
    if (isEditing) {
        editBtn.classList.remove('hidden');
        saveBtn.classList.add('hidden');
    } else {
        editBtn.classList.add('hidden');
        saveBtn.classList.remove('hidden');
    }
}

function saveEdit(button, rowId) {
    const row = button.closest('.table-row-card');
    if (!row) return;
    
    row.classList.remove('editing');
    row.querySelector('.edit-btn').classList.remove('hidden');
    row.querySelector('.save-btn').classList.add('hidden');
    
    row.querySelectorAll('.editable-field').forEach(field => {
        const input = field.querySelector('.edit-input');
        const text = field.querySelector('.display-text');
        
        if (input) {
            if (input.tagName === 'SELECT') {
                const selectedText = input.options[input.selectedIndex].text;
                text.textContent = selectedText;
            } else {
                text.textContent = input.value;
            }
        }
    });

    const feedback = row.querySelector('.save-feedback');
    if (feedback) {
        feedback.classList.remove('hidden');
        feedback.classList.add('visible');
        setTimeout(() => {
            feedback.classList.remove('visible');
            feedback.classList.add('hidden');
        }, 2000);
    }
}

// --- Animación de Contadores ---
function animateCounter(el) {
    const target = +el.getAttribute('data-target');
    const duration = 1500;
    const stepTime = 20;
    const steps = duration / stepTime;
    const increment = target / steps;
    let current = 0;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            el.textContent = target.toLocaleString('es-ES');
            clearInterval(timer);
        } else {
            el.textContent = Math.floor(current).toLocaleString('es-ES');
        }
    }, stepTime);
}

// Observador de intersección para animaciones
const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            if (entry.target.hasAttribute('data-target')) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        }
    });
}, { threshold: 0.2 });

document.querySelectorAll('.reveal').forEach(el => {
    counterObserver.observe(el);
});

// Ejecutar contadores en dashboard al cargar
document.querySelectorAll('[data-target]').forEach(el => {
    animateCounter(el);
});

// --- Toast Notifications ---
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed bottom-6 right-6 p-4 rounded-lg text-white shadow-lg z-50 transition-all duration-300`;
    
    if (type === 'success') {
        toast.classList.add('bg-green-500');
    } else if (type === 'error') {
        toast.classList.add('bg-red-500');
    } else {
        toast.classList.add('bg-blue-500');
    }
    
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// --- Funciones de Biblioteca ---
function guardarRecurso() {
    const id = document.getElementById('recurso-id').value;
    const titulo = document.getElementById('recurso-titulo').value;
    const tipo = document.getElementById('recurso-tipo').value;
    const autor = document.getElementById('recurso-autor').value;
    const enlace = document.getElementById('recurso-enlace').value;
    const descripcion = document.getElementById('recurso-desc').value;

    if (!titulo || !tipo || !autor) {
        showToast('Por favor completa los campos requeridos', 'error');
        return;
    }

    const data = {
        titulo,
        tipo,
        autor,
        enlace: enlace || null,
        descripcion
    };

    const url = id ? `/admin/biblioteca/${id}` : '/admin/biblioteca';
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeModal({ target: document.getElementById('modal-backdrop') });
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(data.error || 'Error al guardar', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error al guardar el recurso', 'error');
    });
}

// --- Funciones de Eventos ---
function guardarEvento() {
    const id = document.getElementById('evento-id').value;
    const titulo = document.getElementById('evento-titulo').value;
    const fecha = document.getElementById('evento-fecha').value;
    const hora = document.getElementById('evento-hora').value;
    const descripcion = document.getElementById('evento-desc').value;

    // Validación
    if (!titulo || !fecha || !hora) {
        showToast('Por favor completa todos los campos requeridos', 'error');
        return;
    }

    // Log para debug
    console.log('Guardando evento:', { id, titulo, fecha, hora, descripcion });

    const payload = {
        titulo: titulo.trim(),
        fecha: fecha,
        hora: hora,
        descripcion: descripcion.trim()
    };

    // Usar la ruta /api/eventos en lugar de /admin/eventos
    const url = id ? `/api/eventos/${id}` : '/api/eventos';
    const method = id ? 'PUT' : 'POST';

    // Obtener CSRF token
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    console.log('Request:', { url, method, token: token ? 'present' : 'missing' });

    // Mostrar indicador de carga
    showToast('Guardando evento...', 'info');

    // Hacer la petición
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token || '',
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload),
        mode: 'same-origin',
        credentials: 'same-origin'
    })
    .then(response => {
        console.log('Response received:', {
            status: response.status,
            statusText: response.statusText,
            headers: {
                contentType: response.headers.get('content-type')
            }
        });
        
        if (response.status === 422) {
            // Validation error
            return response.json().then(data => {
                console.error('Validation errors:', data);
                throw new Error('Validación: ' + JSON.stringify(data.errors || data));
            });
        }

        if (response.status === 500) {
            return response.text().then(text => {
                console.error('Server error:', text);
                throw new Error('Error del servidor (500)');
            });
        }

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        // Log antes de parsear JSON
        console.log('Attempting to parse JSON response...');
        
        return response.json().then(data => {
            console.log('JSON parsed successfully:', data);
            return data;
        }).catch(err => {
            console.error('JSON parse error:', err);
            throw new Error('Error al parsear respuesta JSON: ' + err.message);
        });
    })
    .then(data => {
        console.log('Respuesta exitosa:', data);
        
        if (data && data.success) {
            showToast('✅ ' + data.message, 'success');
            
            // Cerrar modal después de un pequeño delay
            setTimeout(() => {
                const backdrop = document.getElementById('modal-backdrop');
                if (backdrop) {
                    backdrop.classList.add('hidden');
                    backdrop.classList.remove('flex');
                }
            }, 500);
            
            // Recargar página después de otro delay
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showToast('❌ Error: ' + (data?.error || 'Error desconocido'), 'error');
        }
    })
    .catch(error => {
        console.error('Error en fetch completo:', error);
        showToast('❌ Error: ' + error.message, 'error');
    });
}

function eliminarRecurso(id) {
    if (!confirm('¿Estás segura de que deseas eliminar este recurso?')) {
        return;
    }

    fetch(`/admin/biblioteca/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 500);
        } else {
            showToast(data.error || 'Error al eliminar', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error al eliminar el recurso', 'error');
    });
}

// Asignar evento al botón de guardar recurso
document.addEventListener('DOMContentLoaded', () => {
    const modalRecurso = document.getElementById('modal-content-add-recurso');
    if (modalRecurso) {
        const btnGuardar = modalRecurso.querySelector('button[type="submit"]');
        if (btnGuardar) {
            btnGuardar.onclick = (e) => {
                e.preventDefault();
                guardarRecurso();
            };
        }
    }
});
