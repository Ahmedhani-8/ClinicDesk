<?php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/CSRF.php';
require_once __DIR__ . '/../core/Paginator.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    public function list()
    {
        Auth::requireRole('admin');
        $search = $_GET['q'] ?? '';
        $role = $_GET['role'] ?? '';
        $page = max(1, (int) ($_GET['p'] ?? 1));
        $model = new UserModel();
        $users = $model->getAllPaginated($page, $search, $role);
        $paginator = new Paginator($model->countAll($search, $role), ITEMS_PER_PAGE, $page);
        $pageTitle = 'Users';
        $useDataTables = true;
        require __DIR__ . '/../views/users/index.php';
    }

    public function create()
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=users&action=create');
            }
            if (trim($_POST['name'] ?? '') === '' || trim($_POST['email'] ?? '') === '' || trim($_POST['password'] ?? '') === '') {
                flash('error', 'Name, email and password are required');
                redirect('index.php?page=users&action=create');
            }
            $password = password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT);
            $id = (new UserModel())->create([
                'name' => trim($_POST['name'] ?? ''),
                'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
                'password' => $password,
                'role' => $_POST['role'] ?? 'patient',
                'phone' => trim($_POST['phone'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ]);
            flash($id ? 'success' : 'error', $id ? 'User created' : 'Could not create user');
            redirect('index.php?page=users&action=list');
        }
        $user = null;
        $formAction = 'create';
        $pageTitle = 'Create User';
        require __DIR__ . '/../views/users/form.php';
    }

    public function edit()
    {
        Auth::requireRole('admin');
        $model = new UserModel();
        $id = (int) ($_GET['id'] ?? 0);
        $user = $model->findById($id);
        if (!$user) {
            flash('error', 'User not found');
            redirect('index.php?page=users&action=list');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
                flash('error', 'Invalid CSRF token');
                redirect('index.php?page=users&action=edit&id=' . $id);
            }
            if (trim($_POST['name'] ?? '') === '' || trim($_POST['email'] ?? '') === '') {
                flash('error', 'Name and email are required');
                redirect('index.php?page=users&action=edit&id=' . $id);
            }
            $model->update($id, [
                'name' => trim($_POST['name'] ?? ''),
                'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
                'role' => $_POST['role'] ?? 'patient',
                'phone' => trim($_POST['phone'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ]);
            if (!empty($_POST['password'])) {
                $model->updatePassword($id, password_hash($_POST['password'], PASSWORD_BCRYPT));
            }
            flash('success', 'User updated');
            redirect('index.php?page=users&action=list');
        }
        $formAction = 'edit&id=' . $id;
        $pageTitle = 'Edit User';
        require __DIR__ . '/../views/users/form.php';
    }

    public function toggle()
    {
        Auth::requireRole('admin');
        if (!CSRF::validateToken($_POST['csrf_token'] ?? null)) {
            flash('error', 'Invalid CSRF token');
            redirect('index.php?page=users&action=list');
        }
        $id = (int) ($_POST['id'] ?? 0);
        if (Auth::currentUser()['id'] == $id) {
            flash('error', 'You cannot deactivate your own account');
            redirect('index.php?page=users&action=list');
        }
        (new UserModel())->toggleActive($id);
        flash('success', 'User status changed');
        redirect('index.php?page=users&action=list');
    }
}
