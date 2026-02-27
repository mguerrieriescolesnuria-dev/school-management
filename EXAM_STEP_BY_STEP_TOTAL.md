# Examen Oral - Paso a Paso Total (Guion Ejecutable)

## 0) Preparacion previa (2 minutos antes de entrar)
1. Abre terminal en la raiz del proyecto `school-management`.
2. Ejecuta:
```bash
vendor/bin/phpunit --testdox
```
3. Si sale `OK (...)`, ya tienes prueba de que todo funciona.

Frase corta inicial:
"Tengo los tests pasando y te enseño ahora arquitectura, codigo y pruebas por capas."

## 1) Inicio oral (30 segundos)
Texto literal:
"Hola Toni, este es mi proyecto School Management.  
Lo he implementado con OOP + DDD separando dominio, aplicacion y presentacion.  
Te lo enseño en este orden: entrada HTTP, frontend, dominio, casos de uso y tests."

## 2) Enseñar entrada de la aplicacion (index.php) - 1 minuto
Archivo a abrir:
- `index.php`

Que señalar en pantalla:
1. `session_start()`
2. Lectura de `REQUEST_URI` y `REQUEST_METHOD`
3. Bloque `POST` para `/student`, `/teacher`, `/course`
4. Bloque `POST` para `/subject`
5. Mapa de rutas `GET`
6. `404` cuando no existe ruta

Texto literal:
"Este archivo es mi Front Controller: todas las peticiones pasan por aqui.  
Separo GET para pantallas y POST para acciones de alta.  
Despues de cada POST hago redirect para evitar reenvio de formulario al refrescar.  
Si la ruta no existe, devuelvo 404."

Detalle tecnico de `index.php` (que hace cada bloque):
1. `require __DIR__ . '/vendor/autoload.php'`
   - Carga el autoload de Composer para poder usar clases `App\...`.
2. `session_start()`
   - Inicia sesion para guardar datos temporales del frontend.
3. `$path` y `$method`
   - Lee ruta y metodo HTTP actual de la peticion.
4. Bloque `if ($method === 'POST')`
   - Ejecuta acciones de alta (`addStudent`, `addTeacher`, `addCourse`, `addSubject`).
   - Luego redirige con `header('Location: ...')` para evitar doble envio.
5. Array `$routes`
   - Mapea ruta (`/student`) a metodo del controller (`student`).
6. Validacion `404`
   - Si la ruta no existe en `$routes`, corta con `http_response_code(404)`.
7. Llamada dinamica final
   - `echo $controller->{$action}();` ejecuta la pantalla correspondiente.

## 3) Enseñar frontend y navegacion (HomeController) - 2 minutos
Archivo a abrir:
- `src/Presentation/Controller/HomeController.php`

Que señalar:
1. Metodos `home`, `student`, `teacher`, `department`, `course`
2. Metodo `subject`
3. Metodos `addStudent`, `addTeacher`, `addCourse`, `addSubject`
4. `render()` y `buildList()`
5. `flash()` con query param `ok`

Texto literal:
"Aqui tengo el frontend basico funcional.  
Cada metodo devuelve una pantalla: Home, Student, Teacher, Department y Course.  
Las altas se guardan en sesion porque para esta demo no conecto esta UI a DB real.  
Valido datos basicos, pinto mensajes de exito y escapo salida con `htmlspecialchars` para seguridad."

Detalle tecnico real de `HomeController`:
1. `home(): string`
   - Cuenta registros en sesion (`students`, `teachers`, `courses`, `subjects`).
   - Construye HTML de dashboard con contadores y accesos rapidos.
   - Devuelve la pagina completa usando `render('Home', $content)`.
2. `student(): string`
   - Lee alumnos de sesion.
   - Genera lista con `buildList(...)`.
   - Si viene `?ok=student`, muestra mensaje con `flash(...)`.
   - Devuelve pantalla Student con formulario POST `/student`.
3. `teacher(): string`
   - Igual estructura que `student()`, pero para profesores y POST `/teacher`.
4. `department(): string`
   - Pantalla estatica de ejemplo (sin persistencia).
5. `course(): string`
   - Lee cursos de sesion.
   - Renderiza formulario con `name` y `capacity`.
    - Muestra confirmacion con `flash('course', ...)`.
6. `subject(): string`
   - Lee asignaturas de sesion.
   - Renderiza formulario de alta de asignatura (`POST /subject`).
   - Muestra listado + confirmacion flash.
