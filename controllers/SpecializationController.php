<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../models/SpecializationModel.php';

class SpecializationController
{
    public function list()
    {
        Auth::requireRole('admin');
        $specializations = (new SpecializationModel())->getAll();
        $pageTitle = 'Specializations';
        $useDataTables = true;
        require __DIR__ . '/../views/specializations/index.php';
    }

    public function create()
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=specializations&action=create');
            }
            if (trim($_POST['name'] ?? '') === '') {
                flash('error', 'Name is required');
                redirect('index.php?page=specializations&action=create');
            }
            $id = (new SpecializationModel())->create(trim($_POST['name'] ?? ''));
            flash($id ? 'success' : 'error', $id ? 'Specialization created' : 'Could not create specialization');
            redirect('index.php?page=specializations&action=list');
        }
        $specialization = null;
        $formAction = 'create';
        $pageTitle = 'Create Specialization';
        require __DIR__ . '/../views/specializations/form.php';
    }

    public function edit()
    {
        Auth::requireRole('admin');
        $id = (int) ($_GET['id'] ?? 0);
        $model = new SpecializationModel();
        $specialization = $model->findById($id);
        if (!$specialization) {
            flash('error', 'Specialization not found');
            redirect('index.php?page=specializations&action=list');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=specializations&action=edit&id=' . $id);
            }
            if (trim($_POST['name'] ?? '') === '') {
                flash('error', 'Name is required');
                redirect('index.php?page=specializations&action=edit&id=' . $id);
            }
            $model->update($id, trim($_POST['name'] ?? ''));
            flash('success', 'Specialization updated');
            redirect('index.php?page=specializations&action=list');
        }
        $formAction = 'edit&id=' . $id;
        $pageTitle = 'Edit Specialization';
        require __DIR__ . '/../views/specializations/form.php';
    }

    public function delete()
    {
        Auth::requireRole('admin');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token');
            redirect('index.php?page=specializations&action=list');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $model = new SpecializationModel();
        if (!$model->isSafeToDelete($id)) {
            flash('error', 'Cannot delete specialization in use');
            redirect('index.php?page=specializations&action=list');
        }
        $model->delete($id);
        flash('success', 'Specialization deleted');
        redirect('index.php?page=specializations&action=list');
    }
}
