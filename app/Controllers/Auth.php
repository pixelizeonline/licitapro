<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $model = new UsuarioModel();
        $user = $model->where('email', $email)->first();

        if ($user && password_verify($senha, $user['senha'])) {
            $sessionData = [
                'user_id' => $user['id'],
                'user_name' => $user['nome'],
                'user_plano' => $user['plano'],
                'logged_in' => true,
            ];
            session()->set($sessionData);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Credenciais inválidas');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'nome' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[usuarios.email]',
            'senha' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UsuarioModel();
        $model->save([
            'nome' => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'senha' => $this->request->getPost('senha'), // Hashing is handled in the model
            'plano' => 'free',
            'limite_consultas' => 10
        ]);

        return redirect()->to('/login')->with('success', 'Cadastro realizado com sucesso!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
