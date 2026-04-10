<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->select('users.*, roles.name as role_name')
                          ->join('roles', 'roles.id = users.role_id')
                          ->where('email', $email)
                          ->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user' => [
                    'id'    => $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role_name'],
                ],
            ]);

            return match ($user['role_name']) {
                'admin'   => redirect()->to('/dashboard'),
                'teacher' => redirect()->to('/dashboard'),
                'student' => redirect()->to('/student/dashboard'),
                default   => redirect()->to('/login'),
            };
        }

        return redirect()->back()->with('error', 'Invalid login credentials.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function unauthorized()
    {
        return view('errors/unauthorized');
    }
}
