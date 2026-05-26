// Funcionalidades JavaScript para el sistema de Gestión Social

document.addEventListener('DOMContentLoaded', function() {
    inicializarApp();
});

function inicializarApp() {
    // Inicializar eventos de búsqueda
    const searchBar = document.querySelector('.search-bar');
    if (searchBar) {
        searchBar.addEventListener('input', debounce(manejarBusqueda, 300));
    }

    // Inicializar eventos de los tabs inferiores
    const tabItems = document.querySelectorAll('.tab-item');
    tabItems.forEach((tab, index) => {
        tab.addEventListener('click', () => handleTabClick(index));
    });

    // Inicializar tooltips
    inicializarTooltips();

    // Inicializar animaciones
    inicializarAnimaciones();

    // Manejo de carga de archivos
    inicializarCargaArchivos();
}

// Función de búsqueda
function manejarBusqueda(e) {
    const termino = e.target.value.toLowerCase();
    console.log('Buscando:', termino);

    // Aquí se puede añadir lógica de búsqueda en tiempo real
    // Por ejemplo, filtrar documentos, expedientes, etc.
}

// Debounce para búsqueda
function debounce(fn, delay) {
    let timeoutId;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
    };
}

// Manejo de tabs
function handleTabClick(index) {
    const tabs = ['Formatos PDF', 'Contacto Tutor', 'Reglamento', 'Historial'];
    console.log('Tab seleccionado:', tabs[index]);

    // Aquí se pueden cargar diferentes secciones
    switch(index) {
        case 0:
            cargarFormatosPDF();
            break;
        case 1:
            cargarContactoTutor();
            break;
        case 2:
            cargarReglamento();
            break;
        case 3:
            cargarHistorial();
            break;
    }
}

function cargarFormatosPDF() {
    console.log('Cargando formatos PDF...');
    // Implementar lógica para cargar formatos
}

function cargarContactoTutor() {
    console.log('Cargando contacto del tutor...');
    // Implementar lógica para cargar contacto
}

function cargarReglamento() {
    console.log('Cargando reglamento...');
    // Implementar lógica para cargar reglamento
}

function cargarHistorial() {
    console.log('Cargando historial...');
    // Implementar lógica para cargar historial
}

// Inicializar tooltips
function inicializarTooltips() {
    const elementos = document.querySelectorAll('[title]');
    elementos.forEach(elem => {
        elem.addEventListener('mouseenter', mostrarTooltip);
        elem.addEventListener('mouseleave', ocultarTooltip);
    });
}

function mostrarTooltip(e) {
    const title = e.target.getAttribute('title');
    if (!title) return;

    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = title;
    tooltip.style.cssText = `
        position: absolute;
        background: rgba(0,0,0,0.8);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        z-index: 1000;
        pointer-events: none;
    `;

    const rect = e.target.getBoundingClientRect();
    tooltip.style.top = (rect.top - 30) + 'px';
    tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';

    document.body.appendChild(tooltip);
    e.target._tooltip = tooltip;
}

function ocultarTooltip(e) {
    if (e.target._tooltip) {
        e.target._tooltip.remove();
        e.target._tooltip = null;
    }
}

// Animaciones al cargar
function inicializarAnimaciones() {
    // Animar tarjetas al entrar en vista
    const cards = document.querySelectorAll('.card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease-out';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(card => observer.observe(card));
}

// Carga de archivos
function inicializarCargaArchivos() {
    const dropZones = document.querySelectorAll('[data-upload-zone]');

    dropZones.forEach(zone => {
        zone.addEventListener('dragover', (e) => {
            e.preventDefault();
            zone.style.borderColor = '#1a3fc4';
            zone.style.backgroundColor = '#e8eeff';
        });

        zone.addEventListener('dragleave', () => {
            zone.style.borderColor = '#e5e7eb';
            zone.style.backgroundColor = 'transparent';
        });

        zone.addEventListener('drop', (e) => {
            e.preventDefault();
            zone.style.borderColor = '#e5e7eb';
            zone.style.backgroundColor = 'transparent';

            const files = e.dataTransfer.files;
            procesarArchivos(files);
        });
    });

    // Manejador de clic para subir archivos
    const uploadButtons = document.querySelectorAll('[data-upload-btn]');
    uploadButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.createElement('input');
            input.type = 'file';
            input.multiple = true;
            input.accept = '.pdf,.doc,.docx,.xlsx,.xls';
            input.addEventListener('change', (e) => {
                procesarArchivos(e.target.files);
            });
            input.click();
        });
    });
}

