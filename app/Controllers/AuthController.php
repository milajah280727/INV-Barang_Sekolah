<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Jika sudah login, lempar ke dashboard sesuai role
        if (session()->get('user_id')) {
            return $this->redirectBasedOnRole();
        }
        return view('auth/login');
    }

    public function attempt()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user) {
            // Verifikasi Password
            if (password_verify($password, $user['password'])) {
                // Set Session
                $sessionData = [
                    'user_id' => $user['id'],
                    'name'    => $user['name'],
                    'email'   => $user['email'],
                    'role'    => $user['role'],
                    'logged_in' => TRUE
                ];
                session()->set($sessionData);

                return $this->redirectBasedOnRole();
            } else {
                return redirect()->back()->with('error', 'Password salah!');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan!');
        }
    }

    private function redirectBasedOnRole()
    {
        $role = session()->get('role');
        if ($role === 'admin') {
            return redirect()->to('/dashboard');
        } else {
            return redirect()->to('/user/home');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Berhasil logout.');
    }
}