<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\CreateCourse\CreateCourseCommand;
use App\Application\CreateCourse\CreateCourseHandler;
use App\Application\CreateStudent\CreateStudentCommand;
use App\Application\CreateStudent\CreateStudentHandler;
use App\Application\CreateSubject\CreateSubjectCommand;
use App\Application\CreateSubject\CreateSubjectHandler;
use App\Application\CreateTeacher\CreateTeacherCommand;
use App\Application\CreateTeacher\CreateTeacherHandler;
use App\Application\AssignStudentCourse\AssignStudentCourseCommand;
use App\Application\AssignStudentCourse\AssignStudentCourseHandler;
use App\Domain\Course\Course;
use App\Domain\Course\CourseId;
use App\Domain\Enrollment\Enrollment;
use App\Domain\Student\Student;
use App\Domain\Student\StudentId;
use App\Domain\Subject\Subject;
use App\Domain\Subject\SubjectId;
use App\Domain\Teacher\Teacher;
use App\Domain\Teacher\TeacherId;
use App\Domain\User\User;
use App\Domain\User\UserId;
use App\Infrastructure\Persistence\InMemory\InMemoryCourseRepository;
use App\Infrastructure\Persistence\InMemory\InMemoryEnrollmentRepository;
use App\Infrastructure\Persistence\InMemory\InMemoryStudentRepository;
use App\Infrastructure\Persistence\InMemory\InMemorySubjectRepository;
use App\Infrastructure\Persistence\InMemory\InMemoryTeacherRepository;
use App\Infrastructure\Persistence\InMemory\InMemoryUserRepository;

final class HomeController
{
    private CreateStudentHandler $createStudentHandler;
    private CreateTeacherHandler $createTeacherHandler;
    private CreateCourseHandler $createCourseHandler;
    private CreateSubjectHandler $createSubjectHandler;
    private AssignStudentCourseHandler $assignStudentCourseHandler;

    private InMemoryUserRepository $userRepository;
    private InMemoryStudentRepository $studentRepository;
    private InMemoryTeacherRepository $teacherRepository;
    private InMemoryCourseRepository $courseRepository;
    private InMemorySubjectRepository $subjectRepository;
    private InMemoryEnrollmentRepository $enrollmentRepository;

    public function __construct()
    {
        // Infrastructure concreta para demo: repositorios en memoria.
        $this->userRepository = new InMemoryUserRepository();
        $this->studentRepository = new InMemoryStudentRepository();
        $this->teacherRepository = new InMemoryTeacherRepository();
        $this->courseRepository = new InMemoryCourseRepository();
        $this->subjectRepository = new InMemorySubjectRepository();
        $this->enrollmentRepository = new InMemoryEnrollmentRepository();

        // Compatibilidad: convierte datos antiguos de sesion al nuevo formato con IDs.
        $this->normalizeLegacySessionData();

        // Cada request recompone repositorios en memoria desde la sesion.
        $this->hydrateRepositoriesFromSession();

        // Controllers delgados: delegan en Application para ejecutar casos de uso.
        $this->createStudentHandler = new CreateStudentHandler($this->userRepository, $this->studentRepository);
        $this->createTeacherHandler = new CreateTeacherHandler($this->userRepository, $this->teacherRepository);
        $this->createCourseHandler = new CreateCourseHandler($this->courseRepository);
        $this->createSubjectHandler = new CreateSubjectHandler($this->subjectRepository);
        $this->assignStudentCourseHandler = new AssignStudentCourseHandler(
            $this->userRepository,
            $this->studentRepository,
            $this->courseRepository,
            $this->enrollmentRepository
        );
    }

    private function normalizeLegacySessionData(): void
    {
        if (!isset($_SESSION['students_data']) && isset($_SESSION['students']) && is_array($_SESSION['students'])) {
            $_SESSION['students_data'] = [];
            foreach ($_SESSION['students'] as $name) {
                $safeName = trim((string) $name);
                if ($safeName === '') {
                    continue;
                }
                $_SESSION['students_data'][] = [
                    'student_id' => uniqid('student_', true),
                    'user_id' => uniqid('user_', true),
                    'name' => $safeName,
                ];
            }
        }

        if (!isset($_SESSION['courses_data']) && isset($_SESSION['courses']) && is_array($_SESSION['courses'])) {
            $_SESSION['courses_data'] = [];
            foreach ($_SESSION['courses'] as $rawCourse) {
                $text = trim((string) $rawCourse);
                if ($text === '') {
                    continue;
                }

                $name = $text;
                $capacity = 1;
                if (preg_match('/^(.*)\s+\(capacidad\s+(\d+)\)$/', $text, $matches) === 1) {
                    $name = trim((string) $matches[1]);
                    $capacity = max(1, (int) $matches[2]);
                }

                $_SESSION['courses_data'][] = [
                    'course_id' => uniqid('course_', true),
                    'name' => $name,
                    'capacity' => $capacity,
                ];
            }
        }
    }

