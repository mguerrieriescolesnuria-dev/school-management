# Chuleta 1 Pagina - School Management

## 1) Inicio (20-30s)
"Hola Toni, este es mi proyecto School Management.  
Lo he hecho con OOP + DDD, separando dominio, aplicacion y presentacion.  
Te enseño arquitectura, frontend, casos de uso y tests."

## 2) Que abrir y que decir
1. `index.php`
   - "Front Controller: todo entra por aqui."
   - "Rutas GET para pantallas y POST para altas."
   - "Uso POST -> redirect -> GET para evitar reenvios."

2. `src/Presentation/Controller/HomeController.php`
   - "Frontend basico funcional."
   - "Pantallas: home, student, teacher, department, course."
   - "Uso sesion para persistencia temporal de demo."
   - "Sanitizo salida con `htmlspecialchars`."

3. `src/Domain/Course/Course.php`
   - "Regla clave: `capacity` = maximo alumnos del curso."
   - "Si curso esta lleno, matricular otro lanza excepcion."

4. `src/Domain/Teacher/Teacher.php`
   - "Entidad Teacher con relacion a User y Subject."
   - "`assignSubject()` asigna asignatura."
   - "`hasSubject()` consulta si tiene asignatura."

5. `src/Application/AssignTeacherSubject/AssignTeacherSubjectHandler.php`
   - "Handler orquesta el caso de uso."
   - "Busca/crea user, teacher y subject; asigna y guarda."

6. `src/Application/BorrowBook/BorrowBookHandler.php`
   - "Valida existencia de libro/usuario."
   - "Aplica regla de prestamo y persiste cambios."

## 3) Tests (mostrar en terminal)
Comando principal:
```bash
vendor/bin/phpunit --testdox
```

Frase:
"Tengo tests por capas: dominio, aplicacion e integracion.  
Estan en español y actualmente pasan todos."

## 4) Diferencia de tests (frase corta)
1. Domain: "Valida reglas puras de negocio."
2. Application: "Valida handlers con mocks."
3. Integration: "Valida flujo real de controller + sesion + render."

## 5) Preguntas tipicas (respuesta rapida)
1. Por que DDD?
   - "Para separar responsabilidades y facilitar testing."
2. Que es `capacity`?
   - "Maximo total de alumnos admitidos en un curso."
3. Limitacion actual?
   - "Frontend con sesion, no DB real para esa capa."
4. Mejora futura?
   - "Conectar frontend a persistencia real con Doctrine."

## 6) Cierre (20s)
"Con esta estructura cumplo el enfoque de la practica:  
casos de uso con DDD y tests por capas funcionando."
