<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moodie — Sistema de Gestión de Cursos</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <header class="app-header">
        <div class="container header-content">
            <div>
                <h1>Moodie</h1>
                <p class="subtitle">Sistema de Gestión de Cursos, Estudiantes e Inscripciones</p>
            </div>
        </div>
    </header>

    <main class="container">
        <div id="alert-box" class="alert hidden" role="alert" aria-live="polite"></div>

        <nav class="tabs" aria-label="Secciones principales">
            <button type="button" class="tab-btn active" data-tab="cursos">Cursos</button>
            <button type="button" class="tab-btn" data-tab="estudiantes">Estudiantes</button>
            <button type="button" class="tab-btn" data-tab="inscripciones">Inscripciones</button>
        </nav>

        <section id="tab-cursos" class="tab-panel active">
            <div class="grid-layout">
                <article class="card">
                    <h2 id="curso-form-title">Nuevo Curso</h2>
                    <form id="curso-form" class="form-stack">
                        <input type="hidden" id="curso-id" value="">

                        <div class="form-group">
                            <label for="curso-nombre">Nombre del curso</label>
                            <input type="text" id="curso-nombre" name="nombre" maxlength="150" required placeholder="Ej. Desarrollo Web con PHP 8.4">
                        </div>

                        <div class="form-group">
                            <label for="curso-descripcion">Descripción</label>
                            <textarea id="curso-descripcion" name="descripcion" rows="3" placeholder="Resumen del contenido del curso"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="curso-inicio">Fecha de inicio</label>
                                <input type="date" id="curso-inicio" name="fecha_inicio" required>
                            </div>
                            <div class="form-group">
                                <label for="curso-fin">Fecha de fin</label>
                                <input type="date" id="curso-fin" name="fecha_fin" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" id="curso-submit-btn">Guardar Curso</button>
                            <button type="button" class="btn btn-secondary hidden" id="curso-cancel-btn">Cancelar</button>
                        </div>
                    </form>
                </article>

                <article class="card">
                    <div class="card-header">
                        <h2>Listado de Cursos</h2>
                        <span class="badge" id="cursos-count">0</span>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Inicio</th>
                                    <th>Fin</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="cursos-tbody"></tbody>
                        </table>
                    </div>
                </article>
            </div>
        </section>

        <section id="tab-estudiantes" class="tab-panel">
            <div class="grid-layout">
                <article class="card">
                    <h2 id="estudiante-form-title">Nuevo Estudiante</h2>
                    <form id="estudiante-form" class="form-stack">
                        <input type="hidden" id="estudiante-id" value="">

                        <div class="form-group">
                            <label for="estudiante-cedula">Cédula</label>
                            <input type="text" id="estudiante-cedula" name="estudiante_id" maxlength="10" pattern="\d{10}" inputmode="numeric" required placeholder="Ej. 0912345678">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="estudiante-nombre">Nombre</label>
                                <input type="text" id="estudiante-nombre" name="nombre" maxlength="100" required placeholder="Ej. Ana">
                            </div>
                            <div class="form-group">
                                <label for="estudiante-apellido">Apellido</label>
                                <input type="text" id="estudiante-apellido" name="apellido" maxlength="100" required placeholder="Ej. García">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="estudiante-email">Correo electrónico</label>
                            <input type="email" id="estudiante-email" name="email" maxlength="150" required placeholder="Ej. ana.garcia@gmail.com">
                        </div>

                        <div class="form-group">
                            <label for="estudiante-nacimiento">Fecha de nacimiento</label>
                            <input type="date" id="estudiante-nacimiento" name="fecha_nacimiento" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary" id="estudiante-submit-btn">Guardar Estudiante</button>
                            <button type="button" class="btn btn-secondary hidden" id="estudiante-cancel-btn">Cancelar</button>
                        </div>
                    </form>
                </article>

                <article class="card">
                    <div class="card-header">
                        <h2>Listado de Estudiantes</h2>
                        <span class="badge" id="estudiantes-count">0</span>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Cédula</th>
                                    <th>Nombre completo</th>
                                    <th>Email</th>
                                    <th>Nacimiento</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="estudiantes-tbody"></tbody>
                        </table>
                    </div>
                </article>
            </div>
        </section>

        <section id="tab-inscripciones" class="tab-panel">
            <div class="grid-layout">
                <article class="card">
                    <h2>Nueva Inscripción</h2>
                    <form id="inscripcion-form" class="form-stack">
                        <div class="form-group">
                            <label for="inscripcion-curso">Curso</label>
                            <select id="inscripcion-curso" name="curso_id" required>
                                <option value="">Seleccione un curso...</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="inscripcion-estudiante">Estudiante</label>
                            <select id="inscripcion-estudiante" name="estudiante_id" required>
                                <option value="">Seleccione un estudiante...</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Inscribir Estudiante</button>
                        </div>
                    </form>
                </article>

                <article class="card">
                    <div class="card-header">
                        <h2>Inscripciones Activas</h2>
                        <span class="badge" id="inscripciones-count">0</span>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Curso</th>
                                    <th>Estudiante</th>
                                    <th>Email</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="inscripciones-tbody"></tbody>
                        </table>
                    </div>
                </article>
            </div>
        </section>
    </main>
</body>
</html>
