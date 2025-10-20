document.addEventListener('DOMContentLoaded', function() {
    // Inicialización de componentes Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Validación de formularios
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Formateo de fechas en las tablas
    const fechas = document.querySelectorAll('.fecha');
    fechas.forEach(fecha => {
        if (fecha.textContent) {
            const fechaFormateada = new Date(fecha.textContent).toLocaleDateString('es-ES', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            fecha.textContent = fechaFormateada;
        }
    });

    // Confirmación de eliminación
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', function(event) {
            if (!confirm('¿Está seguro de que desea eliminar este registro?')) {
                event.preventDefault();
            }
        });
    });

    // Validación específica para el formulario de préstamos
    const formPrestamo = document.querySelector('#formPrestamo');
    if (formPrestamo) {
        formPrestamo.addEventListener('submit', function(event) {
            const fechaPrestamo = new Date(document.querySelector('#fecha_prestamo').value);
            const fechaDevolucion = new Date(document.querySelector('#fecha_devolucion').value);

            if (fechaDevolucion <= fechaPrestamo) {
                event.preventDefault();
                alert('La fecha de devolución debe ser posterior a la fecha de préstamo');
            }
        });
    }

    // Validación para el año de publicación en el formulario de libros
    const formLibro = document.querySelector('#formLibro');
    if (formLibro) {
        const inputAnio = document.querySelector('#anio_publicacion');
        if (inputAnio) {
            inputAnio.addEventListener('input', function() {
                const anio = parseInt(this.value);
                const anioActual = new Date().getFullYear();
                if (anio > anioActual) {
                    this.setCustomValidity('El año no puede ser mayor al actual');
                } else if (anio < 1000) {
                    this.setCustomValidity('El año debe ser mayor a 1000');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
    }

    // Búsqueda en tiempo real para las tablas
    const inputBusqueda = document.querySelector('#busqueda');
    if (inputBusqueda) {
        inputBusqueda.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tabla = document.querySelector('.table');
            const filas = tabla.querySelectorAll('tbody tr');

            filas.forEach(fila => {
                const texto = fila.textContent.toLowerCase();
                fila.style.display = texto.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // Manejo de la navegación responsiva
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    if (navbarToggler && navbarCollapse) {
        document.addEventListener('click', function(event) {
            const isClickInside = navbarToggler.contains(event.target) || navbarCollapse.contains(event.target);
            
            if (!isClickInside && navbarCollapse.classList.contains('show')) {
                navbarCollapse.classList.remove('show');
            }
        });
    }

    // Inicialización de tooltips para los botones de acción
    const botonesAccion = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    botonesAccion.forEach(boton => {
        new bootstrap.Tooltip(boton);
    });

    // Manejo del estado de los préstamos
    const estadoPrestamos = document.querySelectorAll('.estado-prestamo');
    estadoPrestamos.forEach(estado => {
        const fechaDevolucion = new Date(estado.dataset.fechaDevolucion);
        const hoy = new Date();
        
        if (fechaDevolucion < hoy && estado.textContent.trim().toLowerCase() === 'prestado') {
            estado.classList.remove('bg-warning');
            estado.classList.add('bg-danger');
            estado.textContent = 'Atrasado';
        }
    });
});