<?php

namespace App\Controllers;

class FeedController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn') !== true) {

            return redirect()->to('/login')
                ->with('error', 'Faça login primeiro.');
        }

        return view('feed');
    }
}