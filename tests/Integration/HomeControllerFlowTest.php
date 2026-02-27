<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Presentation\Controller\HomeController;
use PHPUnit\Framework\TestCase;

#[\PHPUnit\Framework\Attributes\TestDox('Integracion: Flujo del HomeController')]
final class HomeControllerFlowTest extends TestCase
{
    protected function setUp(): void
    {
        // Cada test arranca con estado limpio de sesion/query params.
        $_SESSION = [];
        $_GET = [];
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Flujo de estudiante muestra el registro guardado')]
    public function test_student_flow_renders_saved_student(): void
    {
        // Arrange + Act
        $controller = new HomeController();
        $controller->addStudent(['name' => 'Ana']);

        $html = $controller->student();

        // Assert
        $this->assertStringContainsString('Ana', $html);
        $this->assertStringContainsString('Pantalla STUDENT', $html);
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Flujo de profesor muestra el registro guardado')]
    public function test_teacher_flow_renders_saved_teacher(): void
    {
        // Arrange + Act
        $controller = new HomeController();
        $controller->addTeacher(['name' => 'Carlos']);

        $html = $controller->teacher();

        // Assert
        $this->assertStringContainsString('Carlos', $html);
        $this->assertStringContainsString('Pantalla TEACHER', $html);
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Flujo de curso muestra nombre y capacidad')]
    public function test_course_flow_renders_saved_course_with_capacity(): void
    {
        // Arrange + Act
        $controller = new HomeController();
        $controller->addCourse(['name' => 'PHP Avanzado', 'capacity' => '25']);

        $html = $controller->course();

        // Assert
        $this->assertStringContainsString('PHP Avanzado (capacidad 25)', $html);
        $this->assertStringContainsString('Pantalla COURSE', $html);
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Flujo de asignatura muestra el registro guardado')]
    public function test_subject_flow_renders_saved_subject(): void
    {
        $controller = new HomeController();
        $controller->addSubject(['name' => 'Bases de Datos']);

        $html = $controller->subject();

        $this->assertStringContainsString('Bases de Datos', $html);
        $this->assertStringContainsString('Pantalla SUBJECT', $html);
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Flujo de matricula muestra estudiante y curso')]
    public function test_enroll_flow_renders_saved_enrollment(): void
    {
        $controller = new HomeController();
        $controller->addStudent(['name' => 'Eva']);
        $controller->addCourse(['name' => 'POO', 'capacity' => '20']);

        $studentId = (string) ($_SESSION['students_data'][0]['student_id'] ?? '');
        $courseId = (string) ($_SESSION['courses_data'][0]['course_id'] ?? '');
        $controller->addEnrollment(['student_id' => $studentId, 'course_id' => $courseId]);

        $html = $controller->enroll();

        $this->assertStringContainsString('Eva -&gt; POO', $html);
        $this->assertStringContainsString('Pantalla ENROLL', $html);
    }

    #[\PHPUnit\Framework\Attributes\TestDox('Home muestra contadores del panel')]
    public function test_home_shows_dashboard_counters(): void
    {
        // Arrange
        $controller = new HomeController();
        $controller->addStudent(['name' => 'A']);
        $controller->addTeacher(['name' => 'B']);
        $controller->addCourse(['name' => 'C', 'capacity' => '10']);
        $controller->addSubject(['name' => 'D']);

        // Act
        $html = $controller->home();

        // Assert
        $this->assertStringContainsString('<h3>Students</h3><p>1</p>', $html);
        $this->assertStringContainsString('<h3>Teachers</h3><p>1</p>', $html);
        $this->assertStringContainsString('<h3>Courses</h3><p>1</p>', $html);
        $this->assertStringContainsString('<h3>Subjects</h3><p>1</p>', $html);
    }
}
