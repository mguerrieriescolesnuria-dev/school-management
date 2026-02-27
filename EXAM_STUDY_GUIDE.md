# School Management - Guia Final de Exposicion (15 minutos)

## 1) Que he construido
Proyecto web de gestion escolar con OOP + DDD, separando:
1. `Domain`: reglas de negocio y entidades.
2. `Application`: casos de uso (handlers + commands).
3. `Presentation`: frontend y routing HTTP basico.

Casos de uso trabajados:
1. `CreateStudent`
2. `CreateCourse`
3. `CreateSubject`
4. `CreateTeacher`
5. `EnrollStudent`
6. `AssignTeacherToSubject`

## 2) Estructura real del proyecto
1. Entrada HTTP: `index.php`
2. Frontend/Controller: `src/Presentation/Controller/HomeController.php`
3. Dominio: `src/Domain/*`
4. Aplicacion: `src/Application/*`
5. Tests: `tests/Domain`, `tests/Application`, `tests/Integration`

## 3) Frontend actual (basico pero funcional)
Rutas GET:
1. `/` Home con contadores y accesos
2. `/student` alta/listado de alumnos
3. `/teacher` alta/listado de profesores
4. `/department` vista estatica
5. `/course` alta/listado de cursos

Rutas POST:
1. `/student`
2. `/teacher`
3. `/course`

Puntos tecnicos que puedo defender:
1. Uso `$_SESSION` como persistencia temporal para demo.
2. Patron `POST -> redirect -> GET` para evitar reenvios.
3. Sanitizado de salida con `htmlspecialchars`.
4. `index.php` actua como Front Controller.

## 4) Regla clave: capacidad del curso
`capacity` es el maximo total de alumnos admitidos en el curso.
1. Se define al crear el curso.
2. Cada matricula incrementa `enrolled`.
3. Si `enrolled == capacity`, el curso esta lleno.
4. Matricular uno mas lanza excepcion de dominio.

## 5) Estado de tests (cumplimiento)
Actualmente el proyecto cubre:
1. Tests de dominio: `tests/Domain`
2. Tests de aplicacion/casos de uso: `tests/Application`
3. Tests de integracion: `tests/Integration/HomeControllerFlowTest.php`

Resultado actual esperado al ejecutar todo:
`OK (28 tests, 56 assertions)`

## 6) Comandos que usare en el examen (VS Code terminal)
1. Todos los tests con salida legible:
```bash
vendor/bin/phpunit --testdox
```

2. Solo dominio:
```bash
vendor/bin/phpunit --testsuite=domain --testdox
```

3. Solo aplicacion:
```bash
vendor/bin/phpunit --testsuite=application --testdox
```

4. Solo integracion:
```bash
vendor/bin/phpunit --testsuite=integration --testdox
```

5. Un archivo concreto:
```bash
vendor/bin/phpunit tests/Application/AssignTeacherSubjectTest.php --testdox
```

6. Un metodo concreto:
```bash
vendor/bin/phpunit tests/Application/AssignTeacherSubjectTest.php --filter test_teacher_can_be_assigned_to_subject --testdox
```

## 7) Guion literal para empezar (texto para decir)
Hola Toni, este es mi proyecto School Management.
Lo he planteado con DDD por capas para separar bien reglas de negocio, casos de uso y presentacion.
Primero te enseño la entrada HTTP en `index.php`, luego el frontend en `HomeController`, despues un caso de uso de aplicacion y finalmente la parte de tests con PHPUnit.

## 8) Guion paso a paso (15 minutos)
1. Min 0-2: Introduccion
   - Objetivo: gestion escolar.
   - Enfoque: OOP + DDD.
   - Prioridad del proyecto: tests.
   - Que digo literalmente:
     - "El objetivo del proyecto es gestionar una escuela con una estructura limpia."
     - "He aplicado OOP + DDD para separar responsabilidades y poder testear mejor."
     - "La prioridad de esta entrega son los tests, por eso he cubierto dominio, aplicacion e integracion."