function procesarArchivos(files) {
    const archivosArray = Array.from(files);
    console.log('Archivos seleccionados:', archivosArray.length);

    archivosArray.forEach(archivo => {
        // Validar tipo y tamaño
        const tiposPermitidos = ['application/pdf', 'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];

        const tamanioMaximo = 10 * 1024 * 1024; // 10MB

        if (!tiposPermitidos.includes(archivo.type)) {
            mostrarAlerta(`Tipo de archivo no permitido: ${archivo.name}`, 'error');
            return;
        }

        if (archivo.size > tamanioMaximo) {
            mostrarAlerta(`Archivo muy grande: ${archivo.name}`, 'error');
            return;
        }

        // Subir archivo
        subirArchivo(archivo);
    });
}

function subirArchivo(archivo) {
    const formData = new FormData();
    formData.append('archivo', archivo);

    console.log('Subiendo:', archivo.name);

    // Simulación de carga (en producción sería real)
    mostrarAlerta(`Archivo ${archivo.name} subido correctamente`, 'success');

    // En producción:
    // fetch('upload.php', {
    //     method: 'POST',
    //     body: formData
    // })
    // .then(response => response.json())
    // .then(data => {
    //     if (data.success) {
    //         mostrarAlerta(`${archivo.name} subido correctamente`, 'success');
    //         recargarDocumentos();
    //     } else {
    //         mostrarAlerta(data.message, 'error');
    //     }
    // })
    // .catch(error => {
    //     mostrarAlerta('Error al subir archivo', 'error');
    //     console.error(error);
    // });
}

// Mostrar alertas
function mostrarAlerta(mensaje, tipo = 'info') {
    const alerta = document.createElement('div');
    alerta.className = `alerta alerta-${tipo}`;
    alerta.textContent = mensaje;
    alerta.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        z-index: 2000;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
        ${tipo === 'success' ? 'background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7;' : ''}
        ${tipo === 'error' ? 'background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;' : ''}
        ${tipo === 'info' ? 'background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd;' : ''}
    `;

    document.body.appendChild(alerta);

    setTimeout(() => {
        alerta.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => alerta.remove(), 300);
    }, 3000);
}

// Funciones de navegación
function irA(pagina) {
    window.location.href = pagina + '.php';
}

function cerrarSesion() {
    if (confirm('¿Deseas cerrar sesión?')) {
        window.location.href = 'logout.php';
    }
}

// Funciones de utilidad
function formatoFecha(fecha) {
    const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(fecha).toLocaleDateString('es-ES', opciones);
}

function porcentajeProgreso(completado, total) {
    return Math.round((completado / total) * 100);
}

// Exportar a PDF (simulado)
function exportarPDF(nombre) {
    console.log('Generando PDF:', nombre);
    mostrarAlerta(`Descargando ${nombre}...`, 'info');
}

// Estadísticas y actualizaciones en tiempo real
function actualizarEstadisticas() {
    // Aquí se pueden hacer llamadas AJAX para actualizar datos en tiempo real
    console.log('Actualizando estadísticas...');
}

// Iniciar actualización periódica (cada 5 minutos)
setInterval(actualizarEstadisticas, 5 * 60 * 1000);

// Agregar estilos dinámicos de animaciones
const estilosAnimacion = document.createElement('style');
estilosAnimacion.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100px);
        }
    }

    .alerta {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
`;
document.head.appendChild(estilosAnimacion);

// Soporte para modo oscuro (opcional)
function toggleModoOscuro() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('modo-oscuro', document.body.classList.contains('dark-mode'));
}

// Cargar preferencia de modo oscuro
window.addEventListener('load', () => {
    if (localStorage.getItem('modo-oscuro') === 'true') {
        document.body.classList.add('dark-mode');
    }
});
