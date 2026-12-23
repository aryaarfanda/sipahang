<?php

declare(strict_types=1);

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/login', ['pageTitle' => 'Login Administrator'], 'auth');
    }

    public function login(): void
    {
        Csrf::requireValid();

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            Flash::set('error', 'Username dan password wajib diisi.');
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, (string) $user['password'])) {
            app_log('WARNING', 'Login gagal', ['username' => $username]);
            Flash::set('error', 'Username atau password yang Anda masukkan tidak valid.');
            $this->redirect('/login');
        }

        Auth::login($user);
        app_log('INFO', 'Administrator login berhasil', ['id_user' => $user['id_user'], 'username' => $username]);
        Flash::set('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '.');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Csrf::requireValid();
        $user = Auth::user();
        if ($user) {
            app_log('INFO', 'Administrator logout', ['id_user' => $user['id_user']]);
        }
        Auth::logout();
        session_start();
        Flash::set('info', 'Anda telah keluar dari sistem.');
        $this->redirect('/login');
    }
}

