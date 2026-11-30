<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\CourseSubject;
use App\Models\SubjectAdmin;
use PDOException;

class CourseSubjectController extends Controller
{
    public function index(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $filters = [
            'nivel' => trim($_GET['nivel'] ?? ''),
            'search' => trim($_GET['search'] ?? ''),
        ];

        $this->view('course_subjects/index', [
            'title' => 'Materias por Curso',
            'assignments' => CourseSubject::all($filters),
            'filters' => $filters,
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function create(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $oldCourseId = flash('old_id_curso');
        $oldEstado = flash('old_estado');
        $oldSubjectsJson = flash('old_id_materias');

        $selectedCourseId = $oldCourseId !== null
            ? (int) $oldCourseId
            : (int) ($_GET['curso'] ?? 0);

        $selectedEstado = $oldEstado !== null
            ? ((int) $oldEstado === 0 ? 0 : 1)
            : 1;

        $selectedSubjectIds = [];
        if ($oldSubjectsJson !== null) {
            $decoded = json_decode($oldSubjectsJson, true);
            if (is_array($decoded)) {
                $selectedSubjectIds = CourseSubject::normalizeIds($decoded);
            }
        }

        $this->view('course_subjects/create', [
            'title' => 'Asignar Materias a Curso',
            'courses' => Course::allActive(),
            'subjects' => SubjectAdmin::all(),
            'assignedByCourse' => CourseSubject::assignedMapByCourse(),
            'selectedCourseId' => $selectedCourseId,
            'selectedEstado' => $selectedEstado,
            'selectedSubjectIds' => $selectedSubjectIds,
            'error' => flash('error'),
        ]);
    }

    public function store(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $courseId = (int) ($_POST['id_curso'] ?? 0);
        $estado = (int) ($_POST['estado'] ?? 1) === 1 ? 1 : 0;

        $rawSubjects = $_POST['id_materias'] ?? [];
        if (!is_array($rawSubjects)) {
            $rawSubjects = [$rawSubjects];
        }
        if (empty($rawSubjects) && isset($_POST['id_materia'])) {
            $rawSubjects = [$_POST['id_materia']];
        }

        $subjectIds = CourseSubject::normalizeIds($rawSubjects);

        $preserveInput = static function () use ($courseId, $estado, $subjectIds): void {
            flash('old_id_curso', (string) $courseId);
            flash('old_estado', (string) $estado);
            flash('old_id_materias', (string) json_encode($subjectIds));
        };

        if ($courseId <= 0 || !CourseSubject::activeCourseExists($courseId)) {
            $preserveInput();
            flash('error', 'Seleccione un curso válido.');
            $this->redirect('/cursos-materias/create');
        }

        if (empty($subjectIds)) {
            $preserveInput();
            flash('error', 'Seleccione al menos una materia para asignar.');
            $this->redirect('/cursos-materias/create');
        }

        $validSubjectIds = CourseSubject::filterActiveSubjectIds($subjectIds);
        if (empty($validSubjectIds)) {
            $preserveInput();
            flash('error', 'Las materias seleccionadas no son válidas o están inactivas.');
            $this->redirect('/cursos-materias/create');
        }

        try {
            $result = CourseSubject::assignMany($courseId, $validSubjectIds, $estado);

            if ($result['inserted'] === 0) {
                $preserveInput();
                $message = $result['skipped'] === 1
                    ? 'La materia seleccionada ya está asignada a ese curso.'
                    : 'Todas las materias seleccionadas ya están asignadas a ese curso.';
                flash('error', $message);
                $this->redirect('/cursos-materias/create');
            }

            if ($result['skipped'] > 0) {
                $insertedLabel = $result['inserted'] === 1 ? 'materia asignada' : 'materias asignadas';
                $skippedLabel = $result['skipped'] === 1
                    ? '1 ya estaba asignada y se omitió'
                    : $result['skipped'] . ' ya estaban asignadas y se omitieron';
                flash('success', sprintf('%d %s al curso correctamente (%s).', $result['inserted'], $insertedLabel, $skippedLabel));
            } elseif ($result['inserted'] === 1) {
                flash('success', 'Materia asignada al curso correctamente.');
            } else {
                flash('success', sprintf('%d materias asignadas al curso correctamente.', $result['inserted']));
            }

            $this->redirect('/cursos-materias');
        } catch (PDOException $exception) {
            $preserveInput();
            flash('error', 'No se pudieron asignar las materias. Intente nuevamente.');
            $this->redirect('/cursos-materias/create');
        }
    }

    public function edit(): void
    {
        require_any_role(['Administrador', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        $assignment = CourseSubject::find($id);
        if (!$assignment) {
            flash('error', 'Asignacion no encontrada.');
            $this->redirect('/cursos-materias');
        }

        $this->view('course_subjects/edit', [
            'title' => 'Editar Asignacion',
            'assignment' => $assignment,
            'courses' => Course::allActive(),
            'subjects' => SubjectAdmin::all(),
            'error' => flash('error'),
        ]);
    }

    public function update(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_curso_materia'] ?? 0);
        $data = $this->validatedData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/cursos-materias/edit?id=' . $id);
        }

        try {
            CourseSubject::update($id, $data);
            flash('success', 'Asignacion actualizada correctamente.');
            $this->redirect('/cursos-materias');
        } catch (PDOException $exception) {
            flash('error', 'No se pudo actualizar. Verifique duplicados.');
            $this->redirect('/cursos-materias/edit?id=' . $id);
        }
    }

    public function status(): void
    {
        require_any_role(['Administrador', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_curso_materia'] ?? 0);
        $status = (int) ($_POST['estado'] ?? 0) === 1 ? 1 : 0;
        CourseSubject::changeStatus($id, $status);

        flash('success', 'Estado de la asignacion actualizado.');
        $this->redirect('/cursos-materias');
    }

    private function validatedData(): array|string
    {
        $data = [
            'id_curso' => (int) ($_POST['id_curso'] ?? 0),
            'id_materia' => (int) ($_POST['id_materia'] ?? 0),
            'estado' => (int) ($_POST['estado'] ?? 1) === 1 ? 1 : 0,
        ];

        if ($data['id_curso'] <= 0) {
            return 'Seleccione un curso.';
        }

        if ($data['id_materia'] <= 0) {
            return 'Seleccione una materia.';
        }

        return $data;
    }
}
