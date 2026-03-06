# Arquitectura y Mapa de Enlaces - Sistema ETBB

> **Framework:** UserSpice (PHP)  
> **Biblioteca tablas:** Tabulator (JavaScript)  
> **Última actualización:** Febrero 2025  

Este documento describe la estructura de enlaces entre los archivos PHP principales, JavaScript, Ajax, CRUD y XMLHTTP del sistema. Es una referencia indispensable al modificar funcionalidades para evitar romper cadenas de dependencias.

---

## Índice

1. [Convenciones de rutas](#convenciones-de-rutas)
2. [Estructura de carpetas](#estructura-de-carpetas)
3. [Diagrama general del flujo](#diagrama-general-del-flujo)
4. [Mapa detallado por archivo PHP](#mapa-detallado-por-archivo-php)
5. [Resumen de endpoints Ajax/XMLHTTP/CRUD](#resumen-de-endpoints)
6. [Advertencias y puntos críticos](#advertencias-y-puntos-críticos)

---

## Convenciones de rutas

Las rutas relativas se interpretan según el **contexto del navegador** al cargar la página:

| Página cargada | Contexto URL base | `../ajax/` apunta a |
|---------------|------------------|---------------------|
| `php/ficha_legajo.php` | `/etbb/php/` | `/etbb/ajax/` |
| `php/buscar_alumno.php` | `/etbb/php/` | `/etbb/ajax/` |

- **`../`** = subir un nivel desde la carpeta donde está la página actual (normalmente `php/`)
- **`<?=$us_url_root?>`** = ruta configurable (puede incluir o no el subdirectorio del proyecto según la configuración de UserSpice)

---

## Estructura de carpetas

```
etbb/
├── php/           # Páginas principales (lógica de presentación + carga de JS)
├── js/
│   ├── pages/     # Lógica de página (eventos, Tabulator, formularios)
│   └── tables/    # Definición de tablas Tabulator (solo ficha_legajo.js actualmente)
├── ajax/          # Endpoints que devuelven JSON (datos para Tabulator y peticiones AJAX)
├── xmlhttp/       # Endpoints para peticiones asíncronas (GET/POST, respuestas variadas)
├── crud/          # Operaciones de inserción/actualización/eliminación
├── modales/       # Fragmentos HTML de modales (incluidos vía require)
└── docs/          # Documentación (este archivo)
```

---

## Diagrama general del flujo

```
┌─────────────────┐
│  php/*.php      │  Página principal (HTML + require modales)
└────────┬────────┘
         │ carga al final
         ▼
┌─────────────────┐     ajaxURL / $.ajax / xmlhttp.open
│  js/pages/*.js  │ ───────────────────────────────────────►  ajax/*.php
│  js/tables/*.js │                                            xmlhttp/*.php
└────────┬────────┘                                            crud/*.php
         │
         │ form.action / submit()
         ▼
┌─────────────────┐
│  Forms HTML     │ ──────────────────────────────────────►  crud/*.php
│  (action=)      │                                            xmlhttp/*.php
└─────────────────┘                                            php/*.php
```

---

## Mapa detallado por archivo PHP

### 1. `php/ficha_legajo.php`

**Descripción:** Ficha del alumno (legajo). Cuatrimestres, acreditación, finales, inscripción, certificados, eliminación.

| Origen | Destino | Tipo | Parámetros / Control | Propósito |
|--------|---------|------|----------------------|-----------|
| Carga JS | `js/tables/ficha_legajo.js` | script | - | Tablas Tabulator (cuatrimestres, acreditación, finales, eliminar materias) |
| Carga JS | `js/pages/ficha_legajo.js` | script | - | Certificado analítico, botón eliminar alumno |
| Carga JS | `js/photo.js` | script | - | Cambio de foto de perfil del alumno |
| Include | `modales/editar_alumno.php` | require | - | Modal editar alumno |
| Form | `../crud/update_alumno.php` | POST | (desde modal) | Actualizar datos del alumno |
| Form | `../php/inscripcion_materias.php` | POST | alumno | Ir a inscripción |
| Form | `../xmlhttp/xmlhttp_certificados_regular.php` | POST | idAlumno | Imprimir certificado regular |
| Form | `../xmlhttp/xmlhttp_certificados_analitico.php` | POST | id, carrera | Imprimir certificado analítico |
| Redirect | `buscar_alumno.php` | - | si id vacío | Sin ID de alumno |

**Enlaces desde `js/tables/ficha_legajo.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| Tabulator #tabla_cuatrimestres | `ajax/ficha_legajo.php` | id, control: "t_cuat" | Datos tabla cuatrimestres |
| Tabulator #tabla_acreditacion | `ajax/ficha_legajo.php` | id, control: "t_acre" | Datos tabla acreditación |
| Tabulator #tabulatorFinales | `ajax/ficha_legajo.php` | id, control: "tablaFinales" | Materias para examen final |
| Tabulator #tabuDeleteMat | `ajax/ficha_legajo.php` | id, control: "tablaDelete" | Materias para eliminar |
| cellEdited (cuatrimestres) | `crud/update_cuatrimestre.php` | id, col, value | Guardar edición celda |
| cellEdited (acreditación) | `crud/update_acreditacion.php` | id, col, value | Guardar edición celda |
| cellClick (eliminar) | `crud/eliminar_materia.php` | idcuat, alumno, idmat | Eliminar materia inscripta |

**Enlaces desde `js/pages/ficha_legajo.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| btnDelete | `xmlhttp/xmlhttp_borrar_alumno.php` | POST id | Eliminar alumno |
| showMateria() | Form #enviar submit | carrera | Enviar certificado analítico |

**Enlaces desde `js/photo.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| $.ajax (crop) | `xmlhttp/cambiar_foto_alumno.php` | POST image, id | Subir foto alumno |

---

### 2. `php/buscar_alumno.php`

**Descripción:** Búsqueda de alumnos para acceder a la ficha legajo.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/buscar_alumno.js` | script | Tabla Tabulator de alumnos |
| Form | `ficha_legajo.php` | POST | Ir a ficha (formStudent) |

**Enlaces desde `js/pages/buscar_alumno.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| Tabulator | `ajax/ver_alumnos.php` | - | Listado de alumnos |

---

### 3. `php/ficha_profesor.php`

**Descripción:** Ficha del profesor. Datos personales, materias asignadas, tabla cuatrimestres, **sección para asignar materias** (misma lógica que asignar_profesor_materia pero sin selector de profesor).

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/ficha_profesor.js` | script | Tablas y lógica |
| Carga JS | `js/pages/asignar_profesor_ficha.js` | script | Asignar materias (carrera, año, checks) |
| Carga JS | `js/photo_prof.js` | script | Cambio foto profesor |
| Carga JS | `js/validacionalta.js` | script | Validación formularios |

| Form #enviarAsignar | *(misma página)* | POST sendMateria, sendProfesor | Asignar materias al profesor |

**Enlaces desde `js/pages/ficha_profesor.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| $.ajax (editar datos) | `crud/update_profesor.php` | POST | Actualizar datos profesor |
| Tabulator | `ajax/profile_profesor.php` | - | Datos tabla principal |
| xmlhttp | `ajax/profile_profesor.php` | idmat, control: "alumnoMateria", idProf | Alumnos por materia |
| cellEdited (cuatrimestres) | `crud/update_cuatrimestre.php` | id, col, value | Editar celda cuatrimestre |

**Enlaces desde `js/pages/asignar_profesor_ficha.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp (select carrera) | `xmlhttp/xmlhttp_anio.php` | q | Cargar años |
| xmlhttp (select año) | `xmlhttp/xmlhttp_inscripcion_materia.php` | anio, carrera | Cargar materias |
| Form #enviarAsignar submit | *(misma página)* | sendMateria, sendProfesor | Insertar en aa_profesor_materia |

**Enlaces desde `js/photo_prof.js`:**

| Origen | Destino | Propósito |
|--------|---------|-----------|
| $.ajax | `xmlhttp/cambiar_foto_profesor.php` | Subir foto (ruta: `/etbb/xmlhttp/cambiar_foto_profesor.php` - **hardcodeada**) |

---

### 4. `php/buscar_profesor.php`

**Descripción:** Búsqueda de profesores.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/buscar_profesor.js` | script | Tabla profesores |
| Form | `ficha_profesor.php` | POST | Ir a ficha (formProfesor) |

**Enlaces desde `js/pages/buscar_profesor.js`:**

| Origen | Destino | Propósito |
|--------|---------|-----------|
| Tabulator | `ajax/ver_profesores.php` | Listado profesores |

---

### 5. `php/alta_alumnos.php`

**Descripción:** Alta de nuevo alumno.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/validacionalta.js` | script | Validación |
| Form | `../crud/insert.php` | POST | Insertar alumno |

---

### 6. `php/alta_profesores.php`

**Descripción:** Alta de nuevo profesor.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/tables.js` | script | Tabla Tabulator (si existe) |
| Carga JS | `js/validacionalta.js` | script | Validación |
| Form | `../crud/insert_prof.php` | POST | Insertar profesor |

---

### 7. `php/inscripcion_materias.php`

**Descripción:** Inscripción de alumno a materias. Preinscripciones, validación de correlativas.

| Origen | Destino | Tipo | Parámetros | Propósito |
|--------|---------|------|-------------|-----------|
| Carga JS | `js/pages/inscripcion_materias.js` | script | - | Selectores, tablas, botones |
| Form | `../xmlhttp/xmlhttp_inscribir2.php` | POST | sendFecha, sendCarrera, sendAlumno, sendMateria, sendIdPre, sendCond | Inscribir / validar correlativas |

**Enlaces desde `js/pages/inscripcion_materias.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp (select carrera) | `xmlhttp/xmlhttp_anio.php` | q (id carrera) | Cargar años lectivos |
| xmlhttp (select año) | `xmlhttp/xmlhttp_inscripcion_materia.php` | anio, carrera | Cargar materias |
| xmlhttp (editor observaciones) | `xmlhttp/preinscripcion_observaciones.php` | data, idpre | Guardar observaciones preinscripción |
| Tabulator #tabupre | `ajax/inscripcion_materias.php` | id (alumno) | Listado preinscripciones |

---

### 8. `php/asignar_profesor_materia.php`

**Descripción:** Asignar materias a un profesor.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/asignar_profesor_materia.js` | script | Selectores y tabla |
| Form | *(misma página)* | POST | sendMateria, sendProfesor (inserción directa en PHP) |

**Enlaces desde `js/pages/asignar_profesor_materia.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp (select carrera) | `xmlhttp/xmlhttp_anio.php` | q | Cargar años |
| xmlhttp (select año) | `xmlhttp/xmlhttp_inscripcion_materia.php` | anio, carrera | Cargar materias |

*Nota: El formulario envía a `action=""` (misma página). El PHP procesa con `Input::get('sendMateria')` y `Input::get('sendProfesor')` e inserta en `aa_profesor_materia`.*

---

### 9. `php/preinscripciones.php`

**Descripción:** Ver y gestionar preinscripciones de alumnos.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/preinscripciones.js` | script | Tablas y acciones |
| Form | `ficha_legajo.php` | POST | Ir a ficha alumno (formStudent) |

**Enlaces desde `js/pages/preinscripciones.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| $.ajax | `xmlhttp/preinscripciones.php` | POST | Operaciones varias |
| Tabulator | `ajax/preinscripciones.php` | - | Datos preinscripciones |
| cellClick (validar) | `xmlhttp/preinscripciones.php` | $.ajax | Validar inscripción |

---

### 10. `php/ver_materias_profesor.php`

**Descripción:** Ver materias asignadas por profesor, alumnos por materia.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/ver_materias_profesor.js` | script | Tablas |
| Carga JS | `js/moment.js` | script | Formato fechas |

**Enlaces desde `js/pages/ver_materias_profesor.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| Tabulator | `ajax/ver_materias_profesor.php` | - | Materias del profesor |
| xmlhttp | `xmlhttp/buscar_alumno_materia.php` | id (materia) | Alumnos inscriptos en materia |

---

### 11. `php/ver_materias.php`

**Descripción:** Ver y ordenar materias por carrera y año.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/ver_materias.js` | script | Selectores y tabla |
| Form | `../ajax/orden_materias.php` | POST | Guardar orden materias |

**Enlaces desde `js/pages/ver_materias.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_anio.php` | q | Años por carrera |
| xmlhttp | `xmlhttp/xmlhttp_inscripcion_materia.php` | anio, carrera | Materias |
| $.ajax | `ajax/orden_materias.php` | - | Actualizar orden |

---

### 12. `php/materias.php`

**Descripción:** Gestión de materias (CRUD, condiciones).

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/materias.js` | script | Tablas y editores |

**Enlaces desde `js/pages/materias.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_anio.php` | q | Años |
| xmlhttp | `xmlhttp/xmlhttp_tabla_materias.php` | c (carrera), a (año) | Tabla materias |
| xmlhttp | `xmlhttp/xmlhttp_condiciones_materias.php` | cond, data | Condiciones de materias |

---

### 13. `php/editar_materias.php`

**Descripción:** Editar materias existentes.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/editar_materias.js` | script | Tablas y editores |

**Enlaces desde `js/pages/editar_materias.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_anio.php` | q | Años |
| xmlhttp | `xmlhttp/editar_materia.php` | data, id | Guardar edición materia |
| Tabulator | `ajax/editar_materias.php` | - | Datos materias |
| cellClick (borrar) | `xmlhttp/borrar_materia.php` | rowid | Eliminar materia |
| xmlhttp | `xmlhttp/guardar_nueva_materia.php` | car, anio, name | Crear nueva materia |

---

### 14. `php/correlativas.php`

**Descripción:** Ver y gestionar correlativas entre materias.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/correlativas.js` | script | Tablas |
| Form | `../xmlhttp/xmlhttp_correlativas.php` | POST | Guardar correlativas |

**Enlaces desde `js/pages/correlativas.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_anio.php` | q | Años |
| xmlhttp | `xmlhttp/xmlhttp_inscripcion_materia.php` | anio, carrera | Materias |
| Tabulator | `ajax/correlativas.php` | - | Datos correlativas |
| cellClick (eliminar) | `crud/eliminar_correlativa.php` | id | Eliminar correlativa |

---

### 15. `php/condiciones_notas.php`

**Descripción:** Establecer condiciones y notas de aprobación.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/condiciones_notas.js` | script | Tablas |

**Enlaces desde `js/pages/condiciones_notas.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_condiciones_notas.php` | data, id | Guardar condición/nota |
| Tabulator | `ajax/condiciones_notas.php` | - | Datos condiciones |

---

### 16. `php/certificados_analitico.php`

**Descripción:** Generar certificados analíticos por alumno y carrera.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/certificados_analitico.js` | script | Tablas y selectores |
| Form | `../xmlhttp/xmlhttp_certificados_analitico.php` | POST | Generar certificado |

**Enlaces desde `js/pages/certificados_analitico.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| Tabulator | `ajax/alumnos_finales_aprobados.php` | - | Alumnos con finales aprobados |
| xmlhttp | `xmlhttp/analitico_carreras.php` | id (alumno) | Carreras del alumno |

---

### 17. `php/listado_asistencia.php`

**Descripción:** Listado de asistencias por materia.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/listado_asistencia.js` | script | Selectores |
| Form | `../xmlhttp/listado_asistencia.php` | POST | Generar listado (hidden) |

**Enlaces desde `js/pages/listado_asistencia.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_anio.php` | q | Años |
| xmlhttp | `xmlhttp/xmlhttp_materias.php` | anio, carrera | Materias |

---

### 18. `php/listado_cuatrimestre.php`

**Descripción:** Listado por cuatrimestre.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/listado_cuatrimestre.js` | script | Selectores |
| Form | `../xmlhttp/listado_cuatrimestre.php` | POST | Generar listado (hidden) |

**Enlaces desde `js/pages/listado_cuatrimestre.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| xmlhttp | `xmlhttp/xmlhttp_anio.php` | q | Años |
| xmlhttp | `xmlhttp/xmlhttp_materias.php` | anio, carrera | Materias |

---

### 19. `php/usuarios.php`

**Descripción:** Gestión de usuarios del sistema.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/usuarios.js` | script | Tablas |
| Form | `../ajax/users.php` | POST | (sendDni) |

**Enlaces desde `js/pages/usuarios.js`:**

| Origen | Destino | Propósito |
|--------|---------|-----------|
| Tabulator | `ajax/usuarios.php` | Listado usuarios |
| $.ajax | `ajax/users.php` | Operaciones sobre usuarios |

---

### 20. `php/datos_extras.php`

**Descripción:** Campos extras de alumnos.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/datosextras.js` | script | Tablas |
| Form | `../crud/add_extras.php` | POST | Agregar/editar extras |

**Enlaces desde `js/pages/datosextras.js`:**

| Origen | Destino | Propósito |
|--------|---------|-----------|
| Tabulator | `ajax/datosextras.php` | Datos campos extras |

---

### 21. `php/EDI.php`

**Descripción:** Datos EDI (Estadística de la Diversidad e Inclusión u otro).

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/edi.js` | script | Tablas |

**Enlaces desde `js/pages/edi.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| Tabulator | `ajax/edi.php` | - | Datos EDI |
| xmlhttp | `xmlhttp/cambiar_EDI.php` | data, id | Actualizar EDI |

---

### 22. `php/publicar.php`

**Descripción:** Publicar artículos (Summernote).

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Form | `../xmlhttp/xmlhttp_subir_articulo.php` | POST | Subir artículo |

---

### 23. `php/inicio.php`

**Descripción:** Página de inicio con accesos directos y tabla de artículos.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/moment.js` | script | Formato fechas |
| (Comentado) | `js/pages/inicio.js` | script | - |

*Nota: `inicio.js` está comentado en inicio.php. Si se activa:*

**Enlaces desde `js/pages/inicio.js`:**

| Origen | Destino | Parámetros | Propósito |
|--------|---------|------------|-----------|
| Tabulator | `ajax/articulos.php` | - | Listado artículos |
| cellClick (eliminar) | `xmlhttp/eliminar_articulo.php` | id | Eliminar artículo |
| rowDblClick | `ver_articulo.php` | id | Ver artículo (ruta relativa desde php/) |

---

### 24. `php/estadisticas.php`

**Descripción:** Estadísticas del establecimiento.

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/pages/estadisticas.js` | script | Tablas con datos embebidos (json_sexo, json_materias, etc.) |

*Las tablas usan datos pasados desde PHP (no ajaxURL).*

---

### 25. `php/alumno_extras.php`

**Descripción:** Extras de alumno (formulario generado dinámicamente).

| Origen | Destino | Propósito |
|--------|---------|-----------|
| Form | `../crud/add_extras.php` | POST | Agregar extras |

---

### 26. `php/crear_usuario.php`

*Sin enlaces JS documentados en el mapeo.*

---

### 27. `php/geodata.php`

**Descripción:** Datos geográficos (ciudades).

| Origen | Destino | Tipo | Propósito |
|--------|---------|------|-----------|
| Carga JS | `js/cities/all.js` | script | (externo/legacy) |
| Carga JS | `js/cities/shCore.js` | script | - |
| Carga JS | `js/cities/geodata-jsr-class.js` | script | - |

---

### 28. `php/ver_articulo.php`

**Descripción:** Ver artículo (posible carga vía AJAX desde inicio.js o enlace directo).

---

## Resumen de endpoints

### Ajax (`ajax/`)

| Archivo | Llamado desde | Parámetros clave | Devuelve |
|---------|---------------|------------------|----------|
| `ficha_legajo.php` | js/tables/ficha_legajo.js | id, control (t_cuat, t_acre, tablaFinales, tablaDelete) | JSON |
| `ver_alumnos.php` | js/pages/buscar_alumno.js | - | JSON |
| `ver_profesores.php` | js/pages/buscar_profesor.js | - | JSON |
| `profile_profesor.php` | js/pages/ficha_profesor.js | idmat, control, idProf | JSON / HTML |
| `inscripcion_materias.php` | js/pages/inscripcion_materias.js | id (alumno) | JSON preinscripciones |
| `preinscripciones.php` | js/pages/preinscripciones.js | - | JSON |
| `ver_materias_profesor.php` | js/pages/ver_materias_profesor.js | - | JSON |
| `orden_materias.php` | js/pages/ver_materias.js, form | - | - |
| `editar_materias.php` | js/pages/editar_materias.js | - | JSON |
| `correlativas.php` | js/pages/correlativas.js | - | JSON |
| `condiciones_notas.php` | js/pages/condiciones_notas.js | - | JSON |
| `datosextras.php` | js/pages/datosextras.js | - | JSON |
| `edi.php` | js/pages/edi.js | - | JSON |
| `articulos.php` | js/pages/inicio.js | - | JSON |
| `alumnos_finales_aprobados.php` | js/pages/certificados_analitico.js | - | JSON |
| `users.php` | js/pages/usuarios.js, form | - | - |
| `usuarios.php` | js/pages/usuarios.js | - | JSON |

### XMLHTTP (`xmlhttp/`)

| Archivo | Llamado desde | Parámetros | Propósito |
|---------|---------------|------------|-----------|
| `xmlhttp_anio.php` | Varios (asignar_profesor, inscripcion, ver_materias, materias, editar_materias, correlativas, listados) | q (id carrera) | Años lectivos (HTML con tag &lt;aca&gt;) |
| `xmlhttp_inscripcion_materia.php` | asignar_profesor, inscripcion, ver_materias, correlativas | anio, carrera | Materias (HTML con tag &lt;aca&gt;) |
| `xmlhttp_certificados_regular.php` | form ficha_legajo | idAlumno | Certificado regular (PDF/imprimir) |
| `xmlhttp_certificados_analitico.php` | form ficha_legajo, form certificados_analitico | id, carrera | Certificado analítico |
| `xmlhttp_borrar_alumno.php` | js/pages/ficha_legajo.js | POST id | Eliminar alumno |
| `cambiar_foto_alumno.php` | js/photo.js | POST image, id | Subir foto alumno |
| `cambiar_foto_profesor.php` | js/photo_prof.js | POST image, id | Subir foto profesor |
| `preinscripcion_observaciones.php` | js/pages/inscripcion_materias.js | data, idpre | Guardar observaciones |
| `preinscripciones.php` | js/pages/preinscripciones.js | POST | Validar/actualizar preinscripciones |
| `xmlhttp_inscribir2.php` | form inscripcion_materias | sendFecha, sendCarrera, sendAlumno, sendMateria, sendIdPre, sendCond | Inscribir (con correlativas) |
| `buscar_alumno_materia.php` | js/pages/ver_materias_profesor.js | id (materia) | Alumnos en materia |
| `xmlhttp_tabla_materias.php` | js/pages/materias.js | c, a | Tabla materias |
| `xmlhttp_condiciones_materias.php` | js/pages/materias.js | cond, data | Condiciones materias |
| `xmlhttp_condiciones_notas.php` | js/pages/condiciones_notas.js | data, id | Guardar condición/nota |
| `editar_materia.php` | js/pages/editar_materias.js | data, id | Editar materia |
| `borrar_materia.php` | js/pages/editar_materias.js | rowid | Borrar materia |
| `guardar_nueva_materia.php` | js/pages/editar_materias.js | car, anio, name | Nueva materia |
| `eliminar_articulo.php` | js/pages/inicio.js | id | Eliminar artículo |
| `analitico_carreras.php` | js/pages/certificados_analitico.js | id (alumno) | Carreras alumno |
| `xmlhttp_correlativas.php` | form correlativas | POST | Guardar correlativas |
| `listado_asistencia.php` | form listado_asistencia | POST | Generar listado |
| `listado_cuatrimestre.php` | form listado_cuatrimestre | POST | Generar listado |
| `xmlhttp_subir_articulo.php` | form publicar | POST | Subir artículo |
| `cambiar_EDI.php` | js/pages/edi.js | data, id | Actualizar EDI |

### CRUD (`crud/`)

| Archivo | Llamado desde | Parámetros | Propósito |
|---------|---------------|-------------|-----------|
| `update_alumno.php` | modales/editar_alumno (form) | POST | Actualizar alumno |
| `update_cuatrimestre.php` | js/tables/ficha_legajo.js, js/pages/ficha_profesor.js | id, col, value | Actualizar celda cuatrimestre |
| `update_acreditacion.php` | js/tables/ficha_legajo.js | id, col, value | Actualizar celda acreditación |
| `update_equivalencias.php` | js/tables/ficha_legajo.js (comentado) | id, col, value | Actualizar equivalencias |
| `update_profesor.php` | js/pages/ficha_profesor.js | POST | Actualizar profesor |
| `eliminar_materia.php` | js/tables/ficha_legajo.js | idcuat, alumno, idmat | Eliminar materia inscripta |
| `eliminar_correlativa.php` | js/pages/correlativas.js | id | Eliminar correlativa |
| `insert.php` | form alta_alumnos | POST | Insertar alumno |
| `insert_prof.php` | form alta_profesores | POST | Insertar profesor |
| `add_extras.php` | forms alumno_extras, datos_extras | POST | Agregar/editar extras |
| `inscripcion_materias.php` | xmlhttp_inscribir.php, xmlhttp_prueba.php | fecha, alumno, materia, carrera | Inscripción directa (legacy) |
| `preinscripcion_materia.php` | profile/xmlhttp_preinscripcion.php | fecha, alumno, materia, carrera | Preinscripción desde perfil |

---

## Advertencias y puntos críticos

### 1. Rutas relativas vs `$us_url_root`

- **`../ajax/`**, **`../crud/`**, **`../xmlhttp/`**: usadas cuando la página está en `php/`. Funcionan siempre que la URL base sea `.../etbb/php/`.
- **`<?=$us_url_root?>js/...`**: depende de la configuración de UserSpice. Si `$us_url_root` es `/etbb/`, la ruta queda `/etbb/js/...`. Si es `/`, podría fallar si el proyecto está en un subdirectorio.

### 2. Ruta hardcodeada en `photo_prof.js`

```javascript
var basePath = window.location.origin + "/etbb/xmlhttp/cambiar_foto_profesor.php";
```

**Riesgo:** Si el proyecto se mueve a otro directorio (ej. `/escuela/`), esta ruta falla. Debería construirse de forma dinámica o pasarse desde PHP.

### 3. Parámetro `control` en `ajax/ficha_legajo.php`

| control | Consulta / Datos |
|---------|------------------|
| `t_cuat` | Tabla cuatrimestres |
| `t_acre` | Tabla acreditación |
| `t_equi` | Tabla equivalencias (comentada en JS) |
| `tablaFinales` | Materias para examen final |
| `tablaDelete` | Materias para eliminar |

**Cualquier cambio** en el nombre de `control` en el JS debe reflejarse en el PHP y viceversa.

### 4. Formato de respuesta XMLHTTP con tag `<aca>`

Varios endpoints (`xmlhttp_anio.php`, `xmlhttp_inscripcion_materia.php`, etc.) devuelven HTML con un tag `<aca>`. El JavaScript hace:

```javascript
var substr = sample.substring(sample.indexOf('<aca>'));
document.getElementById("llenarAnios").innerHTML = substr;
```

El contenido útil debe estar **después** de `<aca>`. No eliminar este patrón sin actualizar el JS.

### 5. Endpoints compartidos

- **`crud/update_cuatrimestre.php`**: usado por `ficha_legajo.js` y `ficha_profesor.js`.
- **`xmlhttp/xmlhttp_anio.php`**: usado por 7+ páginas.
- **`xmlhttp/xmlhttp_inscripcion_materia.php`**: usado por 5+ páginas.

Cualquier modificación en estos archivos puede afectar varias funcionalidades.

### 6. Tabla equivalencias

La tabla de equivalencias en `ficha_legajo.js` está **comentada**. El endpoint `ajax/ficha_legajo.php` con `control: 't_equi'` y `crud/update_equivalencias.php` existen pero no se usan actualmente.

---

## Cómo usar este documento al modificar

1. **Antes de cambiar un archivo:** Buscar su nombre en este documento y revisar la columna "Llamado desde" / "Destino".
2. **Al cambiar un endpoint:** Revisar todas las filas donde aparece y actualizar los archivos que lo invocan.
3. **Al cambiar un nombre de control/parámetro:** Actualizar tanto el emisor (JS) como el receptor (PHP).
4. **Al añadir funcionalidad:** Documentar aquí el nuevo enlace para mantener el mapa actualizado.

---

*Documento generado para el proyecto ETBB (Escuela de Teatro).*