    public function home(): string
    {
        $studentCount = count($_SESSION['students'] ?? []);
        $teacherCount = count($_SESSION['teachers'] ?? []);
        $courseCount = count($_SESSION['courses'] ?? []);
        $subjectCount = count($_SESSION['subjects'] ?? []);

        $content = '
            <h1>School Management</h1>
            <p>Panel basico para demostrar navegacion y altas del sistema.</p>

            <section class="stats">
                <article class="stat-card"><h3>Students</h3><p>' . $studentCount . '</p></article>
                <article class="stat-card"><h3>Teachers</h3><p>' . $teacherCount . '</p></article>
                <article class="stat-card"><h3>Courses</h3><p>' . $courseCount . '</p></article>
                <article class="stat-card"><h3>Subjects</h3><p>' . $subjectCount . '</p></article>
            </section>

            <section class="grid-links">
                <a class="route-card" href="/student"><strong>Gestion Alumnos</strong><span>/student</span></a>
                <a class="route-card" href="/teacher"><strong>Gestion Profesores</strong><span>/teacher</span></a>
                <a class="route-card" href="/department"><strong>Gestion Departamentos</strong><span>/department</span></a>
                <a class="route-card" href="/course"><strong>Gestion Cursos</strong><span>/course</span></a>
                <a class="route-card" href="/subject"><strong>Gestion Asignaturas</strong><span>/subject</span></a>
                <a class="route-card" href="/enroll"><strong>Matricular alumno</strong><span>/enroll</span></a>
            </section>
        ';

        return $this->render('Home', $content);
    }

    public function student(): string
    {
        $items = $this->buildList($_SESSION['students'] ?? [], 'No hay alumnos registrados');
        $flash = $this->flash('student', 'Alumno guardado correctamente.');

        $content = '
            <h1>Pantalla STUDENT</h1>
            ' . $flash . '
            <form method="post" action="/student">
                <label>Nombre: <input name="name" required></label>
                <button type="submit">Add student</button>
            </form>
            <h2>Registros</h2>
            ' . $items . '
        ';

        return $this->render('Student', $content);
    }

    public function teacher(): string
    {
        $items = $this->buildList($_SESSION['teachers'] ?? [], 'No hay profesores registrados');
        $flash = $this->flash('teacher', 'Profesor guardado correctamente.');

        $content = '
            <h1>Pantalla TEACHER</h1>
            ' . $flash . '
            <form method="post" action="/teacher">
                <label>Nombre: <input name="name" required></label>
                <button type="submit">Add teacher</button>
            </form>
            <h2>Registros</h2>
            ' . $items . '
        ';

        return $this->render('Teacher', $content);
    }

    public function department(): string
    {
        $content = '
            <h1>Pantalla DEPARTMENT</h1>
            <p>Vista estatica de ejemplo para departamentos del centro.</p>
            <section class="stats">
                <article class="stat-card"><h3>Matematicas</h3><p>4 profesores</p></article>
                <article class="stat-card"><h3>Lengua</h3><p>3 profesores</p></article>
                <article class="stat-card"><h3>Informatica</h3><p>2 profesores</p></article>
            </section>
        ';

        return $this->render('Department', $content);
    }

    public function course(): string
    {
        $items = $this->buildList($_SESSION['courses'] ?? [], 'No hay cursos registrados');
        $flash = $this->flash('course', 'Curso guardado correctamente.');

        $content = '
            <h1>Pantalla COURSE</h1>
            ' . $flash . '
            <form method="post" action="/course">
                <label>Nombre: <input name="name" required></label>
                <label>Capacidad: <input name="capacity" type="number" min="1" required></label>
                <button type="submit">Add course</button>
            </form>
            <h2>Registros</h2>
            ' . $items . '
        ';

        return $this->render('Course', $content);
    }

