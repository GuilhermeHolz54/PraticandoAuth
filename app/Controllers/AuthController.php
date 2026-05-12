<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function salvarCadastro()
    {
        $model = new UserModel();

        $senhaHash = password_hash($this->request->getPost('senha'), PASSWORD_DEFAULT);

        $model->save([
            'nome' => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'senha' => $senhaHash
        ]);

        return redirect()->to('/login')
            ->with('success', 'Cadastro realizado com sucesso');
    }

   public function autenticar()
{
    $model = new UserModel();

    $email = $this->request->getPost('email');
    $senha = $this->request->getPost('senha');

    $usuario = $model->where('email', $email)->first();

    if ($usuario && password_verify($senha, $usuario['senha'])) {

        session()->set([
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'isLoggedIn' => true
        ]);

        return redirect()->to('/feed');
    }

    return redirect()->to('/login')
        ->with('error', 'Email ou senha inválidos');
}

    public function logout()
{
    session()->remove('id');
    session()->remove('nome');
    session()->remove('isLoggedIn');

    session()->destroy();

    return redirect()->to('/login')
        ->with('success', 'Você saiu da sua conta');
}
}