'use strict';

const API_BASE = 'api.php';

const state = {
    cursos: [],
    estudiantes: [],
    inscripciones: [],
};

const alertBox = document.getElementById('alert-box');
let alertTimeout = null;

function showAlert(message, type = 'success') {
    if (alertTimeout) {
        clearTimeout(alertTimeout);
    }
    alertBox.textContent = message;
    alertBox.className = `alert ${type}`;
    alertTimeout = setTimeout(() => {
        alertBox.className = 'alert hidden';
    }, 4500);
}

async function apiRequest(resource, options = {}) {
    const { method = 'GET', id = null, body = null } = options;
    const url = id !== null
        ? `${API_BASE}?accion=${resource}&id=${encodeURIComponent(id)}`
        : `${API_BASE}?accion=${resource}`;

    const fetchOptions = {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
    };

    if (body !== null) {
        fetchOptions.body = JSON.stringify(body);
    }

    const response = await fetch(url, fetchOptions);
    const payload = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(payload.error || 'Error inesperado en el servidor.');
    }

    return payload;
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu').forEach((menu) => {
        menu.classList.add('hidden');
    });
}

function renderDeleteDropdown(action, id) {
    return `
        <div class="dropdown">
            <button type="button" class="btn-icon" data-action="toggle-menu" aria-label="Más opciones">&#8942;</button>
            <div class="dropdown-menu hidden">
                <button type="button" class="dropdown-item danger" data-action="${action}" data-id="${escapeHtml(id)}">Eliminar</button>
            </div>
        </div>
    `;
}

// Cambio entre pestañas
function initTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            tabButtons.forEach((b) => b.classList.toggle('active', b === btn));
            tabPanels.forEach((panel) => {
                panel.classList.toggle('active', panel.id === `tab-${target}`);
            });
            closeAllDropdowns();
        });
    });
}

// --- Cursos ---
const cursoForm = document.getElementById('curso-form');
const cursoIdInput = document.getElementById('curso-id');
const cursoNombreInput = document.getElementById('curso-nombre');
const cursoDescripcionInput = document.getElementById('curso-descripcion');
const cursoInicioInput = document.getElementById('curso-inicio');
const cursoFinInput = document.getElementById('curso-fin');
const cursoFormTitle = document.getElementById('curso-form-title');
const cursoSubmitBtn = document.getElementById('curso-submit-btn');
const cursoCancelBtn = document.getElementById('curso-cancel-btn');

async function loadCursos() {
    const res = await apiRequest('cursos');
    state.cursos = res.data || [];
    renderCursos();
    populateInscripcionSelects();
}

function renderCursos() {
    const tbody = document.getElementById('cursos-tbody');
    document.getElementById('cursos-count').textContent = state.cursos.length;

    if (state.cursos.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="empty-state">No hay cursos registrados.</td></tr>';
        return;
    }

    tbody.innerHTML = state.cursos.map((curso) => `
        <tr>
            <td>${curso.curso_id}</td>
            <td>
                <strong>${escapeHtml(curso.nombre)}</strong>
                ${curso.descripcion ? `<br><small>${escapeHtml(curso.descripcion)}</small>` : ''}
            </td>
            <td>${escapeHtml(curso.fecha_inicio)}</td>
            <td>${escapeHtml(curso.fecha_fin)}</td>
            <td>
                <div class="actions-cell">
                    <button type="button" class="btn btn-secondary btn-sm" data-action="edit-curso" data-id="${curso.curso_id}">Editar</button>
                    ${renderDeleteDropdown('delete-curso', curso.curso_id)}
                </div>
            </td>
        </tr>
    `).join('');
}

function resetCursoForm() {
    cursoForm.reset();
    cursoIdInput.value = '';
    cursoFormTitle.textContent = 'Nuevo Curso';
    cursoSubmitBtn.textContent = 'Guardar Curso';
    cursoCancelBtn.classList.add('hidden');
}

function startEditCurso(id) {
    const curso = state.cursos.find((c) => Number(c.curso_id) === Number(id));
    if (!curso) return;

    cursoIdInput.value = curso.curso_id;
    cursoNombreInput.value = curso.nombre;
    cursoDescripcionInput.value = curso.descripcion || '';
    cursoInicioInput.value = curso.fecha_inicio;
    cursoFinInput.value = curso.fecha_fin;

    cursoFormTitle.textContent = `Editar Curso #${curso.curso_id}`;
    cursoSubmitBtn.textContent = 'Actualizar Curso';
    cursoCancelBtn.classList.remove('hidden');
}

cursoCancelBtn.addEventListener('click', resetCursoForm);

cursoForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const id = cursoIdInput.value ? Number(cursoIdInput.value) : null;
    const body = {
        nombre: cursoNombreInput.value.trim(),
        descripcion: cursoDescripcionInput.value.trim(),
        fecha_inicio: cursoInicioInput.value,
        fecha_fin: cursoFinInput.value,
    };

    try {
        const res = id
            ? await apiRequest('cursos', { method: 'PUT', id, body })
            : await apiRequest('cursos', { method: 'POST', body });
        showAlert(res.message || 'Operación realizada correctamente.');
        resetCursoForm();
        await Promise.all([loadCursos(), loadInscripciones()]);
    } catch (error) {
        showAlert(error.message, 'error');
    }
});

// --- Estudiantes ---
const estudianteForm = document.getElementById('estudiante-form');
const estudianteIdInput = document.getElementById('estudiante-id');
const estudianteCedulaInput = document.getElementById('estudiante-cedula');
const estudianteNombreInput = document.getElementById('estudiante-nombre');
const estudianteApellidoInput = document.getElementById('estudiante-apellido');
const estudianteEmailInput = document.getElementById('estudiante-email');
const estudianteNacimientoInput = document.getElementById('estudiante-nacimiento');
const estudianteFormTitle = document.getElementById('estudiante-form-title');
const estudianteSubmitBtn = document.getElementById('estudiante-submit-btn');
const estudianteCancelBtn = document.getElementById('estudiante-cancel-btn');

async function loadEstudiantes() {
    const res = await apiRequest('estudiantes');
    state.estudiantes = res.data || [];
    renderEstudiantes();
    populateInscripcionSelects();
}

function renderEstudiantes() {
    const tbody = document.getElementById('estudiantes-tbody');
    document.getElementById('estudiantes-count').textContent = state.estudiantes.length;

    if (state.estudiantes.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="empty-state">No hay estudiantes registrados.</td></tr>';
        return;
    }

    tbody.innerHTML = state.estudiantes.map((est) => `
        <tr>
            <td>${escapeHtml(est.estudiante_id)}</td>
            <td>${escapeHtml(est.nombre)} ${escapeHtml(est.apellido)}</td>
            <td>${escapeHtml(est.email)}</td>
            <td>${escapeHtml(est.fecha_nacimiento)}</td>
            <td>
                <div class="actions-cell">
                    <button type="button" class="btn btn-secondary btn-sm" data-action="edit-estudiante" data-id="${escapeHtml(est.estudiante_id)}">Editar</button>
                    ${renderDeleteDropdown('delete-estudiante', est.estudiante_id)}
                </div>
            </td>
        </tr>
    `).join('');
}

function resetEstudianteForm() {
    estudianteForm.reset();
    estudianteIdInput.value = '';
    estudianteFormTitle.textContent = 'Nuevo Estudiante';
    estudianteSubmitBtn.textContent = 'Guardar Estudiante';
    estudianteCancelBtn.classList.add('hidden');
}

function startEditEstudiante(id) {
    const est = state.estudiantes.find((e) => String(e.estudiante_id) === String(id));
    if (!est) return;

    // Guarda la cédula original en el campo oculto por si el usuario la corrige
    estudianteIdInput.value = est.estudiante_id;
    estudianteCedulaInput.value = est.estudiante_id;
    estudianteNombreInput.value = est.nombre;
    estudianteApellidoInput.value = est.apellido;
    estudianteEmailInput.value = est.email;
    estudianteNacimientoInput.value = est.fecha_nacimiento;

    estudianteFormTitle.textContent = `Editar Estudiante (${est.estudiante_id})`;
    estudianteSubmitBtn.textContent = 'Actualizar Estudiante';
    estudianteCancelBtn.classList.remove('hidden');
}

estudianteCancelBtn.addEventListener('click', resetEstudianteForm);

estudianteForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const editingId = estudianteIdInput.value.trim();
    const cedula = estudianteCedulaInput.value.trim();

    if (!/^\d{10}$/.test(cedula)) {
        showAlert('La cédula debe tener exactamente 10 dígitos numéricos.', 'error');
        return;
    }

    const body = {
        estudiante_id: cedula,
        nombre: estudianteNombreInput.value.trim(),
        apellido: estudianteApellidoInput.value.trim(),
        email: estudianteEmailInput.value.trim(),
        fecha_nacimiento: estudianteNacimientoInput.value,
    };

    if (editingId) {
        body.cedula_actual = editingId;
        body.nueva_cedula = cedula;
    }

    try {
        const res = editingId
            ? await apiRequest('estudiantes', { method: 'PUT', id: editingId, body })
            : await apiRequest('estudiantes', { method: 'POST', body });
        showAlert(res.message || 'Operación realizada correctamente.');
        resetEstudianteForm();
        await Promise.all([loadEstudiantes(), loadInscripciones()]);
    } catch (error) {
        showAlert(error.message, 'error');
    }
});

// --- Inscripciones ---
const inscripcionForm = document.getElementById('inscripcion-form');
const inscripcionCursoSelect = document.getElementById('inscripcion-curso');
const inscripcionEstudianteSelect = document.getElementById('inscripcion-estudiante');