2. Min 2-4: Routing y frontend
   - Abrir `index.php`.
   - Explicar Front Controller y rutas GET/POST.
   - Abrir `src/Presentation/Controller/HomeController.php`.
   - Mostrar formularios, listados, contadores y flash.
   - Que digo literalmente:
     - "Aqui en `index.php` uso Front Controller: todas las peticiones entran por este archivo."
     - "Separo rutas GET para pantallas y POST para altas."
     - "Despues de cada POST hago redirect para evitar reenvio de formularios."
     - "En `HomeController` renderizo las pantallas y guardo datos de demo en sesion."
     - "El frontend es basico pero funcional: navegar, crear y listar datos."

3. Min 4-7: Dominio
   - Abrir `src/Domain/Course/Course.php`.
   - Explicar la regla de `capacity`.
   - Abrir `src/Domain/Teacher/Teacher.php`.
   - Explicar entidad y asignacion de asignatura.
   - Que digo literalmente:
     - "En dominio estan las reglas reales del negocio."
     - "Por ejemplo, `capacity` en Course es el maximo de alumnos."
     - "Cada matricula aumenta inscritos, y si se supera capacidad se lanza excepcion."
     - "En `Teacher` represento al profesor y su relacion con User y Subject."
     - "Con `assignSubject` asigno asignatura y con `hasSubject` consulto estado."

4. Min 7-10: Aplicacion (casos de uso)
   - Abrir `src/Application/AssignTeacherSubject/AssignTeacherSubjectHandler.php`.
   - Explicar flujo: buscar/crear user, teacher y subject, asignar, guardar.
   - Abrir `src/Application/BorrowBook/BorrowBookHandler.php`.
   - Explicar validaciones y persistencia.
   - Que digo literalmente:
     - "La capa Application orquesta el caso de uso, no define reglas profundas."
     - "En este handler busco o creo las entidades necesarias y luego aplico la accion."
     - "Por ejemplo, en `AssignTeacherSubject` busco/creo user, teacher y subject, asigno y persisto."
     - "En `BorrowBook` valido que existan libro y usuario, aplico la regla de prestamo y guardo cambios."
     - "Los commands son DTOs inmutables con los datos de entrada."

5. Min 10-13: Tests
   - Ejecutar `vendor/bin/phpunit --testdox`.
   - Enseñar que salen en español.
   - Explicar diferencia:
     - Domain: reglas puras.
     - Application: handlers con mocks.
     - Integration: flujo real del controller.
   - Que digo literalmente:
     - "Ahora ejecuto tests con salida legible y en español."
     - "Domain valida reglas de negocio puras."
     - "Application valida la orquestacion de los handlers con mocks de repositorio."
     - "Integration valida un flujo combinado del controller con sesion y render."
     - "El resultado actual es OK, con todos los tests pasando."

6. Min 13-15: Cierre
   - Confirmar que el proyecto cumple los casos importantes (5 y 6) y testing por capas.
   - Comentar limite actual: frontend con `$_SESSION`.
   - Mejoras futuras: persistencia real con Doctrine para la UI.
   - Que digo literalmente:
     - "Con esto cumplo los casos clave, especialmente matriculacion y asignacion profesor-asignatura."
     - "Tambien cumplo testing por capas: dominio, aplicacion e integracion."
     - "Como limite actual, el frontend usa sesion para demo."
     - "Como mejora futura, conectaria esta UI a persistencia real con Doctrine."

## 9) Preguntas que te puede hacer Toni (con respuesta corta)
1. Por que DDD?
Respuesta: para aislar reglas de negocio y hacer el codigo mas mantenible y testeable.

2. Donde esta la logica importante?
Respuesta: en `src/Domain`, por ejemplo capacidad del curso y restricciones de matricula.

3. Para que sirven los handlers?
Respuesta: orquestan casos de uso en `src/Application`, coordinando repositorios y entidades.

4. Que valor tiene el frontend?
Respuesta: demuestra funcionamiento y navegacion, pero el foco evaluable principal son los tests.

5. Que tipo de tests tienes?
Respuesta: dominio, aplicacion e integracion, ejecutables con PHPUnit.

## 10) Checklist rapido antes del examen
1. Ejecutar:
```bash
vendor/bin/phpunit --testdox
```
2. Abrir en navegador:
```bash
php -S localhost:8000
```
3. Ensayar el guion de los 15 minutos siguiendo el punto 8.