7. `notFound(string $path): string`
   - Escapa ruta solicitada y devuelve HTML de 404.
8. `addStudent(array $data): void`
   - Limpia el nombre (`trim`), valida que no este vacio y lo guarda en `$_SESSION['students']`.
9. `addTeacher(array $data): void`
   - Mismo flujo que `addStudent`, guardando en `$_SESSION['teachers']`.
10. `addCourse(array $data): void`
   - Valida nombre y capacidad (`capacity >= 1`).
   - Delega en `CreateCourseHandler`.
   - Guarda texto del curso en `$_SESSION['courses']`.
11. `addSubject(array $data): void`
    - Valida nombre no vacio.
    - Delega en `CreateSubjectHandler`.
    - Guarda nombre en sesion para listado visual.
12. `render(string $title, string $content): string`
    - Monta layout HTML completo con CSS y menu.
    - Escapa el titulo para evitar inyeccion.
13. `buildList(array $items, string $emptyText): string`
    - Si no hay items: devuelve texto vacio.
    - Si hay items: genera `<ol>` escapando cada valor.
14. `flash(string $key, string $message): string`
    - Lee query param `ok`.
    - Si coincide con la clave, devuelve mensaje de exito; si no, cadena vacia.

## 4) Enseñar dominio (reglas de negocio) - 3 minutos
Archivos a abrir en orden:
1. `src/Domain/Course/Course.php`
2. `src/Domain/Enrollment/Enrollment.php`
3. `src/Domain/Teacher/Teacher.php`
4. `src/Domain/Book/Book.php`

Texto literal para `Course.php`:
"Esta es una regla clave: `capacity` es el maximo total de alumnos del curso.  
`enrolled` es el numero actual.  
`hasAvailableSeats()` verifica si hay plazas, y `enroll()` lanza excepcion si el curso esta lleno."

Detalle de metodos en `Course.php`:
1. `__construct(CourseId $id, string $name, int $capacity)`
   - Valida invariantes: nombre no vacio y capacidad mayor que cero.
2. `hasAvailableSeats(): bool`
   - Retorna `true` si `enrolled < capacity`.
3. `enroll(): void`
   - Si no hay plazas lanza `DomainException`.
   - Si hay plazas, incrementa `enrolled`.

Texto literal para `Enrollment.php`:
"La matricula se crea con `Enrollment::enroll(...)`.  
Este factory aplica la regla delegando en `Course->enroll()`, asi la validacion de capacidad vive en dominio."

Detalle de metodos en `Enrollment.php`:
1. `enroll(Student $student, Course $course): self`
   - Metodo factory estatico.
   - Primero llama a `course->enroll()` (valida capacidad).
   - Luego crea entidad `Enrollment` con fecha actual.
2. `studentId()`, `courseId()`, `enrolledAt()`
   - Devuelven datos de la matricula para consultas y tests.

Texto literal para `Teacher.php`:
"Teacher tiene relacion con User y Subject.  
`assignSubject()` aplica la asignacion y `hasSubject()` permite consultarlo facilmente."

Detalle de metodos en `Teacher.php`:
1. `assignSubject(Subject $subject): void`
   - Actualiza la asignatura asignada al profesor.
2. `hasSubject(): bool`
   - Retorna si tiene asignatura (`subject !== null`).

Texto literal para `Book.php`:
"En Book tengo otra regla de dominio: no se puede prestar un libro no disponible."

Detalle de metodos en `Book.php`:
1. `borrow(): void`
   - Si `available` es `false`, lanza `DomainException`.
   - Si esta disponible, lo marca como no disponible.
2. `return(): void`
   - Marca libro como disponible.
3. `isAvailable(): bool`
   - Devuelve estado actual de disponibilidad.

## 5) Enseñar capa de aplicacion (casos de uso) - 3 minutos
Archivos a abrir en orden:
1. `src/Application/AssignStudentCourse/AssignStudentCourseCommand.php`
2. `src/Application/AssignStudentCourse/AssignStudentCourseHandler.php`
3. `src/Application/AssignTeacherSubject/AssignTeacherSubjectHandler.php`
4. `src/Application/BorrowBook/BorrowBookHandler.php`
5. `src/Application/CreateSubject/CreateSubjectHandler.php`

Texto literal para Commands:
"Los Command son DTOs inmutables: solo transportan datos de entrada del caso de uso."

Detalle de Commands:
1. No tienen logica.
2. Solo contienen propiedades `readonly`.
3. Representan el input del caso de uso de forma explicita.