function populateInscripcionSelects() {
    const currentCurso = inscripcionCursoSelect.value;
    const currentEstudiante = inscripcionEstudianteSelect.value;

    inscripcionCursoSelect.innerHTML = '<option value="">Seleccione un curso...</option>' +
        state.cursos.map((c) => `<option value="${c.curso_id}">${escapeHtml(c.nombre)}</option>`).join('');

    inscripcionEstudianteSelect.innerHTML = '<option value="">Seleccione un estudiante...</option>' +
        state.estudiantes.map((e) => `<option value="${escapeHtml(e.estudiante_id)}">${escapeHtml(e.nombre)} ${escapeHtml(e.apellido)} (${escapeHtml(e.estudiante_id)})</option>`).join('');

    if (currentCurso) inscripcionCursoSelect.value = currentCurso;
    if (currentEstudiante) inscripcionEstudianteSelect.value = currentEstudiante;
}

async function loadInscripciones() {
    const res = await apiRequest('inscripciones');
    state.inscripciones = res.data || [];
    renderInscripciones();
}

function renderInscripciones() {
    const tbody = document.getElementById('inscripciones-tbody');
    document.getElementById('inscripciones-count').textContent = state.inscripciones.length;

    if (state.inscripciones.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-state">No hay inscripciones registradas.</td></tr>';
        return;
    }

    tbody.innerHTML = state.inscripciones.map((ins) => `
        <tr>
            <td>${ins.inscripcion_id}</td>
            <td>${escapeHtml(ins.curso_nombre)}</td>
            <td>${escapeHtml(ins.estudiante_nombre)} ${escapeHtml(ins.estudiante_apellido)}</td>
            <td>${escapeHtml(ins.estudiante_email)}</td>
            <td>${escapeHtml(String(ins.fecha_inscripcion).slice(0, 16).replace('T', ' '))}</td>
            <td>
                <div class="actions-cell">
                    ${renderDeleteDropdown('delete-inscripcion', ins.inscripcion_id)}
                </div>
            </td>
        </tr>
    `).join('');
}

inscripcionForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const body = {
        curso_id: Number(inscripcionCursoSelect.value),
        estudiante_id: inscripcionEstudianteSelect.value.trim(),
    };

    try {
        const res = await apiRequest('inscripciones', { method: 'POST', body });
        showAlert(res.message || 'Inscripción registrada.');
        inscripcionForm.reset();
        await loadInscripciones();
    } catch (error) {
        showAlert(error.message, 'error');
    }
});

// Acciones de tabla y cierre del menú desplegable al hacer clic afuera
document.addEventListener('click', async (event) => {
    const btn = event.target.closest('button[data-action]');
    if (!btn) {
        closeAllDropdowns();
        return;
    }

    const action = btn.dataset.action;

    if (action === 'toggle-menu') {
        const menu = btn.nextElementSibling;
        const wasHidden = menu.classList.contains('hidden');
        closeAllDropdowns();
        if (wasHidden) {
            menu.classList.remove('hidden');
        }
        return;
    }

    closeAllDropdowns();
    const rawId = btn.dataset.id;

    try {
        if (action === 'edit-curso') {
            startEditCurso(Number(rawId));
        } else if (action === 'delete-curso') {
            if (!confirm('¿Eliminar este curso? También se eliminarán sus inscripciones.')) return;
            const id = Number(rawId);
            const res = await apiRequest('cursos', { method: 'DELETE', id });
            showAlert(res.message || 'Curso eliminado.');
            if (Number(cursoIdInput.value) === id) resetCursoForm();
            await Promise.all([loadCursos(), loadInscripciones()]);
        } else if (action === 'edit-estudiante') {
            startEditEstudiante(rawId);
        } else if (action === 'delete-estudiante') {
            if (!confirm('¿Eliminar este estudiante? También se eliminarán sus inscripciones.')) return;
            const res = await apiRequest('estudiantes', { method: 'DELETE', id: rawId });
            showAlert(res.message || 'Estudiante eliminado.');
            if (estudianteIdInput.value === rawId) resetEstudianteForm();
            await Promise.all([loadEstudiantes(), loadInscripciones()]);
        } else if (action === 'delete-inscripcion') {
            if (!confirm('¿Eliminar esta inscripción?')) return;
            const res = await apiRequest('inscripciones', { method: 'DELETE', id: Number(rawId) });
            showAlert(res.message || 'Inscripción eliminada.');
            await loadInscripciones();
        }
    } catch (error) {
        showAlert(error.message, 'error');
    }
});

document.addEventListener('DOMContentLoaded', async () => {
    initTabs();
    try {
        await Promise.all([loadCursos(), loadEstudiantes(), loadInscripciones()]);
    } catch (error) {
        showAlert(error.message, 'error');
    }
});