    public function subject(): string
    {
        $items = $this->buildList($_SESSION['subjects'] ?? [], 'No hay asignaturas registradas');
        $flash = $this->flash('subject', 'Asignatura guardada correctamente.');

        $content = '
            <h1>Pantalla SUBJECT</h1>
            ' . $flash . '
            <form method="post" action="/subject">
                <label>Nombre: <input name="name" required></label>
                <button type="submit">Add subject</button>
            </form>
            <h2>Registros</h2>
            ' . $items . '
        ';

        return $this->render('Subject', $content);
    }

    public function enroll(): string
    {
        $students = $_SESSION['students_data'] ?? [];
        $courses = $_SESSION['courses_data'] ?? [];
        $items = $this->buildList($_SESSION['enrollments'] ?? [], 'No hay matriculas registradas');
        $flash = $this->flash('enroll', 'Matricula realizada correctamente.');

        $studentOptions = '';
        foreach ($students as $student) {
            $studentId = htmlspecialchars((string) ($student['student_id'] ?? ''), ENT_QUOTES, 'UTF-8');
            $studentName = htmlspecialchars((string) ($student['name'] ?? ''), ENT_QUOTES, 'UTF-8');
            if ($studentId !== '' && $studentName !== '') {
                $studentOptions .= '<option value="' . $studentId . '">' . $studentName . '</option>';
            }
        }

        $courseOptions = '';
        foreach ($courses as $course) {
            $courseId = htmlspecialchars((string) ($course['course_id'] ?? ''), ENT_QUOTES, 'UTF-8');
            $courseName = htmlspecialchars((string) ($course['name'] ?? ''), ENT_QUOTES, 'UTF-8');
            $courseCapacity = (int) ($course['capacity'] ?? 0);
            if ($courseId !== '' && $courseName !== '' && $courseCapacity > 0) {
                $courseOptions .= '<option value="' . $courseId . '">' . $courseName . ' (capacidad ' . $courseCapacity . ')</option>';
            }
        }

        $formContent = '<p>Primero crea al menos un estudiante y un curso.</p>';
        if ($studentOptions !== '' && $courseOptions !== '') {
            $formContent = '
                <form method="post" action="/enroll">
                    <label>Student:
                        <select name="student_id" required>' . $studentOptions . '</select>
                    </label>
                    <label>Course:
                        <select name="course_id" required>' . $courseOptions . '</select>
                    </label>
                    <button type="submit">Enroll student</button>
                </form>
            ';
        }

        $content = '
            <h1>Pantalla ENROLL</h1>
            ' . $flash . '
            ' . $formContent . '
            <h2>Registros</h2>
            ' . $items . '
        ';

        return $this->render('Enroll', $content);
    }

    public function notFound(string $path): string
    {
        $safePath = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
        $content = '<h1>404</h1><p>Ruta no encontrada: ' . $safePath . '</p>';

        return $this->render('404', $content);
    }

    public function addStudent(array $data): void
    {
        // Sanitizamos y validamos entrada minima del formulario.
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            return;
        }

        $userId = uniqid('user_', true);
        $studentId = uniqid('student_', true);

        // Delegamos alta en capa Application (caso de uso CreateStudent).
        $this->createStudentHandler->handle(
            new CreateStudentCommand(
                $userId,
                $name,
                $studentId
            )
        );

