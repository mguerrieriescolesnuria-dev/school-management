# Examen rapido (si el profe va a lo simple)

## 1) Respuesta directa a tu duda
Si, ahora mismo el frontend **si tiene un formulario especifico** para matricular `Student -> Course`.

Lo que tienes:
1. Caso de uso implementado en Application: `AssignStudentCourseHandler`.
2. Test de aplicacion que lo demuestra: `tests/Application/AssignStudentCourseTest.php`.
3. Pantalla web para matricular: `GET /enroll` y `POST /enroll`.
4. Regla de dominio de capacidad en `Course` + `Enrollment`.

## 2) Flujo exacto si te pide solo 4 archivos + tests + web

### Archivo 1: `phpunit.xml`
Que decir:
"Aqui tengo separadas las suites `domain`, `application` e `integration`."

### Archivo 2: `src/Domain/Course/Course.php`
Que decir:
"Regla de negocio clave: capacidad maxima del curso y excepcion si se llena."

### Archivo 3: `src/Application/AssignStudentCourse/AssignStudentCourseHandler.php`
Que decir:
"Aqui se implementa la matriculacion: busca/crea entidades, hace `Enrollment::enroll(...)` y persiste."

### Archivo 4: `src/Presentation/Controller/HomeController.php`
Que decir:
"Frontend basico funcional con rutas y formularios (student, teacher, course, subject y enroll)."

## 3) Comandos que ejecutar delante de el

### A) Test de dominio (uno)
```bash
vendor/bin/phpunit tests/Domain/Course/CourseTest.php --testdox
```

### B) Test de aplicacion (uno)
```bash
vendor/bin/phpunit tests/Application/AssignStudentCourseTest.php --testdox
```

### C) Levantar web
```bash
php -S localhost:8000
```

Abrir:
1. `http://localhost:8000/student`
2. `http://localhost:8000/course`
3. `http://localhost:8000/enroll`

## 4) Si te pide: "demuestrame Student asignado a Course"
Di esto literal:
"La matriculacion Student-Course esta implementada en la capa Application, validada por tests y expuesta en frontend en `/enroll`."

Luego ejecuta:
```bash
vendor/bin/phpunit tests/Application/AssignStudentCourseTest.php --testdox
```

## 5) Frase final de cierre
"Tengo dominio, casos de uso y tests por capas funcionando.  
El frontend es basico para navegacion y altas, incluyendo matriculacion alumno-curso."
