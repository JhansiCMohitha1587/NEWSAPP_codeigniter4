<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(
                session()->get('role') === 'admin'
                    ? base_url('admin/dashboard')
                    : base_url('/')
            );
        }

        if ($this->request->getMethod() === 'POST') {
            $email = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');

            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                session()->regenerate();

                session()->set([
                    'user_id' => $user['id'],
                    'name'    => $user['name'],
                    'email'   => $user['email'],
                    'role'    => $user['role'],
                    'logged_in' => true
                ]);

                if ($user['role'] === 'admin') {
                    return redirect()->to(base_url('admin/dashboard'));
                }

                return redirect()->to(base_url('/'));
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        return view('login');
    }

    public function signup()
    {
        return view('signup');
    }

    public function createAccount()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[255]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'name' => trim($this->request->getPost('name')),
            'email' => trim($this->request->getPost('email')),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        return redirect()->to(base_url('login'))
            ->with('success', 'Account created. You can now log in.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}