        // Persistencia temporal en sesion para demo sin infraestructura extra.
        $_SESSION['students'] ??= [];
        $_SESSION['students'][] = $name;
        $_SESSION['students_data'] ??= [];
        $_SESSION['students_data'][] = [
            'student_id' => $studentId,
            'user_id' => $userId,
            'name' => $name,
        ];
    }

    public function addTeacher(array $data): void
    {
        // Sanitizamos y validamos entrada minima del formulario.
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            return;
        }

        $userId = uniqid('user_', true);
        $teacherId = uniqid('teacher_', true);

        // Delegamos alta en capa Application (caso de uso CreateTeacher).
        $this->createTeacherHandler->handle(
            new CreateTeacherCommand(
                $userId,
                $name,
                $teacherId
            )
        );

        // Persistencia temporal en sesion para demo sin infraestructura extra.
        $_SESSION['teachers'] ??= [];
        $_SESSION['teachers'][] = $name;
        $_SESSION['teachers_data'] ??= [];
        $_SESSION['teachers_data'][] = [
            'teacher_id' => $teacherId,
            'user_id' => $userId,
            'name' => $name,
        ];
    }

    public function addCourse(array $data): void
    {
        // Validamos reglas basicas del curso para no guardar datos inconsistentes.
        $name = trim((string) ($data['name'] ?? ''));
        $capacity = (int) ($data['capacity'] ?? 0);
        if ($name === '' || $capacity < 1) {
            return;
        }

        $courseId = uniqid('course_', true);

        // Delegamos alta en capa Application (caso de uso CreateCourse).
        $this->createCourseHandler->handle(
            new CreateCourseCommand(
                $courseId,
                $name,
                $capacity
            )
        );

        $_SESSION['courses'] ??= [];
        $_SESSION['courses'][] = $name . ' (capacidad ' . $capacity . ')';
        $_SESSION['courses_data'] ??= [];
        $_SESSION['courses_data'][] = [
            'course_id' => $courseId,
            'name' => $name,
            'capacity' => $capacity,
        ];
    }

    public function addSubject(array $data): void
    {
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            return;
        }

        $subjectId = uniqid('subject_', true);

        // Delegamos alta en capa Application (caso de uso CreateSubject).
        $this->createSubjectHandler->handle(
            new CreateSubjectCommand(
                $subjectId,
                $name
            )
        );

        $_SESSION['subjects'] ??= [];
        $_SESSION['subjects'][] = $name;
        $_SESSION['subjects_data'] ??= [];
        $_SESSION['subjects_data'][] = [
            'subject_id' => $subjectId,
            'name' => $name,
        ];
    }

    public function addEnrollment(array $data): void
    {
        $studentIdValue = trim((string) ($data['student_id'] ?? ''));
        $courseIdValue = trim((string) ($data['course_id'] ?? ''));
        if ($studentIdValue === '' || $courseIdValue === '') {
            return;
        }

        $student = $this->studentRepository->find(new StudentId($studentIdValue));
        $course = $this->courseRepository->find(new CourseId($courseIdValue));
        if (!$student || !$course) {
            return;
        }

        try {
            $this->assignStudentCourseHandler->handle(
                new AssignStudentCourseCommand(
                    (string) $student->user()->id(),
                    $student->user()->name(),
                    (string) $student->id(),
                    (string) $course->id(),
                    $course->name(),
                    $course->capacity()
                )
            );
        } catch (\DomainException) {
            return;
        }

        $_SESSION['enrollments'] ??= [];
        $_SESSION['enrollments'][] = $student->user()->name() . ' -> ' . $course->name();
        $_SESSION['enrollments_data'] ??= [];
        $_SESSION['enrollments_data'][] = [
            'student_id' => (string) $student->id(),
            'course_id' => (string) $course->id(),
        ];
    }

    private function hydrateRepositoriesFromSession(): void
    {
        foreach (($_SESSION['students_data'] ?? []) as $row) {
            $userIdValue = (string) ($row['user_id'] ?? '');
            $studentIdValue = (string) ($row['student_id'] ?? '');
            $name = (string) ($row['name'] ?? '');
            if ($userIdValue === '' || $studentIdValue === '' || $name === '') {
                continue;
            }

            $userId = new UserId($userIdValue);
            $user = $this->userRepository->find($userId);
            if (!$user) {
                $user = new User($userId, $name);
                $this->userRepository->save($user);
            }
            $this->studentRepository->save(new Student(new StudentId($studentIdValue), $user));
        }

        foreach (($_SESSION['teachers_data'] ?? []) as $row) {
            $userIdValue = (string) ($row['user_id'] ?? '');
            $teacherIdValue = (string) ($row['teacher_id'] ?? '');
            $name = (string) ($row['name'] ?? '');
            if ($userIdValue === '' || $teacherIdValue === '' || $name === '') {
                continue;
            }

            $userId = new UserId($userIdValue);
            $user = $this->userRepository->find($userId);
            if (!$user) {
                $user = new User($userId, $name);
                $this->userRepository->save($user);
            }
            $this->teacherRepository->save(new Teacher(new TeacherId($teacherIdValue), $user));
        }

        foreach (($_SESSION['courses_data'] ?? []) as $row) {
            $courseIdValue = (string) ($row['course_id'] ?? '');
            $name = (string) ($row['name'] ?? '');
            $capacity = (int) ($row['capacity'] ?? 0);
            if ($courseIdValue === '' || $name === '' || $capacity < 1) {
                continue;
            }
            $this->courseRepository->save(new Course(new CourseId($courseIdValue), $name, $capacity));
        }

        foreach (($_SESSION['subjects_data'] ?? []) as $row) {
            $subjectIdValue = (string) ($row['subject_id'] ?? '');
            $name = (string) ($row['name'] ?? '');
            if ($subjectIdValue === '' || $name === '') {
                continue;
            }
            $this->subjectRepository->save(new Subject(new SubjectId($subjectIdValue), $name));
        }

        foreach (($_SESSION['enrollments_data'] ?? []) as $row) {
            $studentIdValue = (string) ($row['student_id'] ?? '');
            $courseIdValue = (string) ($row['course_id'] ?? '');
            if ($studentIdValue === '' || $courseIdValue === '') {
                continue;
            }

            $student = $this->studentRepository->find(new StudentId($studentIdValue));
            $course = $this->courseRepository->find(new CourseId($courseIdValue));
            if (!$student || !$course) {
                continue;
            }

            try {
                $enrollment = Enrollment::enroll($student, $course);
                $student->addEnrollment($enrollment);
                $this->enrollmentRepository->save($enrollment);
                $this->studentRepository->save($student);
                $this->courseRepository->save($course);
            } catch (\DomainException) {
                continue;
            }
        }
    }

    private function render(string $title, string $content): string
    {
        // Escapamos el titulo para evitar inyeccion en cabecera HTML.
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

        return '<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . $safeTitle . '</title>
    <style>
        :root {
            --bg: #f4f6fa;
            --card: #ffffff;
            --line: #ced8ea;
            --text: #172338;
            --accent: #1f5fa8;
            --ok-bg: #e6f7eb;
            --ok-line: #92d2a3;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            background: radial-gradient(circle at 10% 10%, #edf4ff 0%, var(--bg) 50%);
            color: var(--text);
        }
        .wrap {
            max-width: 920px;
            margin: 24px auto;
            padding: 0 16px;
        }
        nav {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 16px;
        }
        nav a {
            display: inline-block;
            margin: 4px 10px 4px 0;
            color: var(--accent);
            text-decoration: none;
            font-weight: 700;
        }
        main {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 22px;
            animation: fade-in 220ms ease-out;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin: 16px 0;
        }
        .stat-card {
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px;
            background: #f9fbff;
        }
        .stat-card h3, .stat-card p {
            margin: 0;
        }
        .stat-card p {
            margin-top: 6px;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .grid-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
        }
        .route-card {
            display: block;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px;
            text-decoration: none;
            color: var(--text);
            background: #fff;
        }
        .route-card span {
            display: block;
            margin-top: 6px;
            color: #4f5f78;
        }
        .flash-ok {
            border: 1px solid var(--ok-line);
            background: var(--ok-bg);
            border-radius: 8px;
            padding: 8px 10px;
            margin: 8px 0 12px;
            font-weight: 700;
        }
        form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 12px;
        }
        input, button {
            padding: 8px;
            border-radius: 8px;
            border: 1px solid var(--line);
        }
        button {
            cursor: pointer;
            background: #d7e8ff;
            font-weight: 700;
        }
        h1 {
            margin-top: 0;
        }
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(4px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <nav>
            <a href="/">Home</a>
            <a href="/student">Student</a>
            <a href="/teacher">Teacher</a>
            <a href="/department">Department</a>
            <a href="/course">Course</a>
            <a href="/subject">Subject</a>
            <a href="/enroll">Enroll</a>
        </nav>
        <main>' . $content . '</main>
    </div>
</body>
</html>';
    }

    private function buildList(array $items, string $emptyText): string
    {
        if ($items === []) {
            return '<p>' . htmlspecialchars($emptyText, ENT_QUOTES, 'UTF-8') . '</p>';
        }

        $html = '<ol>';
        foreach ($items as $item) {
            // Escapamos cada item para prevenir XSS en datos de usuario.
            $html .= '<li>' . htmlspecialchars((string) $item, ENT_QUOTES, 'UTF-8') . '</li>';
        }
        $html .= '</ol>';

        return $html;
    }

    private function flash(string $key, string $message): string
    {
        $ok = (string) ($_GET['ok'] ?? '');
        if ($ok !== $key) {
            return '';
        }

        return '<p class="flash-ok">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
    }
}
