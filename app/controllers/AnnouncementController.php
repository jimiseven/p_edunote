<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);

        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'nivel' => trim($_GET['nivel'] ?? ''),
            'estado' => trim($_GET['estado'] ?? ''),
        ];

        $this->view('anuncios/index', [
            'title' => 'Gestión de Anuncios',
            'announcements' => Announcement::all($filters),
            'filters' => $filters,
            'success' => flash('success'),
            'error' => flash('error'),
        ]);
    }

    public function create(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);

        $this->view('anuncios/create', [
            'title' => 'Nuevo Anuncio',
            'error' => flash('error'),
        ]);
    }

    public function store(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);
        verify_csrf();

        $data = $this->validatedData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/anuncios/create');
        }

        $data['id_usuario_creador'] = (int) ($_SESSION['user_id'] ?? 0);
        Announcement::create($data);

        flash('success', 'Anuncio publicado correctamente.');
        $this->redirect('/anuncios');
    }

    public function edit(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);

        $id = (int) ($_GET['id'] ?? 0);
        $announcement = Announcement::find($id);

        if (!$announcement) {
            flash('error', 'Anuncio no encontrado.');
            $this->redirect('/anuncios');
        }

        $this->view('anuncios/edit', [
            'title' => 'Editar Anuncio',
            'announcement' => $announcement,
            'error' => flash('error'),
        ]);
    }

    public function update(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_anuncio'] ?? 0);
        $data = $this->validatedData();
        if (is_string($data)) {
            flash('error', $data);
            $this->redirect('/anuncios/edit?id=' . $id);
        }

        Announcement::update($id, $data);
        flash('success', 'Anuncio actualizado correctamente.');
        $this->redirect('/anuncios');
    }

    public function toggle(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_anuncio'] ?? 0);
        $status = $_POST['estado'] ?? 'publicado';

        Announcement::toggleStatus($id, $status);
        flash('success', 'Estado del anuncio actualizado.');
        $this->redirect('/anuncios');
    }

    public function delete(): void
    {
        require_any_role(['Administrador', 'Director', 'Secretaria']);
        verify_csrf();

        $id = (int) ($_POST['id_anuncio'] ?? 0);
        Announcement::delete($id);

        flash('success', 'Anuncio eliminado correctamente.');
        $this->redirect('/anuncios');
    }

    private function validatedData(): array|string
    {
        $titulo = trim($_POST['titulo'] ?? '');
        $contenido = trim($_POST['contenido'] ?? '');
        $nivel = trim($_POST['nivel_destinatario'] ?? 'Todos');
        $tipo = trim($_POST['tipo'] ?? 'info');
        $fechaInicio = trim($_POST['fecha_inicio'] ?? '');
        $fechaFin = trim($_POST['fecha_fin'] ?? '');
        $estado = trim($_POST['estado'] ?? 'publicado');

        if ($titulo === '' || $contenido === '') {
            return 'El título y el contenido del anuncio son obligatorios.';
        }

        if ($fechaInicio === '' || $fechaFin === '') {
            return 'Debe definir el rango de fechas (inicio y fin) en que el anuncio estará activo.';
        }

        if ($fechaFin < $fechaInicio) {
            return 'La fecha de fin no puede ser anterior a la fecha de inicio.';
        }

        if (!in_array($nivel, ['Todos', 'Inicial', 'Primaria', 'Secundaria'], true)) {
            $nivel = 'Todos';
        }

        if (!in_array($tipo, ['info', 'warning', 'success', 'danger'], true)) {
            $tipo = 'info';
        }

        if (!in_array($estado, ['publicado', 'borrador', 'archivado'], true)) {
            $estado = 'publicado';
        }

        return [
            'titulo' => $titulo,
            'contenido' => $contenido,
            'nivel_destinatario' => $nivel,
            'tipo' => $tipo,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estado' => $estado,
        ];
    }
}