Texto literal para `AssignStudentCourseHandler.php`:
"Este caso de uso busca o crea User, Student y Course.  
Despues matricula con `Enrollment::enroll`, añade matricula al estudiante y persiste repositorios.  
La regla de curso lleno no esta aqui hardcodeada, esta en dominio."

Detalle paso a paso de `handle(...)`:
1. Busca `User` por ID; si no existe, lo crea y guarda.
2. Busca `Student`; si no existe, lo crea con ese `User`.
3. Busca `Course`; si no existe, lo crea con nombre y capacidad.
4. Llama a `Enrollment::enroll(student, course)`.
5. Añade matricula al estudiante con `addEnrollment(...)`.
6. Persiste `Enrollment`, `Student` y `Course`.

Texto literal para `AssignTeacherSubjectHandler.php`:
"Flujo similar: buscar/crear User, Teacher y Subject; luego asignar subject al teacher y guardar."

Detalle paso a paso de `handle(...)`:
1. Busca/crea `User`.
2. Busca/crea `Teacher`.
3. Busca/crea `Subject`.
4. Aplica regla `teacher->assignSubject(subject)`.
5. Guarda `Teacher`.

Texto literal para `BorrowBookHandler.php`:
"Valido que existan libro y usuario, aplico prestamo y persisto Loan, Book y User."

Detalle paso a paso de `BorrowBookHandler::handle(...)`:
1. Busca libro; si no existe, error.
2. Busca usuario; si no existe, error.
3. Presta libro (`book->borrow()`).
4. Crea entidad `Loan`.
5. Asocia loan al usuario.
6. Guarda loan, libro y usuario.

Texto literal para `CreateSubjectHandler.php`:
"Este caso de uso crea una asignatura valida cuando no existe.  
Asi cubro de forma explicita el requisito de CreateSubject."

Detalle paso a paso de `CreateSubjectHandler::handle(...)`:
1. Construye `SubjectId` con el ID de entrada.
2. Busca si la asignatura ya existe.
3. Si existe, no duplica y finaliza.
4. Si no existe, crea `Subject` y persiste con repositorio.

## 6) Enseñar configuracion de tests - 1 minuto
Archivo a abrir:
- `phpunit.xml`

Texto literal:
"Aqui separo suites por capas: `domain`, `application` e `integration`.  
Esto me permite ejecutar todo o solo una capa segun lo que quiera demostrar."

## 7) Ejecutar tests en directo - 2 minutos
Comandos recomendados:
1. Todos con salida legible:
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
5. Solo casos Create*:
```bash
vendor/bin/phpunit --filter Create --testdox
```

Texto literal:
"Tengo pruebas por capas: dominio para reglas puras, aplicacion para handlers con mocks, e integracion para flujo de controller.  
La salida ya esta en español para que se entienda rapido."
"Actualmente la suite completa esta en verde con 33 tests y 69 assertions."

## 8) Si te pide explicar un test concreto
Archivo recomendado:
- `tests/Application/AssignStudentCourseTest.php`

Texto literal:
"Este test sigue Arrange, Act, Assert.  
Arrange: preparo entidades y mocks.  
Act: ejecuto `handler->handle(command)`.  
Assert: verifico cambios esperados y excepciones cuando corresponde."

Como leer el test en voz alta sin bloquearte:
1. "Primero preparo escenario y mocks (Arrange)."
2. "Despues ejecuto el caso de uso (Act)."
3. "Finalmente valido resultados o excepcion esperada (Assert)."
4. "Si uso `expects($this->once())`, estoy verificando que el repositorio se llama exactamente una vez."

Comando:
```bash
vendor/bin/phpunit tests/Application/AssignStudentCourseTest.php --testdox
```

## 9) Cierre (30 segundos)
Texto literal:
"Con este enfoque cumplo los casos principales del proyecto y la parte fuerte de evaluacion: tests.  
El frontend es basico pero funcional para demostrar rutas y flujo.  
Como mejora futura, conectaria esta UI a persistencia real con Doctrine."

## 10) Preguntas trampa y respuesta corta
1. "Que es `capacity`?"
   - "El maximo total de alumnos admitidos en un curso."
2. "Donde estan las reglas?"
   - "En `src/Domain`."
3. "Para que sirven los handlers?"
   - "Para orquestar casos de uso en `src/Application`."
4. "Por que tantos tests?"
   - "Porque cada capa valida algo distinto: regla, orquestacion y flujo."
